<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SiteRenderingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'cms.api_url' => 'http://cms.test/api/v1',
            'cms.site_domain' => 'client.test',
            'cms.cache_seconds' => 30,
            'cms.stale_seconds' => 3600,
        ]);
        Cache::clear();
        Http::preventStrayRequests();
    }

    public function test_homepage_renders_published_cms_content_and_escapes_html(): void
    {
        Http::fake([
            'http://cms.test/api/v1/sites/client.test' => Http::response([
                'data' => [
                    'site' => ['domain' => 'client.test', 'name' => 'Example Client'],
                    'home' => [
                        'slug' => 'home',
                        'title' => 'A better website',
                        'content' => '<script>alert("unsafe")</script>',
                        'format' => 'plain_text',
                    ],
                    'navigation' => [
                        ['slug' => 'about', 'title' => 'About'],
                    ],
                    'latest_posts' => [
                        [
                            'slug' => 'first-story',
                            'title' => 'First story',
                            'excerpt' => 'A short introduction.',
                            'published_at' => '2026-08-24T00:00:00+00:00',
                        ],
                    ],
                    'files' => [],
                ],
            ]),
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('A better website')
            ->assertSee('First story')
            ->assertSee('&lt;script&gt;alert(&quot;unsafe&quot;)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert("unsafe")</script>', false);

        Http::assertSentCount(1);
    }

    public function test_page_and_post_routes_render_their_api_resources(): void
    {
        Http::fake([
            'http://cms.test/api/v1/sites/client.test/pages/about' => Http::response([
                'data' => [
                    'site' => ['domain' => 'client.test', 'name' => 'Example Client'],
                    'page' => ['slug' => 'about', 'title' => 'About us', 'content' => 'Our story.'],
                ],
            ]),
            'http://cms.test/api/v1/sites/client.test/posts/launch' => Http::response([
                'data' => [
                    'site' => ['domain' => 'client.test', 'name' => 'Example Client'],
                    'post' => ['slug' => 'launch', 'title' => 'Launch', 'body' => 'We launched.'],
                ],
            ]),
        ]);

        $this->get('/pages/about')->assertOk()->assertSee('Our story.');
        $this->get('/posts/launch')->assertOk()->assertSee('We launched.');
    }

    public function test_missing_content_is_a_404_and_an_unavailable_cms_is_a_503(): void
    {
        Http::fake([
            'http://cms.test/api/v1/sites/client.test/pages/missing' => Http::response([], 404),
            'http://cms.test/api/v1/sites/client.test/posts/offline' => Http::response([], 500),
        ]);

        $this->get('/pages/missing')->assertNotFound();
        $this->get('/posts/offline')->assertServiceUnavailable();
    }

    public function test_legacy_file_route_redirects_to_the_central_public_file_api(): void
    {
        $this->get('/files/42')
            ->assertRedirect('http://cms.test/api/v1/sites/client.test/files/42');
    }
}
