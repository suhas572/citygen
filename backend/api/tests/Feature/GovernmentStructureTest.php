<?php

use App\Models\Department;
use App\Models\GovOrganization;
use App\Models\Municipality;
use App\Models\User;
use App\Support\Rbac\AdminRole;
use Database\Seeders\GovernmentOrganizationsSeeder;
use Database\Seeders\GovernmentStructureSeeder;
use Database\Seeders\ReportCategoriesSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
    $this->seed(ReportCategoriesSeeder::class);
    $this->seed(GovernmentOrganizationsSeeder::class);
});

it('creates departments under an organization', function () {
    $admin = User::factory()->create();
    $admin->assignAdminRole(AdminRole::GOVERNMENT_ADMIN);
    $token = $admin->createToken('test')->plainTextToken;
    $organization = GovOrganization::query()->where('slug', 'bengaluru-municipal')->firstOrFail();
    $municipality = Municipality::query()->where('slug', 'bengaluru')->firstOrFail();

    $this->withToken($token)
        ->postJson('/api/v1/admin/government/departments', [
            'organization_uuid' => $organization->uuid,
            'municipality_uuid' => $municipality->uuid,
            'name' => 'Electricity Department',
        ])
        ->assertCreated()
        ->assertJsonPath('data.name', 'Electricity Department')
        ->assertJsonPath('data.slug', 'electricity-department');

    $this->assertDatabaseHas('departments', [
        'gov_organization_id' => $organization->id,
        'slug' => 'electricity-department',
    ]);
});

it('creates jurisdictions and links them to departments', function () {
    $admin = User::factory()->create();
    $admin->assignAdminRole(AdminRole::GOVERNMENT_ADMIN);
    $token = $admin->createToken('test')->plainTextToken;
    $municipality = Municipality::query()->where('slug', 'bengaluru')->firstOrFail();
    $department = Department::query()->create([
        'gov_organization_id' => $municipality->gov_organization_id,
        'municipality_id' => $municipality->id,
        'name' => 'Roads',
        'slug' => 'roads-test',
        'status' => 'active',
    ]);

    $jurisdictionResponse = $this->withToken($token)
        ->postJson("/api/v1/admin/government/municipalities/{$municipality->uuid}/jurisdictions", [
            'name' => 'Ward 9',
            'jurisdiction_type' => 'ward',
        ])
        ->assertCreated()
        ->assertJsonPath('data.name', 'Ward 9');

    $jurisdictionUuid = $jurisdictionResponse->json('data.uuid');

    $this->withToken($token)
        ->postJson("/api/v1/admin/government/departments/{$department->uuid}/jurisdictions/{$jurisdictionUuid}")
        ->assertOk();

    expect($department->fresh()->jurisdictions()->count())->toBe(1);
});

it('assigns officers to departments', function () {
    $admin = User::factory()->create();
    $admin->assignAdminRole(AdminRole::GOVERNMENT_ADMIN);
    $officerUser = User::factory()->create();
    $token = $admin->createToken('test')->plainTextToken;
    $municipality = Municipality::query()->where('slug', 'bengaluru')->firstOrFail();

    $department = Department::query()->create([
        'gov_organization_id' => $municipality->gov_organization_id,
        'municipality_id' => $municipality->id,
        'name' => 'Sanitation',
        'slug' => 'sanitation-test',
        'status' => 'active',
    ]);

    $this->withToken($token)
        ->postJson('/api/v1/admin/government/officers', [
            'department_uuid' => $department->uuid,
            'user_uuid' => $officerUser->uuid,
            'role' => 'officer',
        ])
        ->assertCreated()
        ->assertJsonPath('data.user_uuid', $officerUser->uuid)
        ->assertJsonPath('data.department_uuid', $department->uuid);
});

it('maps report categories to departments and resolves routing', function () {
    $admin = User::factory()->create();
    $admin->assignAdminRole(AdminRole::GOVERNMENT_ADMIN);
    $token = $admin->createToken('test')->plainTextToken;

    $this->seed(GovernmentStructureSeeder::class);
    $municipality = Municipality::query()->where('slug', 'bengaluru')->firstOrFail();

    $this->withToken($token)
        ->getJson('/api/v1/admin/government/category-routing?category_slug=pothole&municipality_uuid='.$municipality->uuid)
        ->assertOk()
        ->assertJsonPath('data.category_slug', 'pothole')
        ->assertJsonPath('data.department.slug', 'roads');
});

it('lists active departments for an organization', function () {
    $admin = User::factory()->create();
    $admin->assignAdminRole(AdminRole::GOVERNMENT_ADMIN);
    $token = $admin->createToken('test')->plainTextToken;

    $this->seed(GovernmentStructureSeeder::class);
    $organization = GovOrganization::query()->where('slug', 'bengaluru-municipal')->firstOrFail();

    $this->withToken($token)
        ->getJson('/api/v1/admin/government/departments?organization_uuid='.$organization->uuid)
        ->assertOk()
        ->assertJsonFragment(['slug' => 'roads']);
});
