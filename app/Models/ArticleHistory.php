<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Schemas\ArticleHistorySchema;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArticleHistory extends ArticleHistorySchema
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'article_id',
        'markdown',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
     * @return BelongsTo<Article, $this>
     */
    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }
}
