<?php

namespace App\Filament\Resources\Configuration;

use App\Filament\Concerns\AuthorizesAdminAccess;
use App\Filament\Resources\Configuration\Pages\EditAppSetting;
use App\Filament\Resources\Configuration\Pages\ListAppSettings;
use App\Models\AppSetting;
use App\Support\Rbac\AdminPermission;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use App\Filament\Resources\Configuration\Schemas\AppSettingForm;
use App\Filament\Resources\Configuration\Tables\AppSettingsTable;

class AppSettingResource extends Resource
{
    use AuthorizesAdminAccess;

    protected static ?string $model = AppSetting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'App Settings';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'configuration/settings';

    public static function getNavigationGroup(): ?string
    {
        return 'Configuration';
    }

    public static function form(Schema $schema): Schema
    {
        return AppSettingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AppSettingsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAppSettings::route('/'),
            'edit' => EditAppSetting::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return static::adminCan(AdminPermission::SETTINGS_MANAGE);
    }

    public static function canEdit($record): bool
    {
        return static::adminCan(AdminPermission::SETTINGS_MANAGE);
    }

    public static function canCreate(): bool
    {
        return static::adminCan(AdminPermission::SETTINGS_MANAGE);
    }
}
