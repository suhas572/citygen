<?php

namespace App\Filament\Resources\Government;

use App\Enums\GovOrganizationType;
use App\Filament\Concerns\AuthorizesAdminAccess;
use App\Filament\Resources\Government\Pages\CreateGovOrganization;
use App\Filament\Resources\Government\Pages\EditGovOrganization;
use App\Filament\Resources\Government\Pages\ListGovOrganizations;
use App\Filament\Resources\Government\Schemas\GovOrganizationForm;
use App\Filament\Resources\Government\Tables\GovOrganizationsTable;
use App\Models\GovOrganization;
use App\Support\Rbac\AdminPermission;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class GovOrganizationResource extends Resource
{
    use AuthorizesAdminAccess;

    protected static ?string $model = GovOrganization::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingLibrary;

    protected static ?string $navigationLabel = 'Organizations';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'government/organizations';

    public static function getNavigationGroup(): ?string
    {
        return 'Government';
    }

    public static function form(Schema $schema): Schema
    {
        return GovOrganizationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GovOrganizationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGovOrganizations::route('/'),
            'create' => CreateGovOrganization::route('/create'),
            'edit' => EditGovOrganization::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return static::adminCan(AdminPermission::GOVERNMENT_VIEW);
    }

    public static function canCreate(): bool
    {
        return static::adminCan(AdminPermission::GOVERNMENT_MANAGE);
    }

    public static function canEdit($record): bool
    {
        return static::adminCan(AdminPermission::GOVERNMENT_MANAGE);
    }
}
