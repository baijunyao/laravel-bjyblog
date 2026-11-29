<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Models\User;
use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class UserResource extends BlogResource
{
    protected static ?string $model = User::class;

    protected static ?string $modelLabel = 'admin.administrator';

    protected static ?string $pluralModelLabel = 'admin.administrator_plural';

    protected static string|UnitEnum|null $navigationGroup = 'admin.user_management';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-shield-check';

    protected static ?int $navigationSort = 11;

    protected static ?string $recordTitleAttribute = 'name';

    /** @return list<\Filament\Schemas\Components\Component> */
    public static function fields(): array
    {
        return [
            TextInput::make('name')->label(translate('admin.full_name'))->required()->maxLength(255),
            TextInput::make('email')->label(translate('admin.email'))->email()->required()->maxLength(255)->unique(ignoreRecord: true),
            TextInput::make('password')->label(translate('admin.password'))->password()->revealable()->minLength(8)->maxLength(255)
                ->afterStateHydrated(fn (TextInput $component) => $component->state(''))
                ->required(fn (string $operation): bool => $operation === 'create')
                ->dehydrated(fn (?string $state): bool => filled($state))
                ->helperText(translate('admin.password_help')),
        ];
    }

    /** @return list<\Filament\Tables\Columns\Column> */
    public static function columns(): array
    {
        return [
            TextColumn::make('name')->label(translate('admin.full_name'))->searchable(),
            TextColumn::make('email')->label(translate('admin.email'))->searchable(),
        ];
    }

    public static function getDeleteAuthorizationResponse(Model $record): Response
    {
        return $record->getKey() === auth('admin')->id()
            ? Response::deny(translate('admin.cannot_delete_current_administrator'))
            : parent::getDeleteAuthorizationResponse($record);
    }

    public static function getForceDeleteAuthorizationResponse(Model $record): Response
    {
        return $record->getKey() === auth('admin')->id()
            ? Response::deny(translate('admin.cannot_delete_current_administrator'))
            : parent::getForceDeleteAuthorizationResponse($record);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageUsers::route('/')];
    }
}
