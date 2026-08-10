<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use App\Services\Admin\AuditLogService;
use App\Services\Admin\RoleAssignmentService;
use App\Support\Rbac\AdminPermission;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        unset($data['admin_roles']);

        return $data;
    }

    protected function afterSave(): void
    {
        $roles = $this->data['admin_roles'] ?? [];

        if (! is_array($roles)) {
            return;
        }

        /** @var User $actor */
        $actor = Auth::guard('admin')->user();

        app(RoleAssignmentService::class)->syncRoles($actor, $this->record, $roles);

        if ($this->record->wasChanged('status')) {
            app(AuditLogService::class)->record(
                action: 'user.status.updated',
                entityType: $this->record::class,
                entityId: (string) $this->record->id,
                before: ['status' => $this->record->getOriginal('status')],
                after: ['status' => $this->record->status->value],
                context: ['target_uuid' => $this->record->uuid],
                actor: $actor,
            );
        }
    }

    protected function authorizeAccess(): void
    {
        abort_unless(
            Auth::guard('admin')->user()?->can(AdminPermission::USERS_MANAGE) === true,
            403,
        );
    }
}
