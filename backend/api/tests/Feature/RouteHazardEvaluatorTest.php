<?php

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\User;
use App\Services\Navigation\RouteHazardEvaluator;
use Database\Seeders\ReportCategoriesSeeder;

it('evaluates hazards along a route polyline', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9730,
        'longitude' => 77.6000,
        'status' => ReportStatus::CommunityVerified,
        'confidence' => 50,
    ]);

    $evaluation = app(RouteHazardEvaluator::class)->evaluate([
        ['latitude' => 12.9716, 'longitude' => 77.5946],
        ['latitude' => 12.9750, 'longitude' => 77.6063],
    ]);

    expect($evaluation['hazard_count'])->toBe(1);
    expect($evaluation['hazards'][0]['severity'])->toBe('high');
});

it('ignores low confidence and expired hazards on routes', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9730,
        'longitude' => 77.6000,
        'status' => ReportStatus::Reported,
        'confidence' => 5,
    ]);

    Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9731,
        'longitude' => 77.6001,
        'status' => ReportStatus::Reported,
        'confidence' => 50,
        'expires_at' => now()->subHour(),
    ]);

    $evaluation = app(RouteHazardEvaluator::class)->evaluate([
        ['latitude' => 12.9716, 'longitude' => 77.5946],
        ['latitude' => 12.9750, 'longitude' => 77.6063],
    ]);

    expect($evaluation['hazard_count'])->toBe(0);
});

it('evaluates hazards via api endpoint', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9730,
        'longitude' => 77.6000,
        'status' => ReportStatus::CommunityVerified,
        'confidence' => 50,
    ]);

    $this->withToken($token)
        ->postJson('/api/v1/navigation/routes/evaluate', [
            'polyline' => [
                ['latitude' => 12.9716, 'longitude' => 77.5946],
                ['latitude' => 12.9750, 'longitude' => 77.6063],
            ],
        ])
        ->assertOk()
        ->assertJsonPath('data.hazard_count', 1);
});

it('includes evaluated hazard counts when calculating routes', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => (12.9716 + 12.9750) / 2,
        'longitude' => (77.5946 + 77.6063) / 2,
        'status' => ReportStatus::CommunityVerified,
        'confidence' => 50,
    ]);

    $response = $this->withToken($token)
        ->postJson('/api/v1/navigation/routes', [
            'origin_latitude' => 12.9716,
            'origin_longitude' => 77.5946,
            'destination_latitude' => 12.9750,
            'destination_longitude' => 77.6063,
        ])
        ->assertOk();

    $hazardCounts = collect($response->json('data.routes'))->pluck('hazard_count');
    expect($hazardCounts->max())->toBeGreaterThanOrEqual(1);
});
