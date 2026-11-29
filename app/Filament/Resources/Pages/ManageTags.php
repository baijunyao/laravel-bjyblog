<?php

declare(strict_types=1);

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\TagResource;

class ManageTags extends ManageBlogRecords
{
    protected static string $resource = TagResource::class;
}
