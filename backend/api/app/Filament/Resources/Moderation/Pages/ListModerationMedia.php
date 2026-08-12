<?php

namespace App\Filament\Resources\Moderation\Pages;

use App\Filament\Resources\Moderation\ModerationMediaResource;
use Filament\Resources\Pages\ListRecords;

class ListModerationMedia extends ListRecords
{
    protected static string $resource = ModerationMediaResource::class;
}
