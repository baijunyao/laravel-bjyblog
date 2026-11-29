<?php

declare(strict_types=1);

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\FriendResource;

class ManageFriends extends ManageBlogRecords
{
    protected static string $resource = FriendResource::class;
}
