<?php

use App\Enums\AdoptMembershipStatus;
use App\Models\AdoptArea;
use App\Models\AdoptAreaMembership;
use App\Models\FeatureFlag;
use App\Models\User;
use App\Services\Platform\FeatureFlagService;
use App\Support\Rbac\AdminRole;
use Database\Seeders\AdoptAreaSeeder;
use Database\Seeders\FeatureFlagsSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
    $this->seed(FeatureFlagsSeeder::class);
    $this->seed(AdoptAreaSeeder::class);
    app(FeatureFlagService::class)->forgetCache();
});

it('lists available adopt areas when feature is enabled', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->getJson('/api/v1/adopt-areas')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.name', 'Market Street Block');
});

it('rejects adopt area listing when feature flag is off', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    FeatureFlag::query()->where('key', 'adopt_a_street')->update(['enabled' => false]);
    app(FeatureFlagService::class)->forgetCache();

    $this->withToken($token)
        ->getJson('/api/v1/adopt-areas')
        ->assertStatus(422);
});

it('lets citizens adopt an area and list their stewardship', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;
    $area = AdoptArea::query()->firstOrFail();

    $this->withToken($token)
        ->postJson("/api/v1/adopt-areas/{$area->uuid}/adopt")
        ->assertCreated()
        ->assertJsonPath('data.status', 'active');

    $this->withToken($token)
        ->getJson('/api/v1/adopt-areas/mine')
        ->assertOk()
        ->assertJsonCount(1, 'data');
});

it('prevents duplicate adoption of the same area', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;
    $area = AdoptArea::query()->firstOrFail();

    AdoptAreaMembership::query()->create([
        'adopt_area_id' => $area->id,
        'user_id' => $user->id,
        'status' => AdoptMembershipStatus::Active,
        'adopted_at' => now(),
    ]);

    $this->withToken($token)
        ->postJson("/api/v1/adopt-areas/{$area->uuid}/adopt")
        ->assertStatus(422);
});

it('lets stewards check in when inside the area radius', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;
    $area = AdoptArea::query()->firstOrFail();

    $membership = AdoptAreaMembership::query()->create([
        'adopt_area_id' => $area->id,
        'user_id' => $user->id,
        'status' => AdoptMembershipStatus::Active,
        'adopted_at' => now(),
    ]);

    $this->withToken($token)
        ->postJson("/api/v1/adopt-area-memberships/{$membership->uuid}/check-in", [
            'latitude' => $area->center_latitude,
            'longitude' => $area->center_longitude,
        ])
        ->assertOk()
        ->assertJsonStructure(['data' => ['last_check_in_at']]);
});

it('lets admins create adopt areas', function () {
    $admin = User::factory()->create();
    $admin->assignAdminRole(AdminRole::GOVERNMENT_ADMIN);
    $token = $admin->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/v1/admin/adopt-areas', [
            'name' => 'Oak Avenue',
            'description' => 'Sidewalk stewardship zone.',
            'center_latitude' => 37.77,
            'center_longitude' => -122.42,
            'radius_meters' => 300,
            'max_adopters' => 8,
        ])
        ->assertCreated()
        ->assertJsonPath('data.name', 'Oak Avenue');
});
