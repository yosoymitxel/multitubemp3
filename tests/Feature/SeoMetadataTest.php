<?php

namespace Tests\Feature;

use Tests\TestCase;

class SeoMetadataTest extends TestCase
{
    public function test_homepage_exposes_canonical_social_and_structured_metadata()
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<html lang="es-PY">', false)
            ->assertSee('<h1 class="mb-2">Descargar audio de YouTube y playlists</h1>', false)
            ->assertSee('rel="canonical"', false)
            ->assertSee('property="og:site_name"', false)
            ->assertSee('property="og:image"', false)
            ->assertSee('property="og:image:secure_url"', false)
            ->assertSee('property="og:image:width" content="1200"', false)
            ->assertSee('property="og:image:height" content="630"', false)
            ->assertSee('summary_large_image', false)
            ->assertSee('application/ld+json', false)
            ->assertSee('"@type":"WebApplication"', false);
    }

    public function test_sitemap_robots_manifest_and_icons_are_valid()
    {
        $sitemap = simplexml_load_file(public_path('sitemap.xml'));
        $this->assertNotFalse($sitemap);
        $this->assertSame('https://multitubemp3.free.nf/', (string) $sitemap->url->loc);

        $robots = file_get_contents(public_path('robots.txt'));
        $this->assertStringContainsString('Sitemap: https://multitubemp3.free.nf/sitemap.xml', $robots);
        $this->assertStringContainsString('User-agent: OAI-SearchBot', $robots);
        $this->assertStringContainsString('User-agent: Claude-SearchBot', $robots);
        $this->assertStringContainsString('User-agent: PerplexityBot', $robots);

        $manifest = json_decode(file_get_contents(public_path('site.webmanifest')), true, 512, JSON_THROW_ON_ERROR);
        foreach ($manifest['icons'] as $icon) {
            $path = public_path(ltrim($icon['src'], '/'));
            $this->assertFileExists($path);

            $dimensions = getimagesize($path);
            [$width, $height] = array_map('intval', explode('x', $icon['sizes']));
            $this->assertSame($width, $dimensions[0]);
            $this->assertSame($height, $dimensions[1]);
        }

        $this->assertFileExists(public_path('favicon.svg'));
        $this->assertGreaterThan(0, filesize(public_path('favicon.ico')));
        $appleIcon = getimagesize(public_path('images/icons/apple-touch-icon.png'));
        $this->assertSame(180, $appleIcon[0]);
        $this->assertSame(180, $appleIcon[1]);
        $this->assertFileExists(public_path('images/social/multitubemp3-og.png'));

        $dimensions = getimagesize(public_path('images/social/multitubemp3-og.png'));
        $this->assertSame(1200, $dimensions[0]);
        $this->assertSame(630, $dimensions[1]);
    }
}
