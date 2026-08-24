<?php

return [
    'api_url' => rtrim((string) env('CMS_API_URL', 'http://localhost:8000/api/v1'), '/'),
    'site_domain' => strtolower((string) env('CMS_SITE_DOMAIN', 'client.example.com')),
    'connect_timeout' => (int) env('CMS_CONNECT_TIMEOUT', 2),
    'timeout' => (int) env('CMS_TIMEOUT', 5),
    'cache_seconds' => (int) env('CMS_CACHE_SECONDS', 30),
    'stale_seconds' => (int) env('CMS_STALE_SECONDS', 3600),
];
