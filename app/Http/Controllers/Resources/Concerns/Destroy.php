<?php

declare(strict_types=1);

namespace App\Http\Controllers\Resources\Concerns;

use Baijunyao\LaravelRestful\JsonResource;

trait Destroy
{
    public function destroy(): JsonResource
    {
        $modelFqcn    = $this->getModelFqcn();
        $resourceFqcn = $this->getResourceFqcn();
        $model        = $modelFqcn::findOrFail($this->getRouteId());

        $model->delete();

        // The existing admin updates its row from the deleted resource.
        return new $resourceFqcn($model, static::class);
    }
}
