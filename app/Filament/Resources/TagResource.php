<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Models\Tag;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use UnitEnum;

class TagResource extends BlogResource
{
    protected static ?string $model = Tag::class;

    protected static ?string $modelLabel = 'admin.tag';

    protected static ?string $pluralModelLabel = 'admin.tag_plural';

    protected static string|UnitEnum|null $navigationGroup = 'admin.content_management';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-tag';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'name';

    /** @return list<\Filament\Schemas\Components\Component> */
    public static function fields(): array
    {
        return [
            TextInput::make('name')->label(translate('admin.name'))->required()->maxLength(20)->unique(ignoreRecord: true),
            TextInput::make('slug')->label('Slug')->maxLength(255)->helperText(translate('admin.slug_help')),
            TextInput::make('keywords')->label(translate('admin.keywords'))->required()->maxLength(255),
            Textarea::make('description')->label(translate('admin.description'))->required()->maxLength(255),
        ];
    }

    /** @return list<\Filament\Tables\Columns\Column> */
    public static function columns(): array
    {
        return [
            TextColumn::make('name')->label(translate('admin.name'))->searchable(),
            TextColumn::make('keywords')->label(translate('admin.keywords'))->searchable()->limit(35),
            TextColumn::make('description')->label(translate('admin.description'))->limit(40),
        ];
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageTags::route('/')];
    }
}
