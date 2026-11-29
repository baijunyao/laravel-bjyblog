<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Filament\Resources\CommentResource;
use App\Models\Comment;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestComments extends TableWidget
{
    protected static ?int $sort = 2;

    public function table(Table $table): Table
    {
        return $table->heading(translate('admin.latest_comments'))->query(Comment::query()->latest()->limit(5))->paginated(false)
            ->recordUrl(CommentResource::getUrl())->columns([
                TextColumn::make('socialiteUser.name')->label(translate('admin.user')),
                TextColumn::make('content')->label(translate('admin.comment'))->formatStateUsing(fn ($state): string => strip_tags($state))->limit(45)->wrap(),
                IconColumn::make('is_audited')->label(translate('admin.review'))->boolean(),
            ]);
    }
}
