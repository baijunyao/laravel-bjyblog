<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Models\Comment;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use UnitEnum;

class CommentResource extends BlogResource
{
    protected static ?string $model = Comment::class;

    protected static ?string $modelLabel = 'admin.comment';

    protected static ?string $pluralModelLabel = 'admin.comment_plural';

    protected static string|UnitEnum|null $navigationGroup = 'admin.content_management';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static ?int $navigationSort = 9;

    protected static ?string $recordTitleAttribute = 'content';

    /** @return list<\Filament\Schemas\Components\Component> */
    public static function fields(): array
    {
        return [
            Textarea::make('content')->label(translate('admin.content'))->required()->rows(8)->columnSpanFull(),
            Toggle::make('is_audited')->label(translate('admin.approved')),
        ];
    }

    /** @return list<\Filament\Tables\Columns\Column> */
    public static function columns(): array
    {
        return [
            TextColumn::make('content')->label(translate('admin.content'))->searchable()->formatStateUsing(fn ($state): string => strip_tags($state))->limit(80)->wrap(),
            TextColumn::make('article.title')->label(translate('admin.article'))->searchable()->limit(30),
            TextColumn::make('socialiteUser.name')->label(translate('admin.user'))->searchable(),
            IconColumn::make('is_audited')->label(translate('admin.reviewed'))->boolean(),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    /** @return list<\Filament\Tables\Filters\BaseFilter> */
    public static function filters(): array
    {
        return [TernaryFilter::make('is_audited')->label(translate('admin.review_status'))];
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageComments::route('/')];
    }
}
