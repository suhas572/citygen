<?php

use App\Enums\UserStatus;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\Admin\AuditLogService;
use App\Services\Admin\RoleAssignmentService;
use App\Support\Rbac\AdminPermission;
use App\Support\Rbac\AdminRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;

uses(RefreshDatabase::class);

it('seeds admin roles and permissions', function () {
    expect(AdminPermission::all())->each->toBeString();

    $this->assertDatabaseHas('roles', ['name' => AdminRole::SUPER_ADMIN, 'guard_name' => 'admin']);
    $this->assertDatabaseHas('permissions', ['name' => AdminPermission::ACCESS, 'guard_name' => 'admin']);
});

it('allows super admin panel access and denies citizens', function () {
    $admin = User::factory()->create(['email' => 'admin@example.com']);
    $admin->assignAdminRole(AdminRole::SUPER_ADMIN);

    $citizen = User::factory()->create(['email' => 'citizen@example.com']);

    expect($admin->canAccessPanel(filament()->getCurrentOrDefaultPanel()))->toBeTrue();
    expect($citizen->canAccessPanel(filament()->getCurrentOrDefaultPanel()))->toBeFalse();
});

it('denies suspended admin users from the admin panel', function () {
    $admin = User::factory()->create([
        'email' => 'suspended-admin@example.com',
        'status' => UserStatus::Suspended,
    ]);
    $admin->assignAdminRole(AdminRole::ADMIN);

    expect($admin->canAccessPanel(filament()->getCurrentOrDefaultPanel()))->toBeFalse();
});

it('enforces permission boundaries for analytics viewer', function () {
    $viewer = User::factory()->create();
    $viewer->assignAdminRole(AdminRole::ANALYTICS_VIEWER);

    expect($viewer->hasPermissionTo(AdminPermission::ANALYTICS_VIEW, 'admin'))->toBeTrue();
    expect($viewer->hasPermissionTo(AdminPermission::USERS_MANAGE, 'admin'))->toBeFalse();
    expect($viewer->hasPermissionTo(AdminPermission::ROLES_MANAGE, 'admin'))->toBeFalse();
});

it('prevents non super admins from assigning super admin role', function () {
    $admin = User::factory()->create();
    $admin->assignAdminRole(AdminRole::ADMIN);

    $target = User::factory()->create();

    expect(fn () => app(RoleAssignmentService::class)->syncRoles($admin, $target, [AdminRole::SUPER_ADMIN]))
        ->toThrow(ValidationException::class);
});

it('prevents users from changing their own roles without super admin', function () {
    $admin = User::factory()->create();
    $admin->assignAdminRole(AdminRole::ADMIN);

    expect(fn () => app(RoleAssignmentService::class)->syncRoles($admin, $admin, [AdminRole::MODERATOR]))
        ->toThrow(ValidationException::class);
});

it('records audit logs for role assignment', function () {
    $superAdmin = User::factory()->create();
    $superAdmin->assignAdminRole(AdminRole::SUPER_ADMIN);

    $target = User::factory()->create();

    app(RoleAssignmentService::class)->syncRoles($superAdmin, $target, [AdminRole::MODERATOR]);

    $this->assertDatabaseHas('audit_logs', [
        'actor_id' => $superAdmin->id,
        'action' => 'user.roles.synced',
        'entity_type' => User::class,
        'entity_id' => (string) $target->id,
    ]);
});

it('redirects guests away from the admin panel', function () {
    $this->get('/admin/login')->assertOk();
    $this->get('/admin')->assertRedirect('/admin/login');
});

it('allows admin users to access the admin panel when authenticated', function () {
    $admin = User::factory()->create([
        'email' => 'panel-admin@example.com',
    ]);
    $admin->assignAdminRole(AdminRole::ADMIN);

    $this->actingAs($admin, 'admin')
        ->get('/admin')
        ->assertOk();
});

it('denies citizen users from accessing the admin panel', function () {
    $citizen = User::factory()->create([
        'email' => 'citizen-login@example.com',
    ]);

    $this->actingAs($citizen, 'admin')
        ->get('/admin')
        ->assertForbidden();
});

it('grants super admin all permissions via gate before hook', function () {
    $superAdmin = User::factory()->create();
    $superAdmin->assignAdminRole(AdminRole::SUPER_ADMIN);

    expect($superAdmin->can('anything.custom'))->toBeTrue();
});

it('creates audit log entries through the audit service', function () {
    $admin = User::factory()->create();
    $admin->assignAdminRole(AdminRole::ADMIN);

    $log = app(AuditLogService::class)->record(
        action: 'test.action',
        entityType: User::class,
        entityId: '1',
        after: ['ok' => true],
        actor: $admin,
    );

    expect($log)->toBeInstanceOf(AuditLog::class);
    $this->assertDatabaseHas('audit_logs', ['id' => $log->id, 'action' => 'test.action']);
});
