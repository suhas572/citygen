<?php

namespace App\Filament\Resources\Configuration\Tables;

use App\Models\FeatureFlag;
use App\Services\Admin\AuditLogService;
use App\Services\Platform\FeatureFlagService;
use Filament\Actions\Action;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FeatureFlagsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('key')
            ->columns([
                TextColumn::make('key')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('label')
                    ->searchable(),
                IconColumn::make('enabled')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('scope')
                    ->badge(),
            ])
            ->recordActions([
                Action::make('enable')
                    ->label('Enable')
                    ->color('success')
                    ->icon('heroicon-o-check')
                    ->visible(fn (FeatureFlag $record): bool => ! $record->enabled)
                    ->requiresConfirmation()
                    ->action(function (FeatureFlag $record, FeatureFlagService $flags, AuditLogService $audit): void {
                        $before = ['enabled' => $record->enabled];
                        $flags->setEnabled($record, true);
                        $audit->record(
                            'feature_flag.enabled',
                            FeatureFlag::class,
                            (string) $record->id,
                            $before,
                            ['enabled' => true, 'key' => $record->key],
                        );
                    }),
                Action::make('disable')
                    ->label('Disable')
                    ->color('danger')
                    ->icon('heroicon-o-x-mark')
                    ->visible(fn (FeatureFlag $record): bool => $record->enabled)
                    ->requiresConfirmation()
                    ->action(function (FeatureFlag $record, FeatureFlagService $flags, AuditLogService $audit): void {
                        $before = ['enabled' => $record->enabled];
                        $flags->setEnabled($record, false);
                        $audit->record(
                            'feature_flag.disabled',
                            FeatureFlag::class,
                            (string) $record->id,
                            $before,
                            ['enabled' => false, 'key' => $record->key],
                        );
                    }),
            ]);
    }
}
