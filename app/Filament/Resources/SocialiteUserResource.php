<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Models\SocialiteUser;
use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use UnitEnum;

class SocialiteUserResource extends BlogResource
{
    protected static ?string $model = SocialiteUser::class;

    protected static ?string $modelLabel = 'admin.social_user';

    protected static ?string $pluralModelLabel = 'admin.social_user_plural';

    protected static string|UnitEnum|null $navigationGroup = 'admin.user_management';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static ?int $navigationSort = 10;

    protected static ?string $recordTitleAttribute = 'name';

    /** @return list<\Filament\Schemas\Components\Component> */
    public static function fields(): array
    {
        return [
            TextInput::make('name')->label(translate('admin.nickname'))->required()->maxLength(255),
            TextInput::make('email')->label(translate('admin.email'))->email()->maxLength(255)->dehydrateStateUsing(fn (?string $state): string => $state ?? ''),
            Toggle::make('is_admin')->label(translate('admin.comment_moderator'))->helperText(translate('admin.moderator_help')),
            Toggle::make('is_blocked')->label(translate('admin.block_login')),
        ];
    }

    /** @return list<\Filament\Tables\Columns\Column> */
    public static function columns(): array
    {
        return [
            TextColumn::make('name')->label(translate('admin.nickname'))->searchable(),
            TextColumn::make('email')->label(translate('admin.email'))->searchable(),
            TextColumn::make('socialiteClient.name')->label(translate('admin.login_provider')),
            IconColumn::make('is_admin')->label(translate('admin.comment_moderator'))->boolean(),
            IconColumn::make('is_blocked')->label(translate('admin.blocked'))->boolean(),
            TextColumn::make('login_times')->label(translate('admin.login_count'))->sortable(),
            TextColumn::make('last_login_ip')->label(translate('admin.last_login_ip'))->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    /** @return list<\Filament\Tables\Filters\BaseFilter> */
    public static function filters(): array
    {
        return [
            TernaryFilter::make('is_admin')->label(translate('admin.comment_moderator')),
            TernaryFilter::make('is_blocked')->label(translate('admin.block_status')),
            SelectFilter::make('socialite_client_id')->label(translate('admin.login_provider'))->relationship('socialiteClient', 'name'),
        ];
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageSocialiteUsers::route('/')];
    }
}
