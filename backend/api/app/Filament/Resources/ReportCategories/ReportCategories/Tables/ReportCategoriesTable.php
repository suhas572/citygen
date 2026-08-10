<?php

namespace App\Filament\Resources\ReportCategories\ReportCategories\Tables;

use App\Models\ReportCategory;
use App\Services\Categories\CategoryService;
use App\Support\Rbac\AdminPermission;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class ReportCategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('sort_order')
                    ->sortable(),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('slug')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('icon_key')
                    ->toggleable(),
                TextColumn::make('default_severity')
                    ->badge(),
                IconColumn::make('is_enabled')
                    ->boolean(),
                IconColumn::make('requires_media')
                    ->boolean(),
                TextColumn::make('archived_at')
                    ->dateTime()
                    ->placeholder('Active')
                    ->toggleable(),
            ])
            ->filters([
                TernaryFilter::make('is_enabled'),
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('archive')
                    ->label('Archive')
                    ->icon('heroicon-o-archive-box')
                    ->color('warning')
                    ->visible(fn (ReportCategory $record): bool => Auth::guard('admin')->user()?->can(AdminPermission::CATEGORIES_MANAGE) === true
                        && ! $record->isArchived())
                    ->requiresConfirmation()
                    ->action(fn (ReportCategory $record, CategoryService $categories) => $categories->archive(
                        Auth::guard('admin')->user(),
                        $record,
                    )),
            ]);
    }
}
