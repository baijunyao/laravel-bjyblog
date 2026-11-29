<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Models\SocialiteClient;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class SocialiteClientResource extends BlogResource
{
    protected static ?string $model = SocialiteClient::class;

    protected static ?string $modelLabel = 'admin.social_login_provider';

    protected static ?string $pluralModelLabel = 'admin.social_login_provider_plural';

    protected static string|UnitEnum|null $navigationGroup = 'admin.user_management';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-key';

    protected static ?string $recordTitleAttribute = 'name';

    /** @return list<\Filament\Schemas\Components\Component> */
    public static function fields(): array
    {
        return [
            TextInput::make('name')->label(translate('admin.platform'))->disabled()->dehydrated(false),
            TextInput::make('client_id')->label('Client ID')->maxLength(255)->dehydrateStateUsing(fn (?string $state): string => $state ?? ''),
            TextInput::make('client_secret')->label('Client Secret')->password()->revealable()->maxLength(255)->dehydrateStateUsing(fn (?string $state): string => $state ?? ''),
        ];
    }

    /** @return list<\Filament\Tables\Columns\Column> */
    public static function columns(): array
    {
        return [
            TextColumn::make('name')->label(translate('admin.platform'))->searchable(),
            TextColumn::make('client_id')->label('Client ID')->limit(50),
            TextColumn::make('client_secret')->label('Client Secret')
                ->formatStateUsing(fn ($state): string => filled($state) ? translate('admin.configured') : translate('admin.not_configured'))->placeholder(translate('admin.not_configured')),
        ];
    }

    public static function table(Table $table): Table
    {
        return parent::table($table)->filters([])->recordActions([EditAction::make()])->toolbarActions([]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageSocialiteClients::route('/')];
    }
}
