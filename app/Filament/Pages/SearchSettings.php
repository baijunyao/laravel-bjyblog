<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Filament\Settings\SettingsPage;

class SearchSettings extends SettingsPage
{
    protected static string $settingsGroup = 'search';

    protected static ?string $title = 'admin.search';

    protected static ?int $navigationSort = 6;
}
