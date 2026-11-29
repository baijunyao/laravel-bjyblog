<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Models\Nav;
use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class NavResource extends BlogResource
{
    protected static ?string $model = Nav::class;

    protected static ?string $modelLabel = 'admin.navigation_menu';

    protected static ?string $pluralModelLabel = 'admin.navigation_menu_plural';

    protected static string|UnitEnum|null $navigationGroup = 'admin.website_management';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-bars-3';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'name';

    /** @return list<\Filament\Schemas\Components\Component> */
    public static function fields(): array
    {
        return [
            TextInput::make('name')->label(translate('admin.name'))->required()->maxLength(255)->unique(ignoreRecord: true),
            TextInput::make('url')->label(translate('admin.url'))->required()->maxLength(255)->helperText(translate('admin.navigation_url_help')),
            TextInput::make('sort')->label(translate('admin.sort_order'))->integer()->minValue(-128)->maxValue(127)->default(1)->required(),
        ];
    }

    /** @return list<\Filament\Tables\Columns\Column> */
    public static function columns(): array
    {
        return [
            TextColumn::make('name')->label(translate('admin.name'))->searchable(),
            TextColumn::make('url')->label(translate('admin.url'))->searchable()->limit(50),
            TextColumn::make('sort')->label(translate('admin.sort_order'))->sortable(),
        ];
    }

    public static function table(Table $table): Table
    {
        return parent::table($table)->defaultSort('sort');
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageNavs::route('/')];
    }
}
