<?php

declare(strict_types=1);

namespace App\Http\Controllers\Resources;

use Baijunyao\LaravelRestful\JsonResource;
use Baijunyao\LaravelRestful\ResourceCollection;
use Baijunyao\LaravelRestful\RestfulController;
use Illuminate\Database\Eloquent\Model;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class Controller extends RestfulController
{
    /**
     * @var list<string>
     */
    protected array $allowedSorts = [
        'id',
        'created_at',
    ];

    /**
     * @return class-string<JsonResource>
     */
    public function getResourceFqcn(): string
    {
        $resource = parent::getResourceFqcn();

        assert(is_subclass_of($resource, JsonResource::class));

        return $resource;
    }

    /**
     * @return class-string<ResourceCollection>
     */
    public function getResourceCollectionFqcn(): string
    {
        $collection = parent::getResourceCollectionFqcn();

        assert(is_subclass_of($collection, ResourceCollection::class));

        return $collection;
    }

    /**
     * @return class-string<Model>
     */
    public function getModelFqcn(): string
    {
        $model = parent::getModelFqcn();

        assert(is_subclass_of($model, Model::class));

        return $model;
    }

    public function getRouteId(): int|string
    {
        return parent::getRouteId();
    }

    /**
     * @return QueryBuilder<Model>
     */
    public function makeQueryBuilder(string $action): QueryBuilder
    {
        return parent::makeQueryBuilder($action);
    }

    /**
     * @return array<int,mixed>
     */
    public function getAllowedFilters(): array
    {
        $filters = parent::getAllowedFilters();

        $filters[] = AllowedFilter::trashed();

        return $filters;
    }
}
