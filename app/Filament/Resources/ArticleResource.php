<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Support\AdminUpload;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Validation\Rule;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use UnitEnum;

class ArticleResource extends BlogResource
{
    protected static ?string $model = Article::class;

    protected static ?string $modelLabel = 'admin.article';

    protected static ?string $pluralModelLabel = 'admin.article_plural';

    protected static string|UnitEnum|null $navigationGroup = 'admin.content_management';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    /** @return list<\Filament\Schemas\Components\Component> */
    public static function fields(): array
    {
        return [
            Section::make(translate('admin.article_information'))->columns(2)->columnSpanFull()->schema([
                TextInput::make('title')->label(translate('admin.title'))->required()->maxLength(255)->columnSpanFull(),
                Select::make('category_id')->label(translate('admin.category'))->options(fn (): array => Category::orderBy('sort')->pluck('name', 'id')->all())
                    ->searchable()->required()->rules([Rule::exists('categories', 'id')->whereNull('deleted_at')]),
                TextInput::make('author')->label(translate('admin.author'))->default(fn () => config('bjyblog.author'))->required()->maxLength(255),
                Select::make('tag_ids')->label(translate('admin.tag'))->multiple()->searchable()->preload()->required()
                    ->options(fn (): array => Tag::pluck('name', 'id')->all())
                    ->nestedRecursiveRules([Rule::exists('tags', 'id')->whereNull('deleted_at')]),
                TextInput::make('keywords')->label(translate('admin.keywords'))->required()->maxLength(255),
                TextInput::make('cover')->label(translate('admin.cover_image'))->maxLength(255)->helperText(translate('admin.cover_image_help'))
                    ->suffixAction(Action::make('uploadCover')->label(translate('admin.upload_cover'))->icon('heroicon-o-arrow-up-tray')->schema([
                        FileUpload::make('image')->label(translate('admin.image'))->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp'])
                            ->maxSize(5120)->storeFiles(false)->required(),
                    ])->action(function (array $data, Set $set): void {
                        $set('cover', AdminUpload::store($data['image']));
                    })),
                Toggle::make('is_top')->label(translate('admin.pinned'))->default(false),
                Textarea::make('description')->label(translate('admin.summary'))->maxLength(255)->default('')->helperText(translate('admin.summary_help'))->columnSpanFull(),
            ]),
            Section::make(translate('admin.content_body'))->columnSpanFull()->schema([
                MarkdownEditor::make('markdown')->label('Markdown')->required()->columnSpanFull()
                    ->fileAttachmentsAcceptedFileTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp'])
                    ->fileAttachmentsMaxSize(5120)
                    ->saveUploadedFileAttachmentUsing(fn (TemporaryUploadedFile $file): string => AdminUpload::store($file))
                    ->getFileAttachmentUrlUsing(fn (string $file): string => cdn_url(ltrim($file, '/'))),
            ]),
        ];
    }

    /** @return list<\Filament\Tables\Columns\Column> */
    public static function columns(): array
    {
        return [
            TextColumn::make('title')->label(translate('admin.title'))->searchable(['title', 'keywords', 'markdown'])->limit(45)->wrap(),
            TextColumn::make('category.name')->label(translate('admin.category')),
            TextColumn::make('author')->label(translate('admin.author'))->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('views')->label(translate('admin.views'))->sortable(),
            IconColumn::make('is_top')->label(translate('admin.pinned'))->boolean(),
        ];
    }

    /** @return list<\Filament\Tables\Filters\BaseFilter> */
    public static function filters(): array
    {
        return [
            SelectFilter::make('category_id')->label(translate('admin.category'))->relationship('category', 'name'),
            TernaryFilter::make('is_top')->label(translate('admin.pinned')),
        ];
    }

    public static function table(Table $table): Table
    {
        return parent::table($table)->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListArticles::route('/'),
            'create' => Pages\CreateArticle::route('/create'),
            'edit'   => Pages\EditArticle::route('/{record}/edit'),
        ];
    }
}
