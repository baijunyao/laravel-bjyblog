<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Models\Category;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class CategoryResource extends BlogResource
{
    protected static ?string $model = Category::class;

    protected static ?string $modelLabel = 'admin.category';

    protected static ?string $pluralModelLabel = 'admin.category_plural';

    protected static string|UnitEnum|null $navigationGroup = 'admin.content_management';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-folder';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    /** @return list<\Filament\Schemas\Components\Component> */
    public static function fields(): array
    {
        return [
            TextInput::make('name')->label(translate('admin.name'))->required()->maxLength(15)->unique(ignoreRecord: true),
            TextInput::make('slug')->label('Slug')->maxLength(255)->helperText(translate('admin.slug_help')),
            TextInput::make('keywords')->label(translate('admin.keywords'))->required()->maxLength(255),
            Textarea::make('description')->label(translate('admin.description'))->required()->maxLength(255),
            TextInput::make('sort')->label(translate('admin.sort_order'))->integer()->minValue(0)->maxValue(255)->default(0)->required(),
        ];
    }

    /** @return list<\Filament\Tables\Columns\Column> */
    public static function columns(): array
    {
        return [
            TextColumn::make('name')->label(translate('admin.name'))->searchable(),
            TextColumn::make('keywords')->label(translate('admin.keywords'))->searchable()->limit(35),
            TextColumn::make('description')->label(translate('admin.description'))->limit(40),
            TextColumn::make('sort')->label(translate('admin.sort_order'))->sortable(),
        ];
    }

    public static function table(Table $table): Table
    {
        return parent::table($table)->defaultSort('sort');
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageCategories::route('/')];
    }
}
