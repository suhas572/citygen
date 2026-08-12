<?php

namespace App\Filament\Resources\Configuration\Pages;

use App\Filament\Resources\Configuration\FeatureFlagResource;
use Filament\Resources\Pages\ListRecords;

class ListFeatureFlags extends ListRecords
{
    protected static string $resource = FeatureFlagResource::class;
}
