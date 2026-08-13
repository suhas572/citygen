<?php

use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\User;
use App\Services\Categories\CategoryService;
use Database\Seeders\ReportCategoriesSeeder;
use Illuminate\Support\Facades\Cache;

it('returns health checks for database and cache', function () {
    $this->getJson('/api/v1/health')
        ->assertOk()
        ->assertJsonPath('data.status', 'ok')
        ->assertJsonPath('data.checks.database', 'ok')
        ->assertJsonPath('data.checks.cache', 'ok')
        ->assertHeader('X-Response-Time-Ms');
});

it('caches report categories for client listing', function () {
    $this->seed(ReportCategoriesSeeder::class);

    Cache::forget('citygen.report_categories.client');

    $service = app(CategoryService::class);
    $first = $service->listForClient();

    ReportCategory::query()->where('slug', 'other')->update(['name' => 'Changed Other']);

    $cached = $service->listForClient();
    expect($cached->firstWhere('slug', 'other')?->name)->not->toBe('Changed Other');

    $service->forgetCache();
    $fresh = $service->listForClient();
    expect($fresh->firstWhere('slug', 'other')?->name)->toBe('Changed Other');
});

it('caps nearby discovery query size before distance filtering', function () {
    $this->seed(ReportCategoriesSeeder::class);

    config([
        'citygen.discovery.max_results' => 2,
        'citygen.performance.discovery_query_cap_multiplier' => 2,
    ]);

    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;
    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    foreach (range(1, 6) as $index) {
        Report::query()->create([
            'reporter_id' => $user->id,
            'report_category_id' => $category->id,
            'severity' => 'high',
            'latitude' => 12.9716 + ($index * 0.00001),
            'longitude' => 77.5946 + ($index * 0.00001),
            'status' => 'reported',
            'visibility' => 'public',
            'confidence' => 80,
        ]);
    }

    $response = $this->withToken($token)
        ->getJson('/api/v1/reports/nearby?latitude=12.9716&longitude=77.5946&radius_meters=500')
        ->assertOk();

    expect(count($response->json('data')))->toBeLessThanOrEqual(2);
});
