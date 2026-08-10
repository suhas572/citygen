<?php

use App\Models\ReportCategory;
use Database\Seeders\ReportCategoriesSeeder;

it('returns enabled report categories for the mobile client', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $response = $this->getJson('/api/v1/categories');

    $response
        ->assertOk()
        ->assertJsonPath('data.0.slug', 'pothole')
        ->assertJsonStructure([
            'data' => [
                [
                    'id',
                    'uuid',
                    'slug',
                    'name',
                    'icon_key',
                    'sort_order',
                    'requires_media',
                    'default_severity',
                    'allowed_severities',
                    'rules' => [
                        'lifetime_hours',
                        'verification_interval_hours',
                        'navigation_impact',
                    ],
                ],
            ],
        ]);

    expect($response->json('data'))->toHaveCount(8);
});

it('excludes disabled and archived categories from the public categories api', function () {
    $this->seed(ReportCategoriesSeeder::class);

    ReportCategory::query()->where('slug', 'garbage')->update(['is_enabled' => false]);
    ReportCategory::query()->where('slug', 'other')->update(['archived_at' => now()]);

    $response = $this->getJson('/api/v1/categories');

    $slugs = collect($response->json('data'))->pluck('slug')->all();

    expect($slugs)->not->toContain('garbage', 'other');
    expect($slugs)->toContain('pothole');
});

it('orders categories by sort order', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $response = $this->getJson('/api/v1/categories');

    $sortOrders = collect($response->json('data'))->pluck('sort_order')->all();

    expect($sortOrders)->toBe(collect($sortOrders)->sort()->values()->all());
});

it('uses slug as the stable client id', function () {
    $this->seed(ReportCategoriesSeeder::class);

    $category = ReportCategory::query()->where('slug', 'pothole')->firstOrFail();

    $this->getJson('/api/v1/categories')
        ->assertOk()
        ->assertJsonPath('data.0.id', $category->slug)
        ->assertJsonPath('data.0.uuid', $category->uuid);
});
