<?php

namespace App\Filament\Resources\Government\Pages;

use App\Filament\Resources\Government\DepartmentResource;
use Filament\Resources\Pages\ListRecords;

class ListDepartments extends ListRecords
{
    protected static string $resource = DepartmentResource::class;
}
