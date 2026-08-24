# client3

Independent Laravel 13 creative-technology frontend for Client 3. Content is published through the central [Core Website portal](https://github.com/soydara/core_website), while this repository owns Client 3's dark, experimental presentation source.

## Local setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve --host=127.0.0.1 --port=8103
```

Keep the central portal/API running at `http://localhost:8000`. Open this site at `http://localhost:8103`.

```dotenv
CMS_API_URL=http://localhost:8000/api/v1
CMS_SITE_DOMAIN=client3.com
```

Only published content is rendered. Successful responses use a short tenant-specific cache and bounded stale fallback.

## Quality checks

```bash
php artisan test
vendor/bin/pint --test
composer audit --locked
```

Production must use HTTPS, `APP_DEBUG=false`, and a unique `APP_KEY`. Never commit `.env`.
