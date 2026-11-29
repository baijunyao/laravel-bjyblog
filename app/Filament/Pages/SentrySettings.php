<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Filament\Settings\SettingsPage;
use UnitEnum;

class SentrySettings extends SettingsPage
{
    protected static string $settingsGroup = 'sentry';

    protected static ?string $title = 'Sentry';

    protected static ?int $navigationSort = 12;

    protected static string|UnitEnum|null $navigationGroup = 'admin.cloud_services';
}
