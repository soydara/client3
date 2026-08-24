<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use LogicException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class CoreContentClient
{
    /** @return array<string, mixed> */
    public function site(): array
    {
        return $this->fetch('');
    }

    /** @return array<string, mixed> */
    public function posts(): array
    {
        return $this->fetch('/posts');
    }

    /** @return array<string, mixed> */
    public function page(string $slug): array
    {
        return $this->fetch('/pages/'.rawurlencode($slug));
    }

    /** @return array<string, mixed> */
    public function post(string $slug): array
    {
        return $this->fetch('/posts/'.rawurlencode($slug));
    }

    public function fileUrl(int $file): string
    {
        return $this->siteUrl('/files/'.$file);
    }

    /** @return array<string, mixed> */
    private function fetch(string $path): array
    {
        $freshKey = $this->cacheKey($path, 'fresh');
        $staleKey = $this->cacheKey($path, 'stale');
        $cached = Cache::get($freshKey);

        if (is_array($cached)) {
            return $cached;
        }

        try {
            $response = Http::acceptJson()
                ->connectTimeout((int) config('cms.connect_timeout'))
                ->timeout((int) config('cms.timeout'))
                ->withOptions(['allow_redirects' => false])
                ->retry([100, 250], throw: false)
                ->get($this->siteUrl($path));
        } catch (ConnectionException) {
            return $this->staleOrUnavailable($staleKey);
        }

        if ($response->notFound()) {
            Cache::forget($freshKey);
            Cache::forget($staleKey);
            abort(404);
        }

        if (! $response->successful()) {
            return $this->staleOrUnavailable($staleKey);
        }

        $data = $response->json('data');

        if (! is_array($data)) {
            return $this->staleOrUnavailable($staleKey);
        }

        Cache::put($freshKey, $data, max(1, (int) config('cms.cache_seconds')));
        Cache::put($staleKey, $data, max(1, (int) config('cms.stale_seconds')));

        return $data;
    }

    private function siteUrl(string $path): string
    {
        $baseUrl = (string) config('cms.api_url');
        $domain = (string) config('cms.site_domain');

        if (filter_var($baseUrl, FILTER_VALIDATE_URL) === false || $domain === '') {
            throw new LogicException('The CMS API URL and site domain must be configured.');
        }

        if (app()->isProduction() && parse_url($baseUrl, PHP_URL_SCHEME) !== 'https') {
            throw new LogicException('The CMS API must use HTTPS in production.');
        }

        return $baseUrl.'/sites/'.rawurlencode($domain).$path;
    }

    private function cacheKey(string $path, string $state): string
    {
        return 'core-content:'.hash('sha256', implode('|', [
            (string) config('cms.api_url'),
            (string) config('cms.site_domain'),
            $path,
            $state,
        ]));
    }

    /** @return array<string, mixed> */
    private function staleOrUnavailable(string $staleKey): array
    {
        $stale = Cache::get($staleKey);

        if (is_array($stale)) {
            return $stale;
        }

        throw new HttpException(503, 'Published content is temporarily unavailable.');
    }
}
