<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Filament\Settings\SettingsPage;

class QqSettings extends SettingsPage
{
    protected static string $settingsGroup = 'qq';

    protected static ?string $title = 'admin.qq_group';

    protected static ?int $navigationSort = 3;
}
