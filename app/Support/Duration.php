<?php

namespace App\Support;

class Duration
{
    /** 875 detik menjadi "14:35". Nilai kosong/negatif menjadi "0:00". */
    public static function format(int|float|string|null $seconds): string
    {
        $total = max(0, (int) round((float) $seconds));

        return intdiv($total, 60).':'.str_pad((string) ($total % 60), 2, '0', STR_PAD_LEFT);
    }
}
