<?php

namespace App\Filament\Resources\Roles\Tables;

use App\Support\Rbac\AdminRole;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RolesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('permissions_count')
                    ->counts('permissions')
                    ->label('Permissions'),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                    ->visible(fn ($record): bool => ! in_array($record->name, AdminRole::all(), true)
                        || auth('admin')->user()?->hasRole(AdminRole::SUPER_ADMIN, 'admin') === true),
            ]);
    }
}
