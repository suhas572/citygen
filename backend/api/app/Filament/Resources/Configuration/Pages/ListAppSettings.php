<?php

namespace App\Filament\Resources\Configuration\Pages;

use App\Filament\Resources\Configuration\AppSettingResource;
use Filament\Resources\Pages\ListRecords;

class ListAppSettings extends ListRecords
{
    protected static string $resource = AppSettingResource::class;
}
