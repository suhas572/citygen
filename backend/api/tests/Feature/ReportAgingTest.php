<?php

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\User;
use App\Services\Reports\ReportAgingService;
use Database\Seeders\ReportCategoriesSeeder;

it('expires reports past their lifetime', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $report = Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::CommunityVerified,
        'expires_at' => now()->subMinute(),
    ]);

    $result = app(ReportAgingService::class)->process();

    $report->refresh();

    expect($result['expired'])->toBe(1);
    expect($report->status)->toBe(ReportStatus::Expired);
    expect($report->statusHistories()->latest('id')->first()?->to_status)->toBe(ReportStatus::Expired);
});

it('flags reports due for revalidation', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $report = Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::CommunityVerified,
        'verification_due_at' => now()->subMinute(),
        'expires_at' => now()->addDay(),
    ]);

    $result = app(ReportAgingService::class)->process();

    $report->refresh();

    expect($result['revalidation_flagged'])->toBe(1);
    expect($report->status)->toBe(ReportStatus::NeedsVerification);
    expect($report->verification_due_at)->not->toBeNull();
    expect($report->verification_due_at->isFuture())->toBeTrue();
});

it('skips resolved and already expired reports', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Resolved,
        'expires_at' => now()->subHour(),
    ]);

    Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Expired,
        'expires_at' => now()->subHour(),
    ]);

    $result = app(ReportAgingService::class)->process();

    expect($result['expired'])->toBe(0);
    expect($result['revalidation_flagged'])->toBe(0);
});

it('runs aging via artisan command', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
        'expires_at' => now()->subMinute(),
    ]);

    $this->artisan('citygen:reports:age')
        ->expectsOutputToContain('1 expired')
        ->assertSuccessful();
});
