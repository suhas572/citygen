<?php

namespace App\Filament\Resources\ReportCategories\ReportCategories;

use App\Filament\Concerns\AuthorizesAdminAccess;
use App\Filament\Resources\ReportCategories\ReportCategories\Pages\CreateReportCategory;
use App\Filament\Resources\ReportCategories\ReportCategories\Pages\EditReportCategory;
use App\Filament\Resources\ReportCategories\ReportCategories\Pages\ListReportCategories;
use App\Filament\Resources\ReportCategories\ReportCategories\Schemas\ReportCategoryForm;
use App\Filament\Resources\ReportCategories\ReportCategories\Tables\ReportCategoriesTable;
use App\Models\ReportCategory;
use App\Support\Rbac\AdminPermission;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ReportCategoryResource extends Resource
{
    use AuthorizesAdminAccess;

    protected static ?string $model = ReportCategory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static ?string $navigationLabel = 'Report Categories';

    protected static ?string $modelLabel = 'Report Category';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return ReportCategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ReportCategoriesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListReportCategories::route('/'),
            'create' => CreateReportCategory::route('/create'),
            'edit' => EditReportCategory::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return static::adminCan(AdminPermission::CATEGORIES_MANAGE);
    }

    public static function canCreate(): bool
    {
        return static::adminCan(AdminPermission::CATEGORIES_MANAGE);
    }

    public static function canEdit($record): bool
    {
        return static::adminCan(AdminPermission::CATEGORIES_MANAGE);
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
