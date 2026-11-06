# Upgrade to Laravel 13

- Upgrade PHP to **8.3.36 or later** and MySQL to **5.7 or later** before installing dependencies. MySQL 5.6 is no longer supported. The PHP patch minimum preserves the existing security-advisories check.
- Back up the database, uploaded files, `.env`, and Passport keys. Keep the existing `APP_KEY` and OAuth keys so sessions and tokens can continue to be read.
- Before serving API traffic, set `storage/oauth-private.key` to mode `0600` and `storage/oauth-public.key` to mode `0660`. The PHP worker must be able to read both files. Passport rejects legacy files with mode `0644`. The Ansible playbook sets both modes during deployment.
- The Tencent Cloud CVM/TMT SDKs remain at 3.0.826: newer releases remove the existing TextTranslate API. Upgrade those integrations separately.
- The Laravel 13 upgrade uses upstream releases of `baijunyao/laravel-restful` 13, `baijunyao/laravel-scout-elasticsearch` 6, `baijunyao/laravel-support` 2, and `baijunyao/laravel-test-support` 15. Install the versions in `composer.lock`; local Composer path packages are no longer required. Resource tests call the upstream `snapshot*()` methods through Pest; other existing response assertions remain under `tests/Support`.
- Resource controllers use upstream CRUD traits and the `*Resource` / `*Collection` naming convention. Soft-delete endpoints preserve HTTP 200 with the deleted resource for existing admin clients; permanent deletion returns HTTP 204 with an empty body. Show and update exclude soft-deleted records by default; use the restore endpoint before accessing them. The upstream `make:restful` command generates the matching resource classes.
- Original resource API paths and named routes remain available, including `/api/openSources`, `/api/socialiteClients`, `/api/socialiteUsers`, and `/{id}/forceDelete`. Kebab-case aliases (`/api/open-sources`, `/api/socialite-clients`, `/api/socialite-users`, and `/{id}/force-delete`) are also supported for upstream tooling. Both forms use the same authentication and controllers.
- OSS now uses `alphasnow/aliyun-oss-laravel`. Existing database-backed AccessKey settings are mapped to its config keys automatically. Custom disk configuration must rename `access_key` to `access_key_id`, `secret_key` to `access_key_secret`, `root` to `prefix`, and `isCName` to `is_cname`. For CNAME disks, also set `domain` to the bound hostname. HTTPS is enabled by default.
- Fluentd now uses Monolog SocketHandler. `FLUENTD_HOST` and `FLUENTD_PORT` remain supported and uppercase `channel.LEVEL` tags are preserved. Remove any custom `config/fluent.php` overrides. If the Fluentd handler fails, the record is written to `storage/logs/laravel.log`.
- Run `composer install --no-dev --optimize-autoloader`, then `php artisan optimize:clear`.
- Passport clients keep their existing integer IDs and legacy table layout. The password grant remains enabled for the current API. The `upgrade:v18.0.0` command, automatically run by `bjyblog:update`, hashes non-empty plaintext client secrets and preserves empty and already hashed secrets. Use this upgrade command to keep public clients working. Hashing is irreversible; rolling back to a version that requires plaintext client secrets needs the database backup.
- Passport 13 OAuth errors expose `error` and `error_description`; the previous duplicate `message` field is no longer returned. API clients should read `error_description`.
- Execute `php artisan bjyblog:update` and restart PHP and queue workers using the PHP 8.3 runtime.
- Check the homepage, admin login and resource editing, API login and logout, comments/likes, feeds, image upload, and any configured Elasticsearch/OSS/Fluentd integrations before completing deployment.

Development and CI use Pest 3 (with PHPUnit 11) and Larastan 3. Resource response snapshots are tracked under `tests/.pest/snapshots`; other existing snapshots remain under `tests/_baseline`. PHPStan stays at level 9 (the former PHPStan 1.x maximum); its baseline is regenerated for the new framework type declarations. The project test database extension in `tests/Support` creates and removes only its own temporary database. Run `composer test`, `composer phpstan`, and the PHP CS Fixer dry run against a separate MySQL server with database-creation privileges.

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
