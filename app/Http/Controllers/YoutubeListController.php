<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Devuelve los IDs de una playlist, o de un video y sus relacionados,
 * leyendo la página pública de YouTube. Solo arma URLs de youtube.com.
 */
class YoutubeListController extends Controller
{
    private const MAX = 50;

    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'list' => ['nullable', 'string', 'regex:/^[A-Za-z0-9_-]{2,64}$/'],
            'v' => ['nullable', 'string', 'regex:/^[A-Za-z0-9_-]{11}$/'],
        ]);

        $list = $data['list'] ?? null;
        $video = $data['v'] ?? null;
        if (!$list && !$video) {
            return response()->json(['message' => 'Falta el video o la lista.'], 422);
        }

        // Los mix (RD…) no tienen página de playlist: se leen desde el video con la lista abierta.
        if ($list && !$video && strncmp($list, 'RD', 2) === 0 && preg_match('/^[A-Za-z0-9_-]{11}$/', substr($list, 2, 11))) {
            $video = substr($list, 2, 11);
        }

        if ($list && $video) {
            $url = 'https://www.youtube.com/watch?v=' . $video . '&list=' . $list;
        } elseif ($list) {
            $url = 'https://www.youtube.com/playlist?list=' . $list;
        } else {
            $url = 'https://www.youtube.com/watch?v=' . $video;
        }

        $ids = Cache::remember('yt-ids:' . sha1($url), 3600, function () use ($url, $video) {
            try {
                $html = Http::timeout(15)
                    ->withHeaders([
                        'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36',
                        'Accept-Language' => 'es-ES,es;q=0.9',
                        'Cookie' => 'CONSENT=YES+1; SOCS=CAI',
                    ])
                    ->get($url)
                    ->body();
            } catch (\Throwable $error) {
                return [];
            }

            preg_match_all('/(?:"videoId":"|watch\?v=)([A-Za-z0-9_-]{11})/', $html, $matches);
            $ids = array_values(array_unique($matches[1]));
            if ($video) {
                $ids = array_values(array_unique(array_merge([$video], $ids)));
            }

            return array_slice($ids, 0, self::MAX);
        });

        if (!$ids) {
            Cache::forget('yt-ids:' . sha1($url));
            return response()->json(['message' => 'YouTube no devolvió videos para ese enlace.'], 502);
        }

        return response()->json(['ids' => $ids]);
    }
}
