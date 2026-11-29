<h1 align="center">laravel-bjyblog</h1>
<p align="center">
    <a href="https://packagist.org/packages/baijunyao/laravel-bjyblog"><img alt="Latest Stable Version" src="https://img.shields.io/packagist/v/baijunyao/laravel-bjyblog.svg?logo=packagist"/></a>
    <a href="https://github.com/baijunyao/laravel-bjyblog/actions?query=branch%3Amaster"><img alt="Build Status" src="https://github.com/baijunyao/laravel-bjyblog/workflows/CI/badge.svg?branch=master"/></a>
    <a href="https://codecov.io/gh/baijunyao/laravel-bjyblog/branch/master"><img alt="master Code Coverage" src="https://img.shields.io/codecov/c/github/baijunyao/laravel-bjyblog?logo=codecov"/></a>
    <a href="https://packagist.org/packages/baijunyao/laravel-bjyblog"><img alt="PHP version" src="https://img.shields.io/packagist/php-v/baijunyao/laravel-bjyblog.svg?logo=php"/></a>
    <a href="https://join.slack.com/t/baijunyao/shared_invite/enQtNjU3Nzk4Nzk4NjU3LWRhYmI4YmI3YjhjOTQyZGE2YTA3OTZjMjlhNGM4ZWQyNzNiOTMyYWI5YzAzYmE0ZDBhNmVjOWU1NTc4MWIxMzc"><img src="https://img.shields.io/badge/Slack%20%23laravel--bjyblog-join-orange.svg?logo=slack" alt="Chat on Slack"></a>
</p>

## Laravel PHP and MySQL Compatibility

| Blog      | Laravel | PHP         | MySQL     |
|-----------|---------|-------------| ----------|
| v18       | 13      | 8.3.36+     | 5.7 - 8.0 |
| v17       | 9       | 8.0.2 - 8.1 | 5.6 - 8.0 |
| v15 - v16 | 8       | 8.0 - 8.1   | 5.6 - 8.0 |
| v14       | 8       | 7.3 - 7.4   | 5.6 - 8.0 |
| v7 - v13  | 7       | 7.2         | 5.6 - 8.0 |
| v6        | 6       | 7.2         | 5.6 - 8.0 |
| v5.8      | 5.8     | 7.1         | 5.6 - 8.0 |
| v5.5      | 5.5     | 7.0         | 5.6 - 8.0 |
| v1 - v5.3 | 5.3     | 5.6         | 5.6 - 8.0 |

## Preview

![laravel-bjyblog](./resources/readme/preview.jpg)

## Documentation

