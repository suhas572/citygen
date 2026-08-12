<?php

namespace App\Filament\Resources\Government\Tables;

use App\Enums\GovOrganizationStatus;
use App\Models\GovOrganization;
use App\Services\Government\GovOrganizationService;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class GovOrganizationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('slug')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('org_type')
                    ->badge(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (GovOrganizationStatus $state): string => match ($state) {
                        GovOrganizationStatus::Active => 'success',
                        GovOrganizationStatus::Archived => 'gray',
                    }),
                TextColumn::make('municipalities_count')
                    ->counts('municipalities')
                    ->label('Municipalities'),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('archive')
                    ->label('Archive')
                    ->icon('heroicon-o-archive-box')
                    ->color('warning')
                    ->visible(fn (GovOrganization $record): bool => $record->status === GovOrganizationStatus::Active)
                    ->requiresConfirmation()
                    ->action(function (GovOrganization $record, GovOrganizationService $service): void {
                        $service->archiveOrganization(Auth::guard('admin')->user(), $record);
                    }),
            ]);
    }
}
