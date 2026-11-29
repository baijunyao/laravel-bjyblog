<?php

declare(strict_types=1);

namespace App\Support;

class AdminSettings
{
    public const GROUPS = [
        'seo' => [
            ['bjyblog.seo.use_slug', 'admin.use_slugs_in_urls', 'bool'],
            ['bjyblog.breadcrumb', 'admin.show_breadcrumbs', 'bool'],
            ['app.name', 'admin.blog_name'],
            ['bjyblog.head.title', 'admin.website_title'],
            ['bjyblog.head.keywords', 'admin.website_keywords'],
            ['bjyblog.head.description', 'admin.website_description', 'textarea'],
        ],
        'email' => [
            ['mail.default', 'admin.mail_driver'],
            ['mail.mailers.smtp.host', 'admin.smtp_host'],
            ['mail.mailers.smtp.port', 'admin.smtp_port', 'port'],
            ['mail.mailers.smtp.encryption', 'admin.encryption', 'select', ['' => 'admin.none', 'ssl' => 'SSL', 'tls' => 'TLS']],
            ['mail.mailers.smtp.username', 'admin.smtp_username'],
            ['mail.mailers.smtp.password', 'admin.smtp_password', 'secret'],
            ['mail.from.name', 'admin.sender_name'],
            ['mail.from.address', 'admin.sender_email', 'email'],
        ],
        'qq' => [
            ['bjyblog.qq_qun.article_id', 'admin.related_article_id', 'integer'],
            ['bjyblog.qq_qun.number', 'admin.qq_group_number'],
            ['bjyblog.qq_qun.code', 'admin.group_link_code'],
            ['bjyblog.qq_qun.or_code', 'admin.group_qr_code', 'image'],
        ],
        'sharing' => [
            ['bjyblog.social_share.select_plugin', 'admin.sharing_plugin', 'select', ['jssocials' => 'jsSocials', 'sharejs' => 'Share.js']],
            ['bjyblog.social_share.jssocials_config', 'admin.jssocials_configuration'],
            ['bjyblog.social_share.sharejs_config', 'admin.share_js_configuration'],
        ],
        'links' => [
            ['bjyblog.social_links.github', 'GitHub'],
            ['bjyblog.social_links.gitee', 'Gitee'],
            ['bjyblog.social_links.zhihu', 'admin.zhihu'],
            ['bjyblog.social_links.weibo', 'admin.weibo'],
            ['bjyblog.social_links.upyun', 'admin.upyun'],
        ],
        'search' => [
            ['scout.driver', 'admin.search_engine', 'select', ['null' => 'SQL', 'algolia' => 'Algolia', 'elasticsearch' => 'Elasticsearch']],
            ['scout.elasticsearch.prefix', 'admin.elasticsearch_prefix'],
            ['scout.elasticsearch.host', 'admin.elasticsearch_host'],
            ['scout.elasticsearch.port', 'admin.elasticsearch_port', 'port'],
            ['scout.elasticsearch.scheme', 'admin.elasticsearch_scheme', 'select', ['http' => 'HTTP', 'https' => 'HTTPS']],
            ['scout.elasticsearch.user', 'admin.elasticsearch_username'],
            ['scout.elasticsearch.pass', 'admin.elasticsearch_password', 'secret'],
            ['scout.elasticsearch.analyzer', 'admin.elasticsearch_analyzer'],
            ['scout.algolia.id', 'Algolia App ID'],
            ['scout.algolia.secret', 'Algolia Secret', 'secret'],
        ],
        'license' => [
            ['bjyblog.licenses.allow_adaptation', 'admin.allow_adaptations', 'radio', ['' => 'admin.allow', '-nd' => 'admin.disallow', '-sa' => 'admin.allow_share_alike']],
            ['bjyblog.licenses.allow_commercial', 'admin.allow_commercial_use', 'radio', ['' => 'admin.allow', '-nc' => 'admin.disallow']],
            ['bjyblog.licenses.language', 'admin.license_language', 'select', ['en' => 'admin.english', 'fr' => 'admin.french', 'ru' => 'admin.russian', 'zh' => 'admin.simplified_chinese']],
        ],
        'general' => [
            ['app.locale', 'admin.website_language', 'select', ['zh-CN' => 'admin.simplified_chinese', 'en' => 'English', 'fr' => 'Français', 'ru' => 'Русский']],
            ['app.timezone', 'admin.timezone', 'timezone'],
            ['bjyblog.logo_with_php_tag', 'admin.show_php_tag_in_logo', 'bool'],
            ['bjyblog.icp', 'admin.icp_registration_number'],
            ['bjyblog.author', 'admin.default_author'],
            ['bjyblog.copyright_word', 'admin.copyright_notice', 'textarea'],
            ['bjyblog.alt_word', 'admin.image_alt_text'],
            ['bjyblog.water.text', 'admin.watermark_text'],
            ['bjyblog.water.color', 'admin.watermark_color'],
            ['bjyblog.baidu_site_url', 'admin.baidu_site_url'],
            ['bjyblog.statistics', 'admin.analytics_code', 'textarea'],
            ['bjyblog.admin_email', 'admin.administrator_email', 'email'],
            ['bjyblog.notification_email', 'admin.notification_email', 'email'],
            ['bjyblog.cdn_domain', 'admin.cdn_domain'],
            ['session.domain', 'admin.cookie_domain'],
            ['bjyblog.link_target', 'admin.link_target', 'select', ['_blank' => 'admin.new_tab', '_self' => 'admin.current_tab']],
            ['bjyblog.comment_audit', 'admin.require_comment_moderation', 'bool'],
            ['bjyblog.upload_disks', 'admin.upload_storage', 'checkbox', ['public' => 'admin.local', 'oss_uploads' => 'admin.alibaba_cloud_oss']],
        ],
        'aliyun' => [
            ['filesystems.disks.oss_uploads.access_key', 'Access Key ID'],
            ['filesystems.disks.oss_uploads.secret_key', 'Access Key Secret', 'secret'],
            ['filesystems.disks.oss_uploads.bucket', 'Bucket'],
            ['filesystems.disks.oss_uploads.endpoint', 'Endpoint'],
        ],
        'tencent' => [
            ['services.tencent_cloud.secret_id', 'Secret ID'],
            ['services.tencent_cloud.secret_key', 'Secret Key', 'secret'],
            ['services.tencent_cloud.region', 'Region'],
            ['services.tencent_cloud.project_id', 'Project ID', 'integer'],
        ],
        'baidu' => [
            ['services.baidu.appid', 'App ID'],
            ['services.baidu.appkey', 'App Key'],
            ['services.baidu.secret', 'Secret Key', 'secret'],
        ],
        'sentry' => [
            ['sentry.dsn', 'DSN', 'secret'],
        ],
    ];

    public static function key(string $name): string
    {
        return str_replace('.', '_', $name);
    }
}
