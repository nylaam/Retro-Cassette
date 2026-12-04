<?php

namespace App\Http\Controllers;

use App\Services\YouTubeSearch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class SongSearchController extends Controller
{
    public function __invoke(Request $request, YouTubeSearch $youtube): JsonResponse
    {
        $data = $request->validate(['q' => ['required', 'string', 'min:2', 'max:100']]);

        try {
            return response()->json(['results' => $youtube->search($data['q'])]);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 503);
        }
    }
}
