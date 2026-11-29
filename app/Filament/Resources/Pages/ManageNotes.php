<?php

declare(strict_types=1);

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\NoteResource;

class ManageNotes extends ManageBlogRecords
{
    protected static string $resource = NoteResource::class;
}
