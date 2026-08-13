<?php

use App\Enums\ReportStatus;
use App\Models\Department;
use App\Models\Municipality;
use App\Models\Report;
use App\Models\ReportAssignment;
use App\Models\ReportCategory;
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
    $this->seed(GovernmentStructureSeeder::class);
});

it('returns public transparency summary without authentication', function () {
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    Report::query()->create([
        'reporter_id' => User::factory()->create()->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
    ]);

    Report::query()->create([
        'reporter_id' => User::factory()->create()->id,
        'report_category_id' => $category->id,
        'severity' => 'medium',
        'latitude' => 12.9717,
        'longitude' => 77.5947,
        'status' => ReportStatus::Resolved,
        'resolved_at' => now()->subDay(),
    ]);

    $this->getJson('/api/v1/transparency/summary')
        ->assertOk()
        ->assertJsonPath('data.reports.total', 2)
        ->assertJsonPath('data.reports.open', 1)
        ->assertJsonPath('data.reports.resolved', 1)
        ->assertJsonStructure([
            'data' => [
                'reports',
                'by_category',
                'resolution',
            ],
        ]);
});

it('scopes transparency summary by municipality via department assignments', function () {
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();
    $municipality = Municipality::query()->where('slug', 'bengaluru')->firstOrFail();
    $department = Department::query()->where('slug', 'roads')->firstOrFail();

    $assigned = Report::query()->create([
        'reporter_id' => User::factory()->create()->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::InProgress,
    ]);

    ReportAssignment::query()->create([
        'report_id' => $assigned->id,
        'department_id' => $department->id,
        'status' => 'active',
        'assigned_at' => now(),
    ]);

    Report::query()->create([
        'reporter_id' => User::factory()->create()->id,
        'report_category_id' => $category->id,
        'severity' => 'low',
        'latitude' => 13.0,
        'longitude' => 77.6,
        'status' => ReportStatus::Reported,
    ]);

    $this->getJson('/api/v1/transparency/summary?municipality_uuid='.$municipality->uuid)
        ->assertOk()
        ->assertJsonPath('data.reports.total', 1)
        ->assertJsonPath('data.scope.municipality_slug', 'bengaluru');
});

it('lets analytics viewers access the admin transparency dashboard', function () {
    $viewer = User::factory()->create();
    $viewer->assignAdminRole(AdminRole::ANALYTICS_VIEWER);
    $token = $viewer->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->getJson('/api/v1/admin/transparency/dashboard')
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                'reports',
                'by_category',
                'by_department',
                'resolution',
                'generated_at',
            ],
        ]);
});