[English](https://baijunyao.com/docs/laravel-bjyblog/en) [中文文档](https://baijunyao.com/docs/laravel-bjyblog)  

## Local Development with Docker Compose

Prepare `.env` with `APP_ENV=local`, `APP_URL=https://laravel-bjyblog.local.gd`,
and your host MySQL/Redis settings. Run from the project root:

```bash
# First-time setup (requires mkcert)
docker network create traefik
mkcert -install
mkcert -cert-file deploy/docker/traefik/certs/ssl.crt \
  -key-file deploy/docker/traefik/certs/ssl.key "*.local.gd" localhost 127.0.0.1

# Start Traefik, then the application
docker compose -f deploy/docker/traefik/docker-compose.yml up -d
docker compose up -d
```

Stop any existing `dev-infra` Traefik before switching.
Open [the blog](https://laravel-bjyblog.local.gd) or
[Traefik Dashboard](http://localhost:8080).

## Filament Admin

The admin panel is part of this Laravel application and is available at `/admin`.
It replaces the separate `laravel-bjyblog-admin` frontend and uses the existing
administrator accounts in `users` (the `admin` session guard). Blog visitors
in `socialite_users` do not have access to this panel.

```bash
composer install
php artisan storage:link --relative
```

Use a relative link so `public/uploads` works on both the host and in Docker.
To replace an existing absolute link, add `--force` to the command above.

Composer publishes the Filament assets automatically. If Composer scripts were
disabled, run `php artisan filament:upgrade` before opening the panel. Existing
installations use their current database and settings; no data migration or
re-seeding is needed. On a fresh installation, follow the usual database setup
and create an administrator with `php artisan make:filament-user`.

The panel includes article editing with Markdown and image uploads, categories,
tags, comment moderation, navigation, links, recommended blogs, notes, open-source
projects, administrators, third-party users and login credentials, website
settings, cloud service settings, and a statistics dashboard. Supported content
resources include a recycle bin with restore and permanent-delete actions.

Settings update the existing `configs` entries by name. Uploads use
`bjyblog.upload_disks` and preserve `/uploads/...` paths. Article model events
continue to generate HTML, excerpts, covers, history, search updates, and sitemap
jobs. Configure the existing queue, storage, mail, and search services as usual.

When switching an existing deployment, remove its old compiled `public/admin`
directory so Nginx passes `/admin` to Laravel. Do not deploy the old frontend build
into that directory again. Filament's JS, CSS, and fonts are published separately
under `public/js/filament`, `public/css/filament`, and `public/fonts/filament`.
Nginx must pass dynamic Livewire script requests to Laravel as well; the bundled
Helm configuration includes this fallback.

## Testing

Run the Filament, frontend, and existing PHPUnit tests with

```bash
./vendor/bin/pest
```

## Example

- [白俊遥博客](https://baijunyao.com)
- [larwas](https://www.larwas.com)
- [冯奎博客](https://fengkui.net)
- [林昙博客](http://blog.umaske.com)
- [记录你我](https://recwe.com)
- [咸鱼博客](http://www.tao3210.com)
- [LW放下的博客](http://www.putyy.com)
- [王如棋博客](http://wangruqi.top)
- [张子庭博客](https://www.loyating.com)
- [Victor·博客](http://victorblog.top)
- [上善若水](https://www.cassi.top)
- [史大坨博客](https://www.shidatuos.cn)

Welcome to submit a PR or tell me to include your blog

## Links

- Blog：[https://baijunyao.com](https://baijunyao.com)
- GitHub：[https://github.com/baijunyao/laravel-bjyblog](https://github.com/baijunyao/laravel-bjyblog)
- Gitee：[https://gitee.com/baijunyao/laravel-bjyblog](https://gitee.com/baijunyao/laravel-bjyblog)

## Contributors

Thanks goes to these wonderful people ([emoji key](https://allcontributors.org/docs/en/emoji-key)):

<!-- ALL-CONTRIBUTORS-LIST:START - Do not remove or modify this section -->
<!-- prettier-ignore-start -->
<!-- markdownlint-disable -->
<table>
  <tr>
    <td align="center"><a href="https://www.hanjiaxin.com"><img src="https://avatars2.githubusercontent.com/u/27951114?v=4?s=100" width="100px;" alt=""/><br /><sub><b>韩槑槑</b></sub></a><br /><a href="https://github.com/baijunyao/laravel-bjyblog/commits?author=Han-MeiM" title="Code">💻</a></td>
    <td align="center"><a href="https://github.com/khyoz"><img src="https://avatars1.githubusercontent.com/u/26684951?v=4?s=100" width="100px;" alt=""/><br /><sub><b>k26</b></sub></a><br /><a href="https://github.com/baijunyao/laravel-bjyblog/commits?author=khyoz" title="Code">💻</a> <a href="#translation-khyoz" title="Translation">🌍</a></td>
    <td align="center"><a href="https://www.loyating.com"><img src="https://avatars1.githubusercontent.com/u/5088390?v=4?s=100" width="100px;" alt=""/><br /><sub><b>loyating</b></sub></a><br /><a href="https://github.com/baijunyao/laravel-bjyblog/commits?author=loyating" title="Code">💻</a></td>
    <td align="center"><a href="https://github.com/lenkaren"><img src="https://avatars2.githubusercontent.com/u/10875170?v=4?s=100" width="100px;" alt=""/><br /><sub><b>lenkaren</b></sub></a><br /><a href="https://github.com/baijunyao/laravel-bjyblog/commits?author=lenkaren" title="Code">💻</a></td>
    <td align="center"><a href="https://github.com/shukunwang"><img src="https://avatars2.githubusercontent.com/u/16896140?v=4?s=100" width="100px;" alt=""/><br /><sub><b>Doraemon</b></sub></a><br /><a href="https://github.com/baijunyao/laravel-bjyblog/commits?author=shukunwang" title="Code">💻</a></td>
    <td align="center"><a href="http://xtty.ru"><img src="https://avatars1.githubusercontent.com/u/253228?v=4?s=100" width="100px;" alt=""/><br /><sub><b>Yuran</b></sub></a><br /><a href="https://github.com/baijunyao/laravel-bjyblog/issues?q=author%3Ayuri25" title="Bug reports">🐛</a> <a href="#translation-yuri25" title="Translation">🌍</a></td>
    <td align="center"><a href="https://baijunyao.com"><img src="https://avatars1.githubusercontent.com/u/9360694?v=4?s=100" width="100px;" alt=""/><br /><sub><b>白俊遥</b></sub></a><br /><a href="https://github.com/baijunyao/laravel-bjyblog/commits?author=baijunyao" title="Code">💻</a> <a href="#translation-baijunyao" title="Translation">🌍</a> <a href="https://github.com/baijunyao/laravel-bjyblog/commits?author=baijunyao" title="Documentation">📖</a> <a href="https://github.com/baijunyao/laravel-bjyblog/commits?author=baijunyao" title="Tests">⚠️</a></td>
  </tr>
  <tr>
    <td align="center"><a href="http://tahsingokalp.com"><img src="https://avatars1.githubusercontent.com/u/3122047?v=4?s=100" width="100px;" alt=""/><br /><sub><b>Tahsin Gökalp Şaan</b></sub></a><br /><a href="https://github.com/baijunyao/laravel-bjyblog/commits?author=TahsinGokalp" title="Code">💻</a></td>
    <td align="center"><a href="https://github.com/xyj2156"><img src="https://avatars3.githubusercontent.com/u/22341646?v=4?s=100" width="100px;" alt=""/><br /><sub><b>阿杰</b></sub></a><br /><a href="https://github.com/baijunyao/laravel-bjyblog/commits?author=xyj2156" title="Code">💻</a></td>
    <td align="center"><a href="https://findcat.cn/"><img src="https://avatars1.githubusercontent.com/u/37197772?v=4?s=100" width="100px;" alt=""/><br /><sub><b>梁桂锋</b></sub></a><br /><a href="https://github.com/baijunyao/laravel-bjyblog/commits?author=liangguifeng" title="Code">💻</a></td>
    <td align="center"><a href="https://github.com/KKKyle97"><img src="https://avatars3.githubusercontent.com/u/68265288?v=4?s=100" width="100px;" alt=""/><br /><sub><b>KKKyle97</b></sub></a><br /><a href="https://github.com/baijunyao/laravel-bjyblog/commits?author=KKKyle97" title="Code">💻</a></td>
    <td align="center"><a href="https://github.com/xianhenyuan"><img src="https://avatars2.githubusercontent.com/u/46096860?v=4?s=100" width="100px;" alt=""/><br /><sub><b>仙痕缘</b></sub></a><br /><a href="https://github.com/baijunyao/laravel-bjyblog/commits?author=xianhenyuan" title="Code">💻</a></td>
    <td align="center"><a href="https://github.com/huanghao9015"><img src="https://avatars.githubusercontent.com/u/22438602?v=4?s=100" width="100px;" alt=""/><br /><sub><b>黄浩</b></sub></a><br /><a href="https://github.com/baijunyao/laravel-bjyblog/commits?author=huanghao9015" title="Code">💻</a></td>
    <td align="center"><a href="https://github.com/HDVinnie"><img src="https://avatars.githubusercontent.com/u/12850699?v=4?s=100" width="100px;" alt=""/><br /><sub><b>HDVinnie</b></sub></a><br /><a href="#security-HDVinnie" title="Security">🛡️</a></td>
  </tr>
</table>

<!-- markdownlint-restore -->
<!-- prettier-ignore-end -->

<!-- ALL-CONTRIBUTORS-LIST:END -->

This project follows the [all-contributors](https://github.com/all-contributors/all-contributors) specification. Contributions of any kind welcome!

## License

laravel-bjyblog is open-sourced software licensed under the MIT license.

## Sponsors

[![PHPStorm](./resources/readme/phpstorm.png)](https://www.jetbrains.com/phpstorm)
[![Laravel-idea](./resources/readme/laravel-idea.png)](https://laravel-idea.com)
