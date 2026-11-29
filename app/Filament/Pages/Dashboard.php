<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use Filament\Actions\Action;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'admin.home';

    public function getTitle(): string
    {
        return translate('admin.home');
    }

    public static function getNavigationLabel(): string
    {
        return translate('admin.home');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('viewBlog')
                ->label(translate('admin.view_blog'))
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->url('/')
                ->openUrlInNewTab(),
        ];
    }
}
