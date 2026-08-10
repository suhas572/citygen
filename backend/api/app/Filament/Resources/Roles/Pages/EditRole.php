<?php

namespace App\Filament\Resources\Roles\Pages;

use App\Filament\Resources\Roles\RoleResource;
use App\Services\Admin\AuditLogService;
use App\Support\Rbac\AdminRole;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditRole extends EditRecord
{
    protected static string $resource = RoleResource::class;

    protected array $permissionsBefore = [];

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
        ];
    }

    protected function beforeSave(): void
    {
        $this->permissionsBefore = $this->record->permissions()->pluck('name')->sort()->values()->all();
    }

    protected function afterSave(): void
    {
        $permissionsAfter = $this->record->fresh()->permissions()->pluck('name')->sort()->values()->all();

        app(AuditLogService::class)->record(
            action: 'role.updated',
            entityType: $this->record::class,
            entityId: (string) $this->record->id,
            before: ['permissions' => $this->permissionsBefore],
            after: ['permissions' => $permissionsAfter],
            context: ['role' => $this->record->name],
        );
    }

    protected function authorizeAccess(): void
    {
        if (in_array($this->record->name, AdminRole::all(), true)) {
            abort_unless(
                auth('admin')->user()?->hasRole(AdminRole::SUPER_ADMIN, 'admin') === true
                    || auth('admin')->user()?->can('roles.manage') === true,
                403,
            );
        }
    }
}
