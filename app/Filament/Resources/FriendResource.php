<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Models\Friend;
use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class FriendResource extends BlogResource
{
    protected static ?string $model = Friend::class;

    protected static ?string $modelLabel = 'admin.friend_link';

    protected static ?string $pluralModelLabel = 'admin.friend_link_plural';

    protected static string|UnitEnum|null $navigationGroup = 'admin.website_management';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-link';

    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'name';

    /** @return list<\Filament\Schemas\Components\Component> */
    public static function fields(): array
    {
        return [
            TextInput::make('name')->label(translate('admin.name'))->required()->maxLength(50)->unique(ignoreRecord: true),
            TextInput::make('url')->label(translate('admin.url'))->required()->maxLength(255)->unique(ignoreRecord: true),
            TextInput::make('sort')->label(translate('admin.sort_order'))->integer()->minValue(0)->maxValue(255)->default(1),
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
        return ['index' => Pages\ManageFriends::route('/')];
    }
}
