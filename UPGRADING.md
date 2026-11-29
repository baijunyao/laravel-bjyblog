# Upgrade to Laravel 13

- Upgrade PHP to **8.3.36 or later** and MySQL to **5.7 or later** before installing dependencies. MySQL 5.6 is no longer supported. The PHP patch minimum preserves the existing security-advisories check.
- Back up the database, uploaded files, and `.env`. Keep the existing `APP_KEY` so sessions and encrypted data can continue to be read.
- The Tencent Cloud CVM/TMT SDKs remain at 3.0.826: newer releases remove the existing TextTranslate API. Upgrade those integrations separately.
- The Laravel 13 upgrade uses upstream releases of `baijunyao/laravel-scout-elasticsearch` 6, `baijunyao/laravel-support` 2, and `baijunyao/laravel-test-support` 15. Install the versions in `composer.lock`; local Composer path packages are no longer required. Existing response assertions remain under `tests/Support`.
- Administration now uses the Filament panel at `/admin` and the existing administrator accounts with session authentication. Remove any deployed legacy `public/admin` directory so requests reach Laravel; see the Filament section in `README.md`.
- The old admin API under `/api/*`, its camel-case and kebab-case aliases, and Passport endpoints under `/oauth/*` are removed. External scripts and clients using these endpoints must be retired or migrated before deployment. Passport and `baijunyao/laravel-restful` are no longer dependencies, and Passport keys are no longer required. Clear cached routes and configuration during deployment.
- Blog visitors still use Socialite login and the existing comments, likes, and site-submission routes. Preserve the third-party application credentials and the `/auth/oauth/*` compatibility redirects. Historical OAuth migrations and tables remain for upgrade compatibility; no existing tables are dropped. The obsolete Passport client-secret upgrade command (`upgrade:v18.0.0`) has been removed.
- OSS now uses `alphasnow/aliyun-oss-laravel`. Existing database-backed AccessKey settings are mapped to its config keys automatically. Custom disk configuration must rename `access_key` to `access_key_id`, `secret_key` to `access_key_secret`, `root` to `prefix`, and `isCName` to `is_cname`. For CNAME disks, also set `domain` to the bound hostname. HTTPS is enabled by default.
- Fluentd now uses Monolog SocketHandler. `FLUENTD_HOST` and `FLUENTD_PORT` remain supported and uppercase `channel.LEVEL` tags are preserved. Remove any custom `config/fluent.php` overrides. If the Fluentd handler fails, the record is written to `storage/logs/laravel.log`.
- Run `composer install --no-dev --optimize-autoloader`, then `php artisan optimize:clear`.
- Execute `php artisan bjyblog:update` and restart PHP and queue workers using the PHP 8.3 runtime.
- Check the homepage, Filament login and resource editing, third-party login, comments/likes, feeds, image upload, retired API endpoints returning 404, and any configured Elasticsearch/OSS/Fluentd integrations before completing deployment.

Development and CI use Pest 3 (with PHPUnit 11) and Larastan 3. Existing response snapshots remain under `tests/_baseline`; obsolete admin API snapshots have been removed. PHPStan stays at level 9 (the former PHPStan 1.x maximum). The upstream test database extension creates a temporary database and cleans up older test databases. Run `composer test`, `composer phpstan`, and the PHP CS Fixer dry run against a separate MySQL server with database-creation privileges.

# From v14 to v15
- Upgrade PHP to 8.0
- Execute `php artisan bjyblog:update` command

# From v6 to v14
- Upgrade PHP to 7.3
- Execute `php artisan bjyblog:update` command

# From v5.8 to v6
- Upgrade PHP to 7.2
- Execute `php artisan bjyblog:update` command

# From v5.5 to v5.8
- Upgrade PHP to 7.1
- Execute `php artisan bjyblog:update` command

# From v1 to v5.5
- Upgrade PHP to 7.0
- Change the type of the `markdown` and `html` column of table `articles` from `text` to `mediumtext`
- Execute `php artisan bjyblog:update` command
