<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DownloadEngineTest extends TestCase
{
    public function test_info_is_forwarded_to_the_private_download_engine()
    {
        Http::fake([
            'http://ytdl-ui:5000/api/info' => Http::response([
                'title' => 'Test video',
                'duration' => 125,
            ], 200),
        ]);

        $this->postJson('/api/download-engine/info', [
            'url' => 'https://www.youtube.com/watch?v=abcdefghijk',
        ])->assertOk()->assertJsonPath('title', 'Test video');
    }

    public function test_playlist_metadata_is_forwarded_for_preview()
    {
        Http::fake([
            'http://ytdl-ui:5000/api/info' => Http::response([
                'title' => 'Test playlist',
                'type' => 'playlist',
                'count' => 2,
                'max_items' => 100,
                'entries' => [
                    ['index' => 1, 'title' => 'First track', 'duration_str' => '1:20'],
                    ['index' => 2, 'title' => 'Second track', 'duration_str' => '2:10'],
                ],
            ], 200),
        ]);

        $this->postJson('/api/download-engine/info', [
            'url' => 'https://www.youtube.com/playlist?list=PL123',
        ])->assertOk()
            ->assertJsonPath('type', 'playlist')
            ->assertJsonPath('entries.1.index', 2)
            ->assertJsonPath('entries.1.title', 'Second track');
    }

    public function test_selected_playlist_items_and_title_are_forwarded()
    {
        Http::fake([
            'http://ytdl-ui:5000/api/jobs' => Http::response([
                'id' => 'Abcdefghijklmnopqrstuv',
                'status' => 'queued',
                'progress' => 0,
            ], 201),
        ]);

        $this->postJson('/api/download-engine/jobs', [
            'url' => 'https://www.youtube.com/playlist?list=PL123',
            'format' => 'mp3',
            'quality' => '192k',
            'playlist' => true,
            'items' => [1, 3],
            'title' => 'Selected tracks',
        ])->assertStatus(201)->assertJsonPath('id', 'Abcdefghijklmnopqrstuv');

        Http::assertSent(function ($request) {
            return $request->url() === 'http://ytdl-ui:5000/api/jobs'
                && $request['playlist'] === true
                && $request['items'] === [1, 3]
                && $request['title'] === 'Selected tracks';
        });
    }

    public function test_external_domains_are_rejected_before_network_access()
    {
        Http::fake();

        $this->postJson('/api/download-engine/jobs', [
            'url' => 'https://example.com/video',
            'format' => 'mp3',
        ])->assertStatus(422)
            ->assertJsonPath('error', 'Solo se admiten enlaces HTTPS de YouTube y youtu.be.');

        Http::assertNothingSent();
    }

    public function test_audio_download_job_is_created()
    {
        Http::fake([
            'http://ytdl-ui:5000/api/jobs' => Http::response([
                'id' => 'Abcdefghijklmnopqrstuv',
                'status' => 'queued',
                'progress' => 0,
            ], 201),
        ]);

        $this->postJson('/api/download-engine/jobs', [
            'url' => 'https://youtu.be/abcdefghijk',
            'format' => 'mp3',
            'quality' => '192k',
        ])->assertStatus(201)
            ->assertJsonPath('status', 'queued')
            ->assertJsonPath('id', 'Abcdefghijklmnopqrstuv');
    }

    public function test_job_statuses_are_requested_in_one_batch()
    {
        Http::fake([
            'http://ytdl-ui:5000/api/jobs*' => Http::response([
                'jobs' => [
                    ['id' => 'Abcdefghijklmnopqrstuv', 'status' => 'running', 'progress' => 0.4],
                ],
            ], 200),
        ]);

        $this->getJson('/api/download-engine/jobs?ids=Abcdefghijklmnopqrstuv')
            ->assertOk()
            ->assertJsonPath('jobs.0.status', 'running');
    }

    public function test_file_download_forwards_range_and_streams_partial_content()
    {
        $id = 'Abcdefghijklmnopqrstuv';

        Http::fake([
            "http://ytdl-ui:5000/api/jobs/{$id}/file" => Http::response('PART', 206, [
                'Content-Type' => 'audio/mpeg',
                'Content-Disposition' => 'attachment; filename="song.mp3"',
                'Accept-Ranges' => 'bytes',
                'Content-Range' => 'bytes 4-7/12',
                'Content-Length' => '4',
            ]),
        ]);

        $response = $this->withHeader('Range', 'bytes=4-7')
            ->get("/api/download-engine/jobs/{$id}/file");

        $response->assertStatus(206)
            ->assertHeader('Content-Range', 'bytes 4-7/12')
            ->assertHeader('Accept-Ranges', 'bytes')
            ->assertHeader('Content-Disposition', 'attachment; filename="song.mp3"');

        $this->assertSame('PART', $response->streamedContent());

        Http::assertSent(function ($request) {
            return $request->hasHeader('Range', 'bytes=4-7');
        });
    }

    public function test_invalid_job_id_is_not_forwarded_to_the_engine()
    {
        Http::fake();

        $this->deleteJson('/api/download-engine/jobs/invalid.id')
            ->assertNotFound();

        Http::assertNothingSent();
    }
}
