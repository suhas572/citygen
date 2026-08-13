<?php

use App\Enums\GovOrganizationStatus;
use App\Models\GovOrganization;
use App\Models\User;
use App\Support\Rbac\AdminPermission;
use App\Support\Rbac\AdminRole;
use Database\Seeders\GovernmentOrganizationsSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
});

it('denies citizens from managing government organizations', function () {
    $citizen = User::factory()->create();
    $token = $citizen->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/v1/admin/government/organizations', [
            'name' => 'Test Org',
        ])
        ->assertForbidden();
});

it('lets government admins create organizations and municipalities', function () {
    $admin = User::factory()->create();
    $admin->assignAdminRole(AdminRole::GOVERNMENT_ADMIN);
    $token = $admin->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/v1/admin/government/organizations', [
            'name' => 'Pune Municipal Corporation',
            'org_type' => 'municipal',
            'contact_email' => 'civic@pune.example',
        ])
        ->assertCreated()
        ->assertJsonPath('data.name', 'Pune Municipal Corporation')
        ->assertJsonPath('data.org_type', 'municipal');

    $organization = GovOrganization::query()->where('slug', 'pune-municipal-corporation')->firstOrFail();

    $this->withToken($token)
        ->postJson("/api/v1/admin/government/organizations/{$organization->uuid}/municipalities", [
            'name' => 'Pune City',
            'city_name' => 'Pune',
            'state_name' => 'Maharashtra',
        ])
        ->assertCreated()
        ->assertJsonPath('data.name', 'Pune City')
        ->assertJsonPath('data.city_name', 'Pune');

    $this->assertDatabaseHas('municipalities', [
        'gov_organization_id' => $organization->id,
        'slug' => 'pune-city',
    ]);
});

it('lists active organizations with municipalities', function () {
    $admin = User::factory()->create();
    $admin->assignAdminRole(AdminRole::GOVERNMENT_ADMIN);
    $token = $admin->createToken('test')->plainTextToken;

    $this->seed(GovernmentOrganizationsSeeder::class);

    $this->withToken($token)
        ->getJson('/api/v1/admin/government/organizations')
        ->assertOk()
        ->assertJsonPath('data.0.slug', 'bengaluru-municipal')
        ->assertJsonCount(1, 'data.0.municipalities');
});

it('archives organizations and their municipalities', function () {
    $admin = User::factory()->create();
    $admin->assignAdminRole(AdminRole::GOVERNMENT_ADMIN);
    $token = $admin->createToken('test')->plainTextToken;

    $organization = GovOrganization::query()->create([
        'name' => 'Archive Test Org',
        'slug' => 'archive-test',
        'org_type' => 'municipal',
        'status' => GovOrganizationStatus::Active,
    ]);

    $organization->municipalities()->create([
        'name' => 'Test City',
        'slug' => 'test-city',
        'status' => GovOrganizationStatus::Active,
    ]);

    $this->withToken($token)
        ->postJson("/api/v1/admin/government/organizations/{$organization->uuid}/archive")
        ->assertOk()
        ->assertJsonPath('data.status', 'archived');

    expect($organization->fresh()->status)->toBe(GovOrganizationStatus::Archived);
    expect($organization->municipalities()->first()->status)->toBe(GovOrganizationStatus::Archived);

    $this->assertDatabaseHas('audit_logs', [
        'actor_id' => $admin->id,
        'action' => 'gov_organization.archived',
    ]);
});

it('seeds government organization permissions', function () {
    expect(AdminPermission::all())->toContain(AdminPermission::GOVERNMENT_MANAGE);
});
