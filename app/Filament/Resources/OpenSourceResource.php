<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Models\OpenSource;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class OpenSourceResource extends BlogResource
{
    protected static ?string $model = OpenSource::class;

    protected static ?string $modelLabel = 'admin.open_source_project';

    protected static ?string $pluralModelLabel = 'admin.open_source_project_plural';

    protected static string|UnitEnum|null $navigationGroup = 'admin.website_management';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-code-bracket';

    protected static ?int $navigationSort = 7;

    protected static ?string $recordTitleAttribute = 'name';

    /** @return list<\Filament\Schemas\Components\Component> */
    public static function fields(): array
    {
        return [
            Select::make('type')->label(translate('admin.platform'))->options([1 => 'GitHub', 2 => 'Gitee'])->default(1)->required(),
            TextInput::make('name')->label(translate('admin.repository_name'))->placeholder('owner/repository')->required()->maxLength(255),
            TextInput::make('sort')->label(translate('admin.sort_order'))->integer()->minValue(-128)->maxValue(127)->default(1)->required(),
        ];
    }

    /** @return list<\Filament\Tables\Columns\Column> */
    public static function columns(): array
    {
        return [
            TextColumn::make('name')->label(translate('admin.repository_name'))->searchable(),
            TextColumn::make('type')->label(translate('admin.platform'))->formatStateUsing(fn ($state): string => (int) $state === 1 ? 'GitHub' : 'Gitee')->badge(),
            TextColumn::make('sort')->label(translate('admin.sort_order'))->sortable(),
        ];
    }

    public static function table(Table $table): Table
    {
        return parent::table($table)->defaultSort('sort');
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageOpenSources::route('/')];
    }
}
