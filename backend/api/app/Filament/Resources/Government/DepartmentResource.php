<?php

namespace App\Filament\Resources\Government;

use App\Filament\Concerns\AuthorizesAdminAccess;
use App\Filament\Resources\Government\Pages\ListDepartments;
use App\Filament\Resources\Government\Tables\DepartmentsTable;
use App\Models\Department;
use App\Support\Rbac\AdminPermission;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DepartmentResource extends Resource
{
    use AuthorizesAdminAccess;

    protected static ?string $model = Department::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static ?string $navigationLabel = 'Departments';

    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'government/departments';

    public static function getNavigationGroup(): ?string
    {
        return 'Government';
    }

    public static function table(Table $table): Table
    {
        return DepartmentsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDepartments::route('/'),
        ];
    }

    public static function canViewAny(): bool
    {
        return static::adminCan(AdminPermission::GOVERNMENT_VIEW);
    }
}
