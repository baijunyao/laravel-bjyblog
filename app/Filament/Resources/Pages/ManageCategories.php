<?php

declare(strict_types=1);

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\CategoryResource;

class ManageCategories extends ManageBlogRecords
{
    protected static string $resource = CategoryResource::class;
}
