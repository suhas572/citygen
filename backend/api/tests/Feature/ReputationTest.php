<?php

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\User;
use App\Models\UserReputation;
use App\Services\Reports\ReportConfidenceService;
use App\Services\Reputation\ReputationService;
use Database\Seeders\LevelsSeeder;
use Database\Seeders\ReportCategoriesSeeder;

beforeEach(function () {
    $this->seed(LevelsSeeder::class);
});

it('starts users as new citizens', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->getJson('/api/v1/me/impact')
        ->assertOk()
        ->assertJsonPath('data.trust_label', 'New citizen')
        ->assertJsonPath('data.reputation.score', 0)
        ->assertJsonPath('data.reputation.tier', 'newbie');
});

it('increases reputation after a report is created', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $reporter = User::factory()->create();
    $token = $reporter->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/v1/reports', [
            'category_slug' => 'pothole',
            'severity' => 'high',
            'latitude' => 12.9716,
            'longitude' => 77.5946,
            'media_attached' => true,
        ])
        ->assertCreated();

    $reputation = UserReputation::query()->where('user_id', $reporter->id)->first();

    expect($reputation)->not->toBeNull();
    expect($reputation->score)->toBe(3);
    expect($reputation->trust_label)->toBe('New citizen');
});

it('promotes users to reliable tier at the configured threshold', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    for ($i = 0; $i < 9; $i++) {
        Report::query()->create([
            'reporter_id' => $user->id,
            'report_category_id' => $category->id,
            'severity' => 'high',
            'latitude' => 12.9716,
            'longitude' => 77.5946,
            'status' => ReportStatus::Reported,
        ]);
    }

    $updated = app(ReputationService::class)->recalculate($user->fresh());

    expect($updated->score)->toBe(27);
    expect($updated->trust_label)->toBe('Reliable');
    expect($updated->tier->value)->toBe('reliable');
});

it('adds reporter reputation bonus to report confidence', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $reporter = User::factory()->create();
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    for ($i = 0; $i < 30; $i++) {
        Report::query()->create([
            'reporter_id' => $reporter->id,
            'report_category_id' => $category->id,
            'severity' => 'high',
            'latitude' => 12.9716,
            'longitude' => 77.5946,
            'status' => ReportStatus::Reported,
        ]);
    }

    app(ReputationService::class)->recalculate($reporter);

    $report = Report::query()->create([
        'reporter_id' => $reporter->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
        'confidence' => 25,
    ]);

    $score = app(ReportConfidenceService::class)->recalculate($report);

    expect($score)->toBeGreaterThan(25);
});
