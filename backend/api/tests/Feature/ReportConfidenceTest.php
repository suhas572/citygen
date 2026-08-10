<?php

use App\Enums\ReportStatus;
use App\Enums\VerificationResponse;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\ReportVerification;
use App\Models\User;
use App\Services\Reports\ReportConfidenceService;
use Database\Seeders\ReportCategoriesSeeder;

it('assigns base confidence to a new report', function () {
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

    $score = app(ReportConfidenceService::class)->recalculate($report);

    expect($score)->toBe((int) config('citygen.confidence.base'));
    expect($report->fresh()->confidence)->toBe($score);
});

it('increases confidence with still there verifications and community verified status', function () {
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
    ]);

    for ($i = 0; $i < 3; $i++) {
        ReportVerification::query()->create([
            'report_id' => $report->id,
            'verifier_id' => User::factory()->create()->id,
            'response' => VerificationResponse::StillThere,
        ]);
    }

    $score = app(ReportConfidenceService::class)->recalculate($report->fresh(['verifications', 'category']));

    expect($score)->toBeGreaterThan((int) config('citygen.confidence.base'));
});

it('zeros confidence for expired reports', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $report = Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Expired,
        'confidence' => 80,
    ]);

    $score = app(ReportConfidenceService::class)->recalculate($report);

    expect($score)->toBe(0);
});

it('excludes low confidence reports from nearby discovery', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
        'confidence' => 5,
    ]);

    Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.97161,
        'longitude' => 77.59461,
        'status' => ReportStatus::Reported,
        'confidence' => 50,
    ]);

    $this->withToken($token)
        ->getJson('/api/v1/reports/nearby?latitude=12.9716&longitude=77.5946')
        ->assertOk()
        ->assertJsonCount(1, 'data');
});
