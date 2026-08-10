<?php

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\User;
use Database\Seeders\ReportCategoriesSeeder;

it('requires authentication to discover nearby reports', function () {
    $this->getJson('/api/v1/reports/nearby?latitude=12.9716&longitude=77.5946')
        ->assertUnauthorized();
});

it('returns nearby public reports within radius', function () {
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
        'confidence' => 30,
    ]);

    Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 13.0,
        'longitude' => 78.0,
        'status' => ReportStatus::Reported,
        'confidence' => 30,
    ]);

    $this->withToken($token)
        ->getJson('/api/v1/reports/nearby?latitude=12.9716&longitude=77.5946&radius_meters=500')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.category.slug', 'pothole')
        ->assertJsonStructure([
            'data' => [
                [
                    'uuid',
                    'category' => ['slug', 'name', 'icon_key'],
                    'location' => ['latitude', 'longitude'],
                    'distance_meters',
                ],
            ],
        ]);
});

it('excludes resolved and expired reports from discovery', function () {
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
        'status' => ReportStatus::Resolved,
    ]);

    Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $category->id,
        'severity' => 'high',
        'latitude' => 12.97161,
        'longitude' => 77.59461,
        'status' => ReportStatus::Reported,
        'expires_at' => now()->subHour(),
    ]);

    $this->withToken($token)
        ->getJson('/api/v1/reports/nearby?latitude=12.9716&longitude=77.5946')
        ->assertOk()
        ->assertJsonCount(0, 'data');
});

it('filters nearby reports by category and severity', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;
    $pothole = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();
    $garbage = ReportCategory::query()->where('slug', 'garbage')->firstOrFail();

    Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $pothole->id,
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'status' => ReportStatus::Reported,
        'confidence' => 30,
    ]);

    Report::query()->create([
        'reporter_id' => $user->id,
        'report_category_id' => $garbage->id,
        'severity' => 'low',
        'latitude' => 12.97161,
        'longitude' => 77.59461,
        'status' => ReportStatus::Reported,
        'confidence' => 30,
    ]);

    $this->withToken($token)
        ->getJson('/api/v1/reports/nearby?latitude=12.9716&longitude=77.5946&category_slugs[]=garbage&severities[]=low')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.category.slug', 'garbage');
});
