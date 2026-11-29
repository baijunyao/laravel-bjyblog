<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Filament\Settings\SettingsPage;
use UnitEnum;

class BaiduSettings extends SettingsPage
{
    protected static string $settingsGroup = 'baidu';

    protected static ?string $title = 'admin.baidu_cloud';

    protected static ?int $navigationSort = 11;

    protected static string|UnitEnum|null $navigationGroup = 'admin.cloud_services';
}
