<?php

namespace App\Filament\Resources\Configuration;

use App\Filament\Concerns\AuthorizesAdminAccess;
use App\Filament\Resources\Configuration\Pages\ListFeatureFlags;
use App\Filament\Resources\Configuration\Tables\FeatureFlagsTable;
use App\Models\FeatureFlag;
use App\Support\Rbac\AdminPermission;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FeatureFlagResource extends Resource
{
    use AuthorizesAdminAccess;

    protected static ?string $model = FeatureFlag::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFlag;

    protected static ?string $navigationLabel = 'Feature Flags';

    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'configuration/feature-flags';

    public static function getNavigationGroup(): ?string
    {
        return 'Configuration';
    }

    public static function table(Table $table): Table
    {
        return FeatureFlagsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFeatureFlags::route('/'),
        ];
    }

    public static function canViewAny(): bool
    {
        return static::adminCan(AdminPermission::SETTINGS_MANAGE);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }
}
