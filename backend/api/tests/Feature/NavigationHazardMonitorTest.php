<?php

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\User;
use App\Services\Navigation\NavigationHazardMonitor;
use Database\Seeders\ReportCategoriesSeeder;

it('returns hazards ahead on the navigation route', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9725,
        'longitude' => 77.5980,
        'status' => ReportStatus::CommunityVerified,
        'confidence' => 50,
    ]);

    $this->withToken($token)
        ->postJson('/api/v1/navigation/sessions/hazards-ahead', [
            'latitude' => 12.9716,
            'longitude' => 77.5946,
            'polyline' => [
                ['latitude' => 12.9716, 'longitude' => 77.5946],
                ['latitude' => 12.9750, 'longitude' => 77.6063],
            ],
        ])
        ->assertOk()
        ->assertJsonPath('data.count', 1)
        ->assertJsonStructure([
            'data' => [
                'count',
                'hazards' => [
                    [
                        'report_uuid',
                        'severity',
                        'distance_ahead_meters',
                    ],
                ],
            ],
        ]);
});

it('returns empty hazards when none are within lookahead', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/v1/navigation/sessions/hazards-ahead', [
            'latitude' => 12.9716,
            'longitude' => 77.5946,
            'polyline' => [
                ['latitude' => 12.9716, 'longitude' => 77.5946],
                ['latitude' => 12.9750, 'longitude' => 77.6063],
            ],
        ])
        ->assertOk()
        ->assertJsonPath('data.count', 0);
});

it('evaluates hazards ahead via monitor service', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.9725,
        'longitude' => 77.5980,
        'status' => ReportStatus::CommunityVerified,
        'confidence' => 50,
    ]);

    $hazards = app(NavigationHazardMonitor::class)->hazardsAhead(
        12.9716,
        77.5946,
        [
            ['latitude' => 12.9716, 'longitude' => 77.5946],
            ['latitude' => 12.9750, 'longitude' => 77.6063],
        ],
    );

    expect($hazards)->toHaveCount(1);
});
