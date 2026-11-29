<?php

declare(strict_types=1);

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\ArticleResource;
use App\Models\Article;
use App\Models\ArticleTag;
use App\Support\SaveArticle;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditArticle extends EditRecord
{
    protected static string $resource = ArticleResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['tag_ids'] = ArticleTag::where('article_id', $this->getRecord()->getKey())->pluck('tag_id')->all();

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        assert($record instanceof Article);

        return app(SaveArticle::class)->save($data, $record);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('preview')->label(translate('admin.view_article'))->icon('heroicon-o-arrow-top-right-on-square')
                ->url(function (): string {
                    $record = $this->getRecord();
                    assert($record instanceof Article);

                    return $record->url;
                })->openUrlInNewTab(),
            DeleteAction::make(),
        ];
    }
}
