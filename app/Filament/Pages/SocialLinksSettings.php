<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Filament\Settings\SettingsPage;

class SocialLinksSettings extends SettingsPage
{
    protected static string $settingsGroup = 'links';

    protected static ?string $title = 'admin.social_links';

    protected static ?int $navigationSort = 5;
}
