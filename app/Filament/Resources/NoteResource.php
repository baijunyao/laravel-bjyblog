<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Models\Note;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use UnitEnum;

class NoteResource extends BlogResource
{
    protected static ?string $model = Note::class;

    protected static ?string $modelLabel = 'admin.note';

    protected static ?string $pluralModelLabel = 'admin.note_plural';

    protected static string|UnitEnum|null $navigationGroup = 'admin.content_management';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-bottom-center-text';

    protected static ?int $navigationSort = 6;

    protected static ?string $recordTitleAttribute = 'content';

    /** @return list<\Filament\Schemas\Components\Component> */
    public static function fields(): array
    {
        return [
            Textarea::make('content')->label(translate('admin.content'))->required()->rows(10)->columnSpanFull(),
        ];
    }

    /** @return list<\Filament\Tables\Columns\Column> */
    public static function columns(): array
    {
        return [
            TextColumn::make('content')->label(translate('admin.content'))->searchable()->limit(100)->wrap(),
        ];
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageNotes::route('/')];
    }
}
