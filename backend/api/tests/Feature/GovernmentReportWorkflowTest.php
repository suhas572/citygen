<?php

use App\Enums\ReportStatus;
use App\Models\Department;
use App\Models\GovOfficer;
use App\Models\Municipality;
use App\Models\Report;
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

it('sends a community verified report to the mapped department', function () {
    $admin = User::factory()->create();
    $admin->assignAdminRole(AdminRole::GOVERNMENT_ADMIN);
    $token = $admin->createToken('test')->plainTextToken;
    $category = \App\Models\ReportCategory::query()->where('slug', 'pothole')->firstOrFail();
    $municipality = Municipality::query()->where('slug', 'bengaluru')->firstOrFail();

    $report = Report::query()->create([
        'reporter_id' => User::factory()->create()->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::CommunityVerified,
    ]);

    $this->withToken($token)
        ->postJson("/api/v1/admin/government/reports/{$report->uuid}/send-to-department", [
            'municipality_uuid' => $municipality->uuid,
        ])
        ->assertOk()
        ->assertJsonPath('data.department_name', 'Roads Department');

    expect($report->fresh()->status)->toBe(ReportStatus::SentToDepartment);
    $this->assertDatabaseHas('report_assignments', ['report_id' => $report->id]);
});

it('marks assigned reports in progress and resolves them', function () {
    $admin = User::factory()->create();
    $admin->assignAdminRole(AdminRole::GOVERNMENT_ADMIN);
    $token = $admin->createToken('test')->plainTextToken;
    $category = \App\Models\ReportCategory::query()->where('slug', 'pothole')->firstOrFail();
    $municipality = Municipality::query()->where('slug', 'bengaluru')->firstOrFail();

    $report = Report::query()->create([
        'reporter_id' => User::factory()->create()->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::CommunityVerified,
    ]);

    $this->withToken($token)
        ->postJson("/api/v1/admin/government/reports/{$report->uuid}/send-to-department", [
            'municipality_uuid' => $municipality->uuid,
        ])
        ->assertOk();

    $this->withToken($token)
        ->postJson("/api/v1/admin/government/reports/{$report->uuid}/in-progress")
        ->assertOk()
        ->assertJsonPath('data.status', 'in_progress');

    $this->withToken($token)
        ->postJson("/api/v1/admin/government/reports/{$report->uuid}/resolve", [
            'notes' => 'Pothole filled.',
        ])
        ->assertOk()
        ->assertJsonPath('data.status', 'resolved')
        ->assertJsonPath('data.citizen_status_label', 'Resolved');

    expect($report->fresh()->resolved_at)->not->toBeNull();
});

it('assigns officers and posts official updates visible on report detail', function () {
    $admin = User::factory()->create();
    $admin->assignAdminRole(AdminRole::GOVERNMENT_ADMIN);
    $officerUser = User::factory()->create();
    $token = $admin->createToken('test')->plainTextToken;
    $reporter = User::factory()->create();
    $reporterToken = $reporter->createToken('test')->plainTextToken;
    $category = \App\Models\ReportCategory::query()->where('slug', 'pothole')->firstOrFail();
    $department = Department::query()->where('slug', 'roads')->firstOrFail();
    $municipality = Municipality::query()->where('slug', 'bengaluru')->firstOrFail();

    $officer = GovOfficer::query()->create([
        'user_id' => $officerUser->id,
        'department_id' => $department->id,
        'role' => 'officer',
        'status' => 'active',
        'assigned_at' => now(),
    ]);

    $report = Report::query()->create([
        'reporter_id' => $reporter->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::CommunityVerified,
    ]);

    $this->withToken($token)
        ->postJson("/api/v1/admin/government/reports/{$report->uuid}/send-to-department", [
            'municipality_uuid' => $municipality->uuid,
        ])
        ->assertOk();

    $this->withToken($token)
        ->postJson("/api/v1/admin/government/reports/{$report->uuid}/assign-officer", [
            'officer_uuid' => $officer->uuid,
        ])
        ->assertOk()
        ->assertJsonPath('data.officer_uuid', $officer->uuid);

    $this->withToken($token)
        ->postJson("/api/v1/admin/government/reports/{$report->uuid}/official-updates", [
            'body' => 'Crew scheduled for tomorrow morning.',
        ])
        ->assertCreated();

    $this->withToken($reporterToken)
        ->getJson("/api/v1/reports/{$report->uuid}")
        ->assertOk()
        ->assertJsonPath('data.assignment.department_name', 'Roads Department')
        ->assertJsonPath('data.official_updates.0.body', 'Crew scheduled for tomorrow morning.');
});

it('records assignment history when reassigning departments', function () {
    $admin = User::factory()->create();
    $admin->assignAdminRole(AdminRole::GOVERNMENT_ADMIN);
    $token = $admin->createToken('test')->plainTextToken;
    $category = \App\Models\ReportCategory::query()->where('slug', 'pothole')->firstOrFail();
    $roads = Department::query()->where('slug', 'roads')->firstOrFail();
    $water = Department::query()->where('slug', 'water')->firstOrFail();
    $municipality = Municipality::query()->where('slug', 'bengaluru')->firstOrFail();

    $report = Report::query()->create([
        'reporter_id' => User::factory()->create()->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::CommunityVerified,
    ]);

    $this->withToken($token)
        ->postJson("/api/v1/admin/government/reports/{$report->uuid}/send-to-department", [
            'department_uuid' => $roads->uuid,
        ])
        ->assertOk();

    $this->withToken($token)
        ->postJson("/api/v1/admin/government/reports/{$report->uuid}/reassign", [
            'department_uuid' => $water->uuid,
            'reason' => 'Misclassified as roads issue.',
        ])
        ->assertOk()
        ->assertJsonPath('data.department_uuid', $water->uuid);

    $this->assertDatabaseHas('report_assignment_histories', [
        'report_id' => $report->id,
        'action' => 'reassigned',
    ]);
});
