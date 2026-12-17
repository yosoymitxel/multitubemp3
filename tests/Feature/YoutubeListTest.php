<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class YoutubeListTest extends TestCase
{
    public function test_playlist_returns_unique_ids(): void
    {
        Http::fake(['www.youtube.com/playlist*' => Http::response('"videoId":"aaaaaaaaaaa" "videoId":"bbbbbbbbbbb" watch?v=aaaaaaaaaaa')]);

        $this->getJson('/api/youtube-ids?list=PLtest123')
            ->assertOk()
            ->assertExactJson(['ids' => ['aaaaaaaaaaa', 'bbbbbbbbbbb']]);
    }

    public function test_related_puts_the_video_first(): void
    {
        Http::fake(['www.youtube.com/watch*' => Http::response('"videoId":"bbbbbbbbbbb" "videoId":"ccccccccccc"')]);

        $this->getJson('/api/youtube-ids?v=aaaaaaaaaaa')
            ->assertOk()
            ->assertJsonPath('ids.0', 'aaaaaaaaaaa')
            ->assertJsonCount(3, 'ids');
    }

    public function test_rejects_other_input(): void
    {
        Http::fake();
        $this->getJson('/api/youtube-ids?list=../../etc')->assertStatus(422);
        $this->getJson('/api/youtube-ids')->assertStatus(422);
        Http::assertNothingSent();
    }
}
