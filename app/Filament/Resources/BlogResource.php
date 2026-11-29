<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

abstract class BlogResource extends Resource
{
    protected static bool $hasTitleCaseModelLabel = false;

    public static function getModelLabel(): string
    {
        return translate(parent::getModelLabel());
    }

    public static function getPluralModelLabel(): string
    {
        return translate(parent::getPluralModelLabel());
    }

    public static function getNavigationGroup(): ?string
    {
        $group = parent::getNavigationGroup();

        return is_string($group) ? translate($group) : null;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components(static::fields())->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('ID')->sortable()->toggleable(isToggledHiddenByDefault: true),
                ...static::columns(),
                TextColumn::make('deleted_at')->label(translate('admin.status'))->badge()
                    ->formatStateUsing(fn ($state): string => $state ? translate('admin.deleted') : translate('admin.active'))
                    ->placeholder(translate('admin.active'))->color('danger'),
                TextColumn::make('created_at')->label(translate('admin.created_at'))->dateTime('Y-m-d H:i')->sortable(),
            ])
            ->defaultSort('id', 'desc')
            ->filters([TrashedFilter::make()->label(translate('admin.recycle_bin')), ...static::filters()])
            ->recordActions([
                EditAction::make()->visible(fn (Model $record): bool => $record->getAttribute('deleted_at') === null),
                DeleteAction::make(),
                RestoreAction::make(),
                ForceDeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->authorizeIndividualRecords(),
                    RestoreBulkAction::make()->authorizeIndividualRecords(),
                    ForceDeleteBulkAction::make()->authorizeIndividualRecords(),
                ]),
            ])
            ->emptyStateHeading(translate('admin.no_records'));
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    /** @return list<\Filament\Schemas\Components\Component> */
    abstract public static function fields(): array;

    /** @return list<\Filament\Tables\Columns\Column> */
    abstract public static function columns(): array;

    /** @return list<\Filament\Tables\Filters\BaseFilter> */
    public static function filters(): array
    {
        return [];
    }
}
