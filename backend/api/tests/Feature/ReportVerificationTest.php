<?php

use App\Enums\ReportStatus;
use App\Enums\VerificationResponse;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\ReportVerification;
use App\Models\User;
use App\Services\Reports\ReportVerificationService;
use Database\Seeders\ReportCategoriesSeeder;

it('requires authentication to verify a report', function () {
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

    $this->postJson("/api/v1/reports/{$report->uuid}/verifications", [
        'response' => 'still_there',
    ])->assertUnauthorized();
});

it('records still there verifications and promotes community verified status', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $reporter = User::factory()->create();
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $report = Report::query()->create([
        'reporter_id' => $reporter->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
    ]);

    for ($i = 0; $i < 3; $i++) {
        $verifier = User::factory()->create();

        $this->actingAs($verifier, 'sanctum')
            ->postJson("/api/v1/reports/{$report->uuid}/verifications", [
                'response' => 'still_there',
                'latitude' => 12.97161,
                'longitude' => 77.59461,
            ])
            ->assertCreated()
            ->assertJsonPath('data.verification.response', 'still_there');
    }

    $report->refresh();

    expect(ReportVerification::query()->where('report_id', $report->id)->count())->toBe(3);
    expect(app(ReportVerificationService::class)->confirmationCount($report))->toBe(3);
    expect($report->status)->toBe(ReportStatus::CommunityVerified);
    expect($report->verifications()->where('response', VerificationResponse::StillThere)->count())->toBe(3);
});

it('rejects self verification', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $reporter = User::factory()->create();
    $token = $reporter->createToken('test')->plainTextToken;
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $report = Report::query()->create([
        'reporter_id' => $reporter->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
    ]);

    $this->withToken($token)
        ->postJson("/api/v1/reports/{$report->uuid}/verifications", [
            'response' => 'still_there',
        ])
        ->assertUnprocessable()
        ->assertJsonPath('code', 'validation_error');
});

it('rejects verification when verifier is too far away', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $reporter = User::factory()->create();
    $verifier = User::factory()->create();
    $token = $verifier->createToken('test')->plainTextToken;
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $report = Report::query()->create([
        'reporter_id' => $reporter->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
    ]);

    $this->withToken($token)
        ->postJson("/api/v1/reports/{$report->uuid}/verifications", [
            'response' => 'still_there',
            'latitude' => 13.5,
            'longitude' => 78.5,
        ])
        ->assertUnprocessable()
        ->assertJsonPath('code', 'validation_error');
});
