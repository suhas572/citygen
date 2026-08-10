<?php

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\ReportDuplicate;
use App\Models\User;
use App\Services\Reports\DuplicateReportDetector;
use Database\Seeders\ReportCategoriesSeeder;

it('links a duplicate report to a primary report', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $primary = Report::query()->create([
        'reporter_id' => User::factory()->create()->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
        'confidence' => 30,
    ]);

    $duplicate = Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.97161,
        'longitude' => 77.59461,
        'status' => ReportStatus::Reported,
        'confidence' => 30,
    ]);

    $this->actingAs($user, 'sanctum')
        ->postJson("/api/v1/reports/{$duplicate->uuid}/duplicate-link", [
            'primary_report_uuid' => $primary->uuid,
        ])
        ->assertCreated()
        ->assertJsonPath('data.primary_report_uuid', $primary->uuid);

    expect(ReportDuplicate::query()->where('duplicate_report_id', $duplicate->id)->exists())->toBeTrue();
});

it('excludes linked duplicates from nearby discovery', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $primary = Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
        'confidence' => 30,
    ]);

    $duplicate = Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.97161,
        'longitude' => 77.59461,
        'status' => ReportStatus::Reported,
        'confidence' => 30,
    ]);

    app(DuplicateReportDetector::class)->link($user, $duplicate, $primary);

    $this->withToken($token)
        ->getJson('/api/v1/reports/nearby?latitude=12.9716&longitude=77.5946')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.uuid', $primary->uuid);
});

it('rejects linking a report to itself', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $report = Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
    ]);

    $this->actingAs($user, 'sanctum')
        ->postJson("/api/v1/reports/{$report->uuid}/duplicate-link", [
            'primary_report_uuid' => $report->uuid,
        ])
        ->assertUnprocessable();
});

it('does not return already linked reports as duplicate candidates', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $primary = Report::query()->create([
        'reporter_id' => User::factory()->create()->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
    ]);

    $duplicate = Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.97161,
        'longitude' => 77.59461,
        'status' => ReportStatus::Reported,
    ]);

    app(DuplicateReportDetector::class)->link($user, $duplicate, $primary);

    $this->withToken($token)
        ->postJson('/api/v1/reports/duplicate-check', [
            'category_slug' => 'pothole',
            'latitude' => 12.97161,
            'longitude' => 77.59461,
        ])
        ->assertOk()
        ->assertJsonPath('data.has_duplicates', true)
        ->assertJsonCount(1, 'data.candidates')
        ->assertJsonPath('data.candidates.0.uuid', $primary->uuid);
});
