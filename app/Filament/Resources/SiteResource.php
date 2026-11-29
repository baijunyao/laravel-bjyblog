<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Models\Site;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use UnitEnum;

class SiteResource extends BlogResource
{
    protected static ?string $model = Site::class;

    protected static ?string $modelLabel = 'admin.recommended_blog';

    protected static ?string $pluralModelLabel = 'admin.recommended_blog_plural';

    protected static string|UnitEnum|null $navigationGroup = 'admin.website_management';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-globe-alt';

    protected static ?int $navigationSort = 8;

    protected static ?string $recordTitleAttribute = 'name';

    /** @return list<\Filament\Schemas\Components\Component> */
    public static function fields(): array
    {
        return [
            TextInput::make('name')->label(translate('admin.name'))->required()->maxLength(255)->unique(ignoreRecord: true),
            TextInput::make('url')->label(translate('admin.url'))->required()->maxLength(255)->unique(ignoreRecord: true),
            Textarea::make('description')->label(translate('admin.description'))->required()->maxLength(255)->columnSpanFull(),
            TextInput::make('sort')->label(translate('admin.sort_order'))->integer()->minValue(-128)->maxValue(127)->default(1)->required(),
            Toggle::make('audit')->label(translate('admin.approved'))->default(false),
        ];
    }

    /** @return list<\Filament\Tables\Columns\Column> */
    public static function columns(): array
    {
        return [
            TextColumn::make('name')->label(translate('admin.name'))->searchable(),
            TextColumn::make('description')->label(translate('admin.description'))->limit(40),
            TextColumn::make('url')->label(translate('admin.url'))->searchable()->limit(40),
            TextColumn::make('socialiteUser.name')->label(translate('admin.applicant'))->placeholder(translate('admin.added_by_administrator')),
            IconColumn::make('audit')->label(translate('admin.reviewed'))->boolean(),
            TextColumn::make('sort')->label(translate('admin.sort_order'))->sortable(),
        ];
    }

    public static function table(Table $table): Table
    {
        return parent::table($table)->defaultSort('sort');
    }

    /** @return list<\Filament\Tables\Filters\BaseFilter> */
    public static function filters(): array
    {
        return [TernaryFilter::make('audit')->label(translate('admin.review_status'))];
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageSites::route('/')];
    }
}
