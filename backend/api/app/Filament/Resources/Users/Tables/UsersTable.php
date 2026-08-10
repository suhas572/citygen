<?php

namespace App\Filament\Resources\Users\Tables;

use App\Enums\UserStatus;
use App\Models\User;
use App\Services\Admin\AuditLogService;
use App\Support\Rbac\AdminPermission;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->searchable(),
                TextColumn::make('phone')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (UserStatus $state): string => ucfirst($state->value))
                    ->sortable(),
                TextColumn::make('roles.name')
                    ->label('Admin roles')
                    ->badge()
                    ->placeholder('—'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(collect(UserStatus::cases())->mapWithKeys(
                        fn (UserStatus $status) => [$status->value => ucfirst($status->value)]
                    )->all()),
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('suspend')
                    ->label('Suspend')
                    ->icon('heroicon-o-pause-circle')
                    ->color('warning')
                    ->visible(fn (User $record): bool => Auth::guard('admin')->user()?->can(AdminPermission::USERS_BAN) === true
                        && $record->status === UserStatus::Active)
                    ->requiresConfirmation()
                    ->action(function (User $record, AuditLogService $auditLogs): void {
                        $before = ['status' => $record->status->value];
                        $record->update(['status' => UserStatus::Suspended]);
                        $record->tokens()->delete();

                        $auditLogs->record(
                            action: 'user.suspended',
                            entityType: User::class,
                            entityId: (string) $record->id,
                            before: $before,
                            after: ['status' => UserStatus::Suspended->value],
                            context: ['target_uuid' => $record->uuid],
                        );
                    }),
                Action::make('ban')
                    ->label('Ban')
                    ->icon('heroicon-o-no-symbol')
                    ->color('danger')
                    ->visible(fn (User $record): bool => Auth::guard('admin')->user()?->can(AdminPermission::USERS_BAN) === true
                        && $record->status !== UserStatus::Banned)
                    ->requiresConfirmation()
                    ->action(function (User $record, AuditLogService $auditLogs): void {
                        $before = ['status' => $record->status->value];
                        $record->update(['status' => UserStatus::Banned]);
                        $record->tokens()->delete();

                        $auditLogs->record(
                            action: 'user.banned',
                            entityType: User::class,
                            entityId: (string) $record->id,
                            before: $before,
                            after: ['status' => UserStatus::Banned->value],
                            context: ['target_uuid' => $record->uuid],
                        );
                    }),
                Action::make('restore_active')
                    ->label('Restore active')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (User $record): bool => Auth::guard('admin')->user()?->can(AdminPermission::USERS_BAN) === true
                        && $record->status !== UserStatus::Active)
                    ->requiresConfirmation()
                    ->action(function (User $record, AuditLogService $auditLogs): void {
                        $before = ['status' => $record->status->value];
                        $record->update(['status' => UserStatus::Active]);

                        $auditLogs->record(
                            action: 'user.restored',
                            entityType: User::class,
                            entityId: (string) $record->id,
                            before: $before,
                            after: ['status' => UserStatus::Active->value],
                            context: ['target_uuid' => $record->uuid],
                        );
                    }),
            ]);
    }
}
