<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Filament\Settings\SettingsPage;

class GeneralSettings extends SettingsPage
{
    protected static string $settingsGroup = 'general';

    protected static ?string $title = 'admin.general_settings';

    protected static ?int $navigationSort = 8;
}
