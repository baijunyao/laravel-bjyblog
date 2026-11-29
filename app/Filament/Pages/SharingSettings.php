<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Filament\Settings\SettingsPage;

class SharingSettings extends SettingsPage
{
    protected static string $settingsGroup = 'sharing';

    protected static ?string $title = 'admin.social_sharing';

    protected static ?int $navigationSort = 4;
}
