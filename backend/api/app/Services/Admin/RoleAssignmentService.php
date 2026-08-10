<?php

namespace App\Services\Admin;

use App\Models\User;
use App\Support\Rbac\AdminRole;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

final class RoleAssignmentService
{
    public function __construct(
        private readonly AuditLogService $auditLogs,
    ) {}

    /**
     * @param  list<string>  $roleNames
     */
    public function syncRoles(User $actor, User $target, array $roleNames): void
    {
        $this->ensureCanAssignRoles($actor, $target, $roleNames);

        DB::transaction(function () use ($actor, $target, $roleNames): void {
            $before = $target->getRoleNames('admin')->values()->all();

            $target->syncRoles(
                collect($roleNames)
                    ->map(fn (string $role) => Role::findByName($role, 'admin'))
                    ->all()
            );

            $after = $target->fresh()->getRoleNames('admin')->values()->all();

            $this->auditLogs->record(
                action: 'user.roles.synced',
                entityType: User::class,
                entityId: (string) $target->id,
                before: ['roles' => $before],
                after: ['roles' => $after],
                context: ['target_uuid' => $target->uuid],
                actor: $actor,
            );
        });
    }

    /**
     * @param  list<string>  $roleNames
     */
    private function ensureCanAssignRoles(User $actor, User $target, array $roleNames): void
    {
        if ($actor->is($target) && ! $actor->hasRole(AdminRole::SUPER_ADMIN, 'admin')) {
            throw ValidationException::withMessages([
                'roles' => ['You cannot change your own roles.'],
            ]);
        }

        if (
            in_array(AdminRole::SUPER_ADMIN, $roleNames, true)
            && ! $actor->hasRole(AdminRole::SUPER_ADMIN, 'admin')
        ) {
            throw ValidationException::withMessages([
                'roles' => ['Only a Super Admin can assign the Super Admin role.'],
            ]);
        }

        if (
            $target->hasRole(AdminRole::SUPER_ADMIN, 'admin')
            && ! $actor->hasRole(AdminRole::SUPER_ADMIN, 'admin')
            && ! in_array(AdminRole::SUPER_ADMIN, $roleNames, true)
        ) {
            throw ValidationException::withMessages([
                'roles' => ['Only a Super Admin can remove the Super Admin role from a user.'],
            ]);
        }
    }
}
