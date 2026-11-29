<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Filament\Settings\SettingsPage;
use UnitEnum;

class TencentSettings extends SettingsPage
{
    protected static string $settingsGroup = 'tencent';

    protected static ?string $title = 'admin.tencent_cloud';

    protected static ?int $navigationSort = 10;

    protected static string|UnitEnum|null $navigationGroup = 'admin.cloud_services';
}
