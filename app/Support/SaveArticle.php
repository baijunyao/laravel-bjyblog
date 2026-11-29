<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\Article;
use App\Models\ArticleTag;
use Illuminate\Support\Facades\DB;

class SaveArticle
{
    /** @param array<string, mixed> $data */
    public function save(array $data, ?Article $article = null): Article
    {
        return DB::transaction(function () use ($data, $article): Article {
            /** @var array<int, int|string> $tagIds */
            $tagIds = $data['tag_ids'] ?? [];
            $tagIds = array_map('intval', $tagIds);
            unset($data['tag_ids']);
            $data['description'] = is_string($data['description'] ?? null) ? $data['description'] : '';
            $data['cover']       = is_string($data['cover'] ?? null) ? $data['cover'] : '';

            $article ??= new Article();
            $article->fill($data)->save();

            // The legacy pivot has soft deletes and no primary key: replace it
            // including previously trashed rows.
            ArticleTag::withTrashed()->where('article_id', $article->id)->forceDelete();
            (new ArticleTag())->addTagIds($article->id, array_values(array_unique($tagIds)));

            return $article;
        });
    }
}
