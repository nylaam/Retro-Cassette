<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Pencarian lagu lewat YouTube Data API v3 (tier gratis).
 * Hasil dipakai form kaset: judul, artis, durasi (detik), dan ID video.
 */
class YouTubeSearch
{
    private const BASE = 'https://www.googleapis.com/youtube/v3';

    public function enabled(): bool
    {
        return filled(config('services.youtube.key'));
    }

    /** @return list<array{source_id:string,title:string,artist:string,duration_sec:int,thumbnail:?string}> */
    public function search(string $query): array
    {
        $query = trim($query);

        if (! $this->enabled()) {
            throw new RuntimeException('Pencarian belum aktif: isi YOUTUBE_API_KEY di .env, atau tempel URL/ID video YouTube.');
        }

        // Kalau yang diketik URL atau ID video, ambil videonya langsung
        if ($id = self::extractVideoId($query)) {
            return $this->details([$id]);
        }

        return Cache::remember('yt-search:'.md5(mb_strtolower($query)), now()->addMinutes(10), function () use ($query) {
            $res = Http::timeout(8)->get(self::BASE.'/search', [
                'part' => 'snippet',
                'type' => 'video',
                'videoCategoryId' => 10, 
                'videoEmbeddable' => 'true',
                'maxResults' => 8,
                'q' => $query,
                'key' => config('services.youtube.key'),
            ]);

            if ($res->failed()) {
                throw new RuntimeException('Pencarian YouTube gagal. Coba lagi sebentar.');
            }

            $ids = collect($res->json('items', []))->pluck('id.videoId')->filter()->values()->all();

            return $this->details($ids);
        });
    }

    /** @param list<string> $ids */
    private function details(array $ids): array
    {
        if (! $ids) {
            return [];
        }

        $res = Http::timeout(8)->get(self::BASE.'/videos', [
            'part' => 'snippet,contentDetails',
            'id' => implode(',', $ids),
            'key' => config('services.youtube.key'),
        ]);

        if ($res->failed()) {
            throw new RuntimeException('Pencarian YouTube gagal. Coba lagi sebentar.');
        }

        return collect($res->json('items', []))->map(function (array $item) {
            [$artis, $judul] = self::splitTitle($item['snippet']['title'] ?? '', $item['snippet']['channelTitle'] ?? '');

            return [
                'source_id' => $item['id'],
                'title' => mb_substr($judul, 0, 255),
                'artist' => mb_substr($artis, 0, 255),
                'duration_sec' => self::parseDuration($item['contentDetails']['duration'] ?? 'PT0S'),
                'thumbnail' => $item['snippet']['thumbnails']['default']['url'] ?? null,
            ];
        })->values()->all();
    }

    /** Ambil ID video dari URL (watch?v=, youtu.be/, embed/, shorts/) atau ID polos 11 karakter. */
    public static function extractVideoId(string $input): ?string
    {
        $input = trim($input);

        if (preg_match('/^[A-Za-z0-9_-]{11}$/', $input)) {
            return $input;
        }

        if (preg_match('~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|v/))([A-Za-z0-9_-]{11})~', $input, $m)) {
            return $m[1];
        }

        return null;
    }

    /** "Artis - Judul (Official Video)" menjadi [artis, judul]. Kalau tidak ada tanda "-", artis = nama channel. */
    public static function splitTitle(string $title, string $channel): array
    {
        $title = trim(preg_replace('/\s*[\(\[](official|lyrics?|lyric video|audio|video|music video|mv|hd|4k)[^\)\]]*[\)\]]/i', '', $title));
        $channel = trim(preg_replace('/\s*-\s*topic$/i', '', $channel));

        if (preg_match('/^(.+?)\s+[-–—]\s+(.+)$/u', $title, $m)) {
            return [trim($m[1]), trim($m[2])];
        }

        return [$channel, $title];
    }

    public static function parseDuration(string $iso): int
    {
        try {
            $d = new \DateInterval($iso);
        } catch (\Exception) {
            return 0;
        }

        return $d->d * 86400 + $d->h * 3600 + $d->i * 60 + $d->s;
    }
}
