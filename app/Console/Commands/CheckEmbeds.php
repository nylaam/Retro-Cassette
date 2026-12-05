<?php

namespace App\Console\Commands;

use App\Models\Track;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class CheckEmbeds extends Command
{
    protected $signature = 'tracks:check-embed';

    protected $description = 'Cek lagu mana yang videonya tidak bisa diputar di situs lain (embed dimatikan pemilik atau video hilang)';

    public function handle(): int
    {
        $bermasalah = 0;

        Track::query()->with('cassette:id,title')->orderBy('id')->get()->each(function (Track $t) use (&$bermasalah) {
            $status = Http::timeout(10)->get('https://www.youtube.com/oembed', [
                'url' => 'https://www.youtube.com/watch?v='.$t->source_id, 'format' => 'json',
            ])->status();

            // 200 = bisa di-embed, 401/403 = embed dimatikan pemilik, 404 = video hilang/privat
            if ($status === 200) {
                return;
            }
            $bermasalah++;
            $this->line(sprintf('#%d  %s — %s  [%s]  %s', $t->id, $t->artist, $t->title, $t->cassette?->title, match ($status) {
                401, 403 => 'embed dimatikan pemilik',
                404 => 'video tidak ditemukan/privat',
                default => "status $status",
            }));
        });

        $bermasalah ? $this->warn("$bermasalah lagu tidak bisa diputar di aplikasi. Ganti dengan video lain.") : $this->info('Semua video bisa diputar.');

        return self::SUCCESS;
    }
}
