<?php

declare(strict_types=1);

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\CommentResource;

class ManageComments extends ManageBlogRecords
{
    protected static string $resource = CommentResource::class;
}
