<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DownloadEngineController extends Controller
{
    private function endpoint(string $path): string
    {
        return rtrim((string) config('services.ytdlui.url', 'http://ytdl-ui:5000'), '/') . $path;
    }

    private function allowedYoutubeUrl(string $url): bool
    {
        $parts = parse_url(trim($url));

        if (
            !is_array($parts)
            || strtolower($parts['scheme'] ?? '') !== 'https'
            || empty($parts['host'])
            || isset($parts['user'])
            || isset($parts['pass'])
            || (isset($parts['port']) && (int) $parts['port'] !== 443)
        ) {
            return false;
        }

        $host = strtolower(rtrim($parts['host'], '.'));

        return $host === 'youtu.be'
            || $host === 'youtube.com'
            || substr($host, -12) === '.youtube.com';
    }

    private function validJobId(string $id): bool
    {
        return (bool) preg_match('/\A[A-Za-z0-9_-]{12,64}\z/', $id);
    }

    private function jsonResponse($upstream): JsonResponse
    {
        $payload = $upstream->json();

        if (!is_array($payload)) {
            $payload = ['error' => 'El motor de descarga devolvió una respuesta inválida.'];
        }

        return response()->json($payload, $upstream->status());
    }

    private function unavailable(): JsonResponse
    {
        return response()->json([
            'error' => 'El motor de descargas no está disponible. Comprueba el servicio ytdl-ui.',
        ], 503);
    }

    public function info(Request $request): JsonResponse
    {
        $data = $request->validate([
            'url' => 'required|string|max:2048',
            'no_playlist' => 'sometimes|boolean',
        ]);

        if (!$this->allowedYoutubeUrl($data['url'])) {
            return response()->json(['error' => 'Solo se admiten enlaces HTTPS de YouTube y youtu.be.'], 422);
        }

        try {
            $upstream = Http::timeout(20)
                ->acceptJson()
                ->post($this->endpoint('/api/info'), [
                    'url' => $data['url'],
                    'no_playlist' => (bool) ($data['no_playlist'] ?? false),
                ]);
        } catch (ConnectionException $exception) {
            return $this->unavailable();
        }

        return $this->jsonResponse($upstream);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'url' => 'required|string|max:2048',
            'format' => 'sometimes|in:mp3,m4a,opus,flac,wav',
            'quality' => 'sometimes|in:128k,192k,256k,320k',
            'playlist' => 'sometimes|boolean',
            'items' => 'sometimes|array|max:100',
            'items.*' => 'integer|min:1|max:10000',
            'title' => 'sometimes|string|max:300',
            'embed' => 'sometimes|boolean',
        ]);

        if (!$this->allowedYoutubeUrl($data['url'])) {
            return response()->json(['error' => 'Solo se admiten enlaces HTTPS de YouTube y youtu.be.'], 422);
        }

        $data['format'] = $data['format'] ?? 'mp3';
        $data['quality'] = $data['quality'] ?? '192k';
        $data['playlist'] = (bool) ($data['playlist'] ?? false);
        $data['embed'] = (bool) ($data['embed'] ?? true);

        try {
            $upstream = Http::timeout(20)
                ->acceptJson()
                ->post($this->endpoint('/api/jobs'), $data);
        } catch (ConnectionException $exception) {
            return $this->unavailable();
        }

        return $this->jsonResponse($upstream);
    }

    public function jobs(Request $request): JsonResponse
    {
        $rawIds = (string) $request->query('ids', '');
        $ids = array_values(array_filter(explode(',', $rawIds)));

        if (!$ids || count($ids) > 50) {
            return response()->json(['error' => 'Se requiere entre 1 y 50 identificadores de descarga.'], 422);
        }

        foreach ($ids as $id) {
            if (!$this->validJobId($id)) {
                return response()->json(['error' => 'Identificador de descarga inválido.'], 422);
            }
        }

        try {
            $upstream = Http::timeout(15)
                ->acceptJson()
                ->get($this->endpoint('/api/jobs'), ['ids' => implode(',', $ids)]);
        } catch (ConnectionException $exception) {
            return $this->unavailable();
        }

        return $this->jsonResponse($upstream);
    }

    public function cancel(string $id): JsonResponse
    {
        if (!$this->validJobId($id)) {
            return response()->json(['error' => 'Identificador de descarga inválido.'], 422);
        }

        try {
            $upstream = Http::timeout(15)
                ->acceptJson()
                ->delete($this->endpoint('/api/jobs/' . rawurlencode($id)));
        } catch (ConnectionException $exception) {
            return $this->unavailable();
        }

        return $this->jsonResponse($upstream);
    }

    public function file(Request $request, string $id)
    {
        if (!$this->validJobId($id)) {
            return response()->json(['error' => 'Identificador de descarga inválido.'], 422);
        }

        $range = $request->header('Range');
        $headers = $range ? ['Range' => $range] : [];

        try {
            $upstream = Http::timeout(0)
                ->withOptions(['stream' => true])
                ->withHeaders($headers)
                ->get($this->endpoint('/api/jobs/' . rawurlencode($id) . '/file'));
        } catch (ConnectionException $exception) {
            return $this->unavailable();
        }

        $stream = $upstream->toPsrResponse()->getBody();

        if (!$upstream->successful()) {
            $payload = json_decode($stream->getContents(), true);
            $response = response()->json(
                is_array($payload) ? $payload : ['error' => 'El archivo todavía no está disponible.'],
                $upstream->status()
            );

            if ($contentRange = $upstream->header('Content-Range')) {
                $response->header('Content-Range', $contentRange);
            }

            return $response;
        }

        $headers = [
            'Content-Type' => $upstream->header('Content-Type') ?: 'application/octet-stream',
            'Content-Disposition' => $upstream->header('Content-Disposition') ?: 'attachment; filename="download"',
            'Cache-Control' => 'private, no-store',
            'X-Accel-Buffering' => 'no',
        ];

        foreach (['Content-Length', 'Content-Range', 'Accept-Ranges', 'ETag', 'Last-Modified'] as $header) {
            if ($value = $upstream->header($header)) {
                $headers[$header] = $value;
            }
        }

        return response()->stream(function () use ($stream) {
            @set_time_limit(0);

            try {
                while (!$stream->eof() && connection_aborted() === 0) {
                    $chunk = $stream->read(1024 * 1024);

                    if ($chunk === '') {
                        break;
                    }

                    echo $chunk;

                    if (ob_get_level() > 0) {
                        @ob_flush();
                    }

                    flush();
                }
            } finally {
                $stream->close();
            }
        }, $upstream->status(), $headers);
    }
}
