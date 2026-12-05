<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

/**
 * Mencari lirik di lyrics.ovh. Layanan ini mencocokkan artis dan judul secara persis, padahal judul dari
 * YouTube/ketikan pengguna sering membawa embel-embel ("(Official Video)", "feat. X", "- Remastered").
 * Maka dicoba beberapa varian bersih, lalu terakhir lewat saran pencocokan milik lyrics.ovh.
 */
class LyricsFinder
{
    private const BASE = 'https://api.lyrics.ovh';

    /** @return string|null lirik, atau null jika tidak ketemu */
    public function find(string $artist, string $title): ?string
    {
        foreach ($this->kandidat($artist, $title) as [$a, $t]) {
            $lirik = $this->ambil($a, $t);
            if ($lirik !== null) {
                return $lirik;
            }
        }

        return $this->lewatSaran($artist, $title);
    }

    /** @return list<array{0:string,1:string}> pasangan artis/judul unik, dari yang paling mirip aslinya */
    public function kandidat(string $artist, string $title): array
    {
        $judul = $this->bersihkanJudul($title);
        $artis = $this->artisUtama($artist);

        $semua = [
            [trim($artist), trim($title)],
            [trim($artist), $judul],
            [$artis, $judul],
        ];

        // Judul "Artis - Lagu" yang tertulis di kolom judul
        if (preg_match('/^(.+?)\s+[-–]\s+(.+)$/u', trim($title), $m)) {
            $semua[] = [trim($m[1]), $this->bersihkanJudul($m[2])];
        }

        $unik = [];
        foreach ($semua as [$a, $t]) {
            if ($a !== '' && $t !== '') {
                $unik[mb_strtolower($a.'|'.$t)] = [$a, $t];
            }
        }

        return array_values($unik);
    }

    public function bersihkanJudul(string $judul): string
    {
        $judul = preg_replace('/[\(\[\{][^\)\]\}]*[\)\]\}]/u', ' ', $judul);            // (Official Video), [HD]
        $judul = preg_replace('/\s+(?:feat\.?|ft\.?|featuring)\s+.*$/iu', '', $judul);   // feat. X
        $judul = preg_replace('/\s+[-–]\s+(?:.*(?:remaster|live|official|lyrics?|audio|video|version|mono|stereo)).*$/iu', '', $judul);

        return trim(preg_replace('/\s+/u', ' ', $judul));
    }

    public function artisUtama(string $artis): string
    {
        return trim(preg_split('/\s*(?:,|&|\bfeat\.?\b|\bft\.?\b|\bfeaturing\b|\bx\b|\band\b)\s*/iu', $artis)[0] ?? $artis);
    }

    private function ambil(string $artis, string $judul): ?string
    {
        try {
            $res = Http::timeout(8)->get(self::BASE.'/v1/'.rawurlencode($artis).'/'.rawurlencode($judul));
        } catch (\Throwable) {
            return null;
        }

        $lirik = $res->successful() ? trim((string) $res->json('lyrics')) : '';

        return $lirik !== '' ? $lirik : null;
    }

    private function lewatSaran(string $artis, string $judul): ?string
    {
        try {
            $res = Http::timeout(8)->get(self::BASE.'/suggest/'.rawurlencode($this->artisUtama($artis).' '.$this->bersihkanJudul($judul)));
        } catch (\Throwable) {
            return null;
        }

        $cocok = collect($res->successful() ? $res->json('data', []) : [])->first(
            fn ($d) => isset($d['artist']['name'], $d['title'])
        );

        return $cocok ? $this->ambil($cocok['artist']['name'], $cocok['title']) : null;
    }
}
