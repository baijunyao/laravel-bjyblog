<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Filament\Settings\SettingsPage;
use UnitEnum;

class AliyunSettings extends SettingsPage
{
    protected static string $settingsGroup = 'aliyun';

    protected static ?string $title = 'admin.alibaba_cloud';

    protected static ?int $navigationSort = 9;

    protected static string|UnitEnum|null $navigationGroup = 'admin.cloud_services';
}
