<?php

declare(strict_types=1);

namespace App\Http\Controllers\Resources;

use App\Http\Controllers\Resources\Concerns\Destroy;
use App\Http\Requests\Article\Store;
use App\Http\Resources\ArticleResource;
use App\Models\Article;
use App\Models\ArticleTag;
use Baijunyao\LaravelRestful\Traits\ForceDelete;
use Baijunyao\LaravelRestful\Traits\Index;
use Baijunyao\LaravelRestful\Traits\Restore;
use Baijunyao\LaravelRestful\Traits\Show;

class ArticleController extends Controller
{
    use Index, Show, Destroy, Restore, ForceDelete;

    /**
     * @var list<string>
     */
    protected array $allowedFilters = [
        'title', 'keywords', 'markdown',
    ];

    /**
     * @var list<string>
     */
    protected array $allowedSorts = [
        'created_at',
    ];

    public function store(Store $request, ArticleTag $article_tag): ArticleResource
    {
        $article = Article::create(
            $request->only('category_id', 'title', 'author', 'keywords', 'description', 'markdown', 'is_top', 'cover')
        );

        $article_tag->addTagIds($article->id, $request->input('tag_ids'));

        return new ArticleResource($article, static::class);
    }

    public function update(Store $request, ArticleTag $article_tag): ArticleResource
    {
        /** @var \App\Models\Article $article */
        $article = Article::findOrFail($request->route('article'));

        $result = $article->update(
            $request->only('category_id', 'title', 'author', 'keywords', 'description', 'markdown', 'is_top', 'cover')
        );

        if ($result) {
            ArticleTag::where('article_id', $request->route('article'))->forceDelete();
            $article_tag->addTagIds((int) $request->route('article'), $request->input('tag_ids'));
        }

        return new ArticleResource($article, static::class);
    }
}
