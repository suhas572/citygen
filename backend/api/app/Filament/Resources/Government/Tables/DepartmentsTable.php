<?php

namespace App\Filament\Resources\Government\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DepartmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('slug')->toggleable(),
                TextColumn::make('organization.name')->label('Organization'),
                TextColumn::make('municipality.name')->label('Municipality')->placeholder('—'),
                TextColumn::make('status')->badge(),
                TextColumn::make('officers_count')->counts('officers')->label('Officers'),
            ]);
    }
}
