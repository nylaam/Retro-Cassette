<?php

namespace App\Http\Controllers;

use App\Services\LyricsFinder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Lirik lagu dari lyrics.ovh (gratis, tanpa API key). Lirik tidak disimpan di database, hanya di-cache sementara.
 * Kalau tidak ketemu, lirik = null dan UI menampilkan "belum tersedia".
 */
class LyricsController extends Controller
{
    public function __invoke(Request $request, LyricsFinder $finder): JsonResponse
    {
        $data = $request->validate([
            'artist' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
        ]);

        $key = 'lyrics:v2:'.md5(mb_strtolower($data['artist'].'|'.$data['title']));

        // "" = pernah dicari dan tidak ada. Disimpan singkat saja, karena layanan gratis kadang gagal sesaat.
        if (Cache::has($key)) {
            return response()->json(['lyrics' => Cache::get($key) ?: null]);
        }

        $lirik = $finder->find($data['artist'], $data['title']);
        Cache::put($key, $lirik ?? '', $lirik ? now()->addDays(30) : now()->addMinutes(30));

        return response()->json(['lyrics' => $lirik]);
    }
}
