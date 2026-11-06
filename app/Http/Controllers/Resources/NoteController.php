<?php

declare(strict_types=1);

namespace App\Http\Controllers\Resources;

use App\Http\Controllers\Resources\Concerns\Destroy;
use Baijunyao\LaravelRestful\Traits\ForceDelete;
use Baijunyao\LaravelRestful\Traits\Index;
use Baijunyao\LaravelRestful\Traits\Restore;
use Baijunyao\LaravelRestful\Traits\Show;
use Baijunyao\LaravelRestful\Traits\Store;
use Baijunyao\LaravelRestful\Traits\Update;

class NoteController extends Controller
{
    use Index, Show, Store, Update, Destroy, Restore, ForceDelete;

    /**
     * @var list<string>
     */
    protected array $allowedFilters = [
        'content',
    ];

    /**
     * @var list<string>
     */
    protected array $allowedSorts = [
        'created_at',
    ];
}
