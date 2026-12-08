<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Customer review links and media

Customer review links are generated per tour and stored as SHA-256 token hashes. A link can create one published review. Review photos are converted to WebP; videos are converted to H.264 MP4 and receive a thumbnail before they are stored. Only media paths and metadata are stored in the database.

### Local storage

Set `REVIEW_MEDIA_DISK=public` (the default) and run `php artisan storage:link`. The web server must be able to write to `storage/app/review-tmp` and the configured disk. Temporary processing files are removed after each attempt; periodically remove stale files left by a process killed mid-upload.

### Cloudflare R2 / S3-compatible storage

Set `REVIEW_MEDIA_DISK=s3` and configure the existing S3 disk with the R2 endpoint, bucket credentials, and a public media URL/CDN. Example values (keep secrets in the deployment environment, not source control):

```dotenv
REVIEW_MEDIA_DISK=s3
AWS_ACCESS_KEY_ID=...
AWS_SECRET_ACCESS_KEY=...
AWS_DEFAULT_REGION=auto
AWS_BUCKET=...
AWS_ENDPOINT=https://<account-id>.r2.cloudflarestorage.com
AWS_URL=https://media.example.com
AWS_USE_PATH_STYLE_ENDPOINT=true
```

The S3 Flysystem adapter is required for the `s3` disk. For Cloudflare R2, the application removes unsupported per-object ACL headers for the official `*.r2.cloudflarestorage.com` endpoint; configure public access on the bucket/custom domain, because R2 does not implement S3 object ACLs. The configured `AWS_URL` must be reachable by public review viewers. Keep the bucket write credentials private.

### Video and PHP server requirements

- PHP GD with WebP encoding enabled is required for photo processing.
- Install FFmpeg with the `libx264` and AAC encoders, plus `ffprobe`, on each application host. Set `FFMPEG_BINARY` and `FFPROBE_BINARY` if the executables are not on `PATH`. Video conversion runs synchronously; no queue worker is required. If FFmpeg is unavailable or media processing fails, the review link remains unused.
- Set PHP `upload_max_filesize` to at least `51M`, `post_max_size` to at least `110M`, `max_file_uploads` to at least `6`, and execution/input timeouts high enough for a 100 MB multipart upload and conversion (for example, 300 seconds). Configure matching body-size and timeout limits in the reverse proxy/web server and PHP-FPM.
- Video transcoding is synchronous so the token is only consumed after optimized media has been stored and the review transaction succeeds. FFmpeg is limited to two filter/encoder threads per request. On busy deployments, use a bounded queue and explicitly preserve the same token-consumption and publish-after-processing guarantees before moving media processing off-request.
- The review form sends `Referrer-Policy: no-referrer`, is marked `no-store` and `noindex`, and currently loads no analytics. Redact `/review/{token}` paths from web server/CDN access logs; Laravel cannot prevent upstream servers from recording request paths.

### Production deployment checklist

Run these checks in CI or a staging checkout before deployment:

```sh
composer validate --no-check-publish
composer audit
npm audit
php artisan test --compact
npm ci
npm run build
```

On the target PHP host, verify its web SAPI configuration (CLI `php.ini` may differ from PHP-FPM/Apache):

```sh
php --ini
php -r '$g = gd_info(); echo "GD=".extension_loaded("gd")." WebP=".($g["WebP Support"] ?? false).PHP_EOL;'
ffmpeg -version
ffmpeg -hide_banner -encoders | grep -E 'libx264|aac'
ffprobe -version
```

Set the web PHP limits to at least `upload_max_filesize=51M`, `post_max_size=110M`, `max_file_uploads=6`, `memory_limit=512M`, and `max_execution_time=300`. Set corresponding web server/proxy body size to at least 110 MB and request timeout above the expected conversion duration. The CLI environment checked during this audit reported 2G / 2G / 20 / 512M / unlimited respectively; this does not prove the Hostinger web SAPI or proxy uses those values.

Before the first production schema change, take and verify a database backup:

```sh
mysqldump --single-transaction -h "$DB_HOST" -u "$DB_USERNAME" -p "$DB_DATABASE" > ocean-tour-before-customer-reviews.sql
```

Then deploy the reviewed code and run the migration explicitly:

```sh
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

For local media, configure `REVIEW_MEDIA_DISK=public`, ensure `storage/app/review-tmp` and the public disk are writable, and run `php artisan storage:link`. For R2, set `REVIEW_MEDIA_DISK=s3`, configure endpoint/bucket/credentials/custom public `AWS_URL`, and enable bucket or custom-domain public reads. Do not set per-object ACLs on R2. Keep FFmpeg and ffprobe installed on every web node; the review endpoint processes videos synchronously and currently requires no queue worker. Laravel/PHP application code avoids logging raw tokens and the review page suppresses referrers, but web server/CDN access log policy must be checked separately because those systems see the token URL before Laravel.
- Provision enough temporary disk space and memory for image decoding and video conversion. Image inputs above 24 megapixels are rejected to limit decompression-bomb resource use. Optimized video output is 720p maximum and approximately 900 kbps video plus 96 kbps audio; final size varies with duration and content.
