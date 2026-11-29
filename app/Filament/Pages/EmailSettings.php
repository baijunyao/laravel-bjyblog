<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Filament\Settings\SettingsPage;

class EmailSettings extends SettingsPage
{
    protected static string $settingsGroup = 'email';

    protected static ?string $title = 'admin.email';

    protected static ?int $navigationSort = 2;
}
