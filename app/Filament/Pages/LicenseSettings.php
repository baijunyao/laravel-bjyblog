<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Filament\Settings\SettingsPage;

class LicenseSettings extends SettingsPage
{
    protected static string $settingsGroup = 'license';

    protected static ?string $title = 'admin.license';

    protected static ?int $navigationSort = 7;
}
