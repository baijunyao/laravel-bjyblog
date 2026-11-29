<?php

declare(strict_types=1);

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\UserResource;

class ManageUsers extends ManageBlogRecords
{
    protected static string $resource = UserResource::class;
}
