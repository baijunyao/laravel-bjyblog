<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Filament\Settings\SettingsPage;

class SeoSettings extends SettingsPage
{
    protected static string $settingsGroup = 'seo';

    protected static ?string $title = 'SEO';

    protected static ?int $navigationSort = 1;
}
