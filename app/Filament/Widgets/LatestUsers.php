<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Filament\Resources\SocialiteUserResource;
use App\Models\SocialiteUser;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestUsers extends TableWidget
{
    protected static ?int $sort = 3;

    public function table(Table $table): Table
    {
        return $table->heading(translate('admin.recently_active_users'))->query(SocialiteUser::query()->latest('updated_at')->limit(5))->paginated(false)
            ->recordUrl(SocialiteUserResource::getUrl())->columns([
                TextColumn::make('name')->label(translate('admin.nickname')),
                TextColumn::make('socialiteClient.name')->label(translate('admin.platform')),
                TextColumn::make('updated_at')->label(translate('admin.last_activity'))->since(),
            ]);
    }
}
