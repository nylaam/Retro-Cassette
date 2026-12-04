<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Lirik lagu dari lyrics.ovh (gratis, tanpa API key). Lirik tidak disimpan di database
 * hasil hanya di-cache sementara. Kalau tidak ketemu, lirik = null dan UI menampilkan "belum tersedia".
 */
class LyricsController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'artist' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
        ]);

        $key = 'lyrics:'.md5(mb_strtolower($data['artist'].'|'.$data['title']));

        if (Cache::has($key)) {
            return response()->json(['lyrics' => Cache::get($key) ?: null]);
        }

        try {
            $res = Http::timeout(8)->get('https://api.lyrics.ovh/v1/'.rawurlencode($data['artist']).'/'.rawurlencode($data['title']));
        } catch (\Throwable) {
            return response()->json(['lyrics' => null]);
        }

        if ($res->serverError()) {
            return response()->json(['lyrics' => null]); // error di sisi layanan: jangan di-cache
        }

        $lirik = $res->successful() ? trim((string) $res->json('lyrics')) : '';
        Cache::put($key, $lirik, now()->addDay()); // "" = memang tidak ada lirik

        return response()->json(['lyrics' => $lirik !== '' ? $lirik : null]);
    }
}
