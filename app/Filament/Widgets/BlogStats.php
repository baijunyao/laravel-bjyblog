<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Article;
use App\Models\Comment;
use App\Models\Note;
use App\Models\SocialiteUser;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BlogStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make(translate('admin.article_plural'), Article::withTrashed()->count())->description(translate('admin.includes_deleted_records'))->icon('heroicon-o-document-text'),
            Stat::make(translate('admin.comment_plural'), Comment::withTrashed()->count())->description(translate('admin.pending_review_count', ['count' => (string) Comment::where('is_audited', 0)->count()]))->icon('heroicon-o-chat-bubble-left-right'),
            Stat::make(translate('admin.note_plural'), Note::withTrashed()->count())->description(translate('admin.includes_deleted_records'))->icon('heroicon-o-chat-bubble-bottom-center-text'),
            Stat::make(translate('admin.social_user_plural'), SocialiteUser::withTrashed()->count())->description(translate('admin.includes_deleted_records'))->icon('heroicon-o-users'),
        ];
    }
}
