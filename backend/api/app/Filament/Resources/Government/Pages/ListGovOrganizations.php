<?php

namespace App\Filament\Resources\Government\Pages;

use App\Filament\Resources\Government\GovOrganizationResource;
use Filament\Resources\Pages\ListRecords;

class ListGovOrganizations extends ListRecords
{
    protected static string $resource = GovOrganizationResource::class;
}
