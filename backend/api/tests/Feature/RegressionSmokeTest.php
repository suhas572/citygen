<?php

use App\Models\User;
use Database\Seeders\FeatureFlagsSeeder;
use Database\Seeders\ReportCategoriesSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;

/**
 * Smoke tests grouping critical citizen journeys for release regression.
 */
beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
    $this->seed(FeatureFlagsSeeder::class);
    $this->seed(ReportCategoriesSeeder::class);
});

it('regression: citizen can authenticate and load profile', function () {
    $user = User::factory()->create();
    $token = $user->createToken('regression')->plainTextToken;

    $this->withToken($token)
        ->getJson('/api/v1/me')
        ->assertOk()
        ->assertJsonPath('data.uuid', $user->uuid);

    $this->withToken($token)
        ->getJson('/api/v1/config')
        ->assertOk()
        ->assertJsonStructure(['data' => ['feature_flags']]);
});

it('regression: citizen can discover map reports and categories', function () {
    $user = User::factory()->create();
    $token = $user->createToken('regression')->plainTextToken;

    $this->withToken($token)
        ->getJson('/api/v1/categories')
        ->assertOk()
        ->assertJsonCount(8, 'data');

    $this->withToken($token)
        ->getJson('/api/v1/reports/nearby?latitude=37.7749&longitude=-122.4194')
        ->assertOk();
});

it('regression: public transparency and health endpoints respond', function () {
    $this->getJson('/api/v1/health')
        ->assertOk()
        ->assertJsonPath('data.status', 'ok');

    $this->getJson('/api/v1/transparency/summary')
        ->assertOk()
        ->assertJsonStructure(['data' => ['reports']]);
});
