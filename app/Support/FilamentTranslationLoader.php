<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Translation\FileLoader;

class FilamentTranslationLoader extends FileLoader
{
    public function __construct(FileLoader $loader)
    {
        parent::__construct(app('files'), $loader->paths());

        $this->hints     = $loader->namespaces();
        $this->jsonPaths = $loader->jsonPaths();
    }

    /** @return array<string, mixed> */
    public function load($locale, $group, $namespace = null): array
    {
        // Map only Filament's files, so Laravel can find plural translations
        // while the blog keeps using its existing zh-CN PHP and JSON files.
        if ($locale === 'zh-CN' && is_string($namespace) && ($namespace === 'filament' || str_starts_with($namespace, 'filament-'))) {
            $locale = 'zh_CN';
        }

        return parent::load($locale, $group, $namespace);
    }
}
