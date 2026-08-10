<?php

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\User;
use Database\Seeders\ReportCategoriesSeeder;

it('requires authentication to create a report', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $this->postJson('/api/v1/reports', [
        'category_slug' => 'pothole',
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
    ])->assertUnauthorized();
});

it('creates a report with location and category rules applied', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $response = $this->withToken($token)->postJson('/api/v1/reports', [
        'category_slug' => 'pothole',
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'location_accuracy' => 12.5,
        'description' => 'Large pothole near the curb.',
        'media_attached' => true,
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('data.category.slug', 'pothole')
        ->assertJsonPath('data.severity', 'high')
        ->assertJsonPath('data.status', ReportStatus::Reported->value)
        ->assertJsonStructure([
            'data' => [
                'uuid',
                'category' => ['slug', 'name', 'icon_key'],
                'location' => ['latitude', 'longitude', 'accuracy'],
            ],
        ]);

    $this->assertDatabaseHas('reports', [
        'reporter_id' => $user->id,
        'severity' => 'high',
        'description' => 'Large pothole near the curb.',
    ]);

    $this->assertDatabaseHas('report_status_histories', [
        'to_status' => ReportStatus::Reported->value,
        'actor_id' => $user->id,
    ]);
});

it('rejects reports when required media is missing', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)->postJson('/api/v1/reports', [
        'category_slug' => 'pothole',
        'severity' => 'high',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
        'media_attached' => false,
    ])->assertUnprocessable()->assertJsonPath('code', 'validation_error');
});

it('rejects invalid severity for category', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)->postJson('/api/v1/reports', [
        'category_slug' => 'garbage',
        'severity' => 'critical',
        'latitude' => 12.9716,
        'longitude' => 77.5946,
    ])->assertUnprocessable()->assertJsonPath('code', 'validation_error');
});

it('finds nearby duplicate candidates', function () {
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
    ]);

    $this->withToken($token)->postJson('/api/v1/reports/duplicate-check', [
        'category_slug' => 'pothole',
        'latitude' => 12.97161,
        'longitude' => 77.59461,
    ])
        ->assertOk()
        ->assertJsonPath('data.has_duplicates', true)
        ->assertJsonCount(1, 'data.candidates');
});

it('lists the authenticated users reports', function () {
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
    ]);

    $this->withToken($token)
        ->getJson('/api/v1/reports/mine')
        ->assertOk()
        ->assertJsonCount(1, 'data');
});
