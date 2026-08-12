<?php

namespace App\Filament\Resources\Moderation\Pages;

use App\Filament\Resources\Moderation\ModerationCommentResource;
use Filament\Resources\Pages\ListRecords;

class ListModerationComments extends ListRecords
{
    protected static string $resource = ModerationCommentResource::class;
}
