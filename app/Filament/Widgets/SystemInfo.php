<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\DB;
use PDO;

/** @property-read \Filament\Schemas\Schema $info */
class SystemInfo extends Widget implements HasSchemas
{
    use InteractsWithSchemas;

    protected static ?int $sort = 4;

    protected string $view = 'filament.widgets.system-info';

    protected int|string|array $columnSpan = 'full';

    public function info(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(translate('admin.system_information'))
                ->columns(['default' => 1, 'sm' => 2, 'xl' => 3])
                ->schema([
                    TextEntry::make('os')->label(translate('admin.operating_system'))->state(PHP_OS),
                    TextEntry::make('web_server')->label(translate('admin.web_server'))->state(request()->server('SERVER_SOFTWARE', translate('admin.unknown')))->wrap(),
                    TextEntry::make('php')->label('PHP')->state(PHP_VERSION),
                    TextEntry::make('laravel')->label('Laravel')->state(app()->version()),
                    TextEntry::make('database')->label(translate('admin.database'))->state(fn () => DB::connection()->getPdo()->getAttribute(PDO::ATTR_SERVER_VERSION))->wrap(),
                ]),
        ]);
    }
}
