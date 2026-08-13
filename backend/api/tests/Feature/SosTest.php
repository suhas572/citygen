<?php

use App\Enums\SosEventStatus;
use App\Models\FeatureFlag;
use App\Models\SosEvent;
use App\Models\User;
use App\Services\Platform\FeatureFlagService;
use App\Support\Rbac\AdminRole;
use Database\Seeders\FeatureFlagsSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Database\Seeders\SosSeeder;

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
    $this->seed(FeatureFlagsSeeder::class);
    $this->seed(SosSeeder::class);
    app(FeatureFlagService::class)->forgetCache();
});

it('returns sos config when feature is enabled', function () {
    $this->getJson('/api/v1/sos/config')
        ->assertOk()
        ->assertJsonPath('data.enabled', true)
        ->assertJsonStructure([
            'data' => ['disclaimer', 'emergency_numbers', 'enabled_types'],
        ]);
});

it('returns disabled sos config when feature flag is off', function () {
    FeatureFlag::query()->where('key', 'sos')->update(['enabled' => false]);
    app(FeatureFlagService::class)->forgetCache();

    $this->getJson('/api/v1/sos/config')
        ->assertOk()
        ->assertJsonPath('data.enabled', false);
});

it('lets citizens create an sos event with location', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/v1/sos', [
            'sos_type' => 'medical',
            'latitude' => 12.9716,
            'longitude' => 77.5946,
            'description' => 'Need help',
        ])
        ->assertCreated()
        ->assertJsonPath('data.sos_type', 'medical')
        ->assertJsonPath('data.status', 'active');

    $this->assertDatabaseHas('sos_events', [
        'user_id' => $user->id,
        'status' => SosEventStatus::Active->value,
    ]);
});

it('prevents duplicate active sos alerts for the same user', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    SosEvent::query()->create([
        'user_id' => $user->id,
        'sos_type' => 'safety',
        'status' => SosEventStatus::Active,
        'latitude' => 12.97,
        'longitude' => 77.59,
    ]);

    $this->withToken($token)
        ->postJson('/api/v1/sos', [
            'sos_type' => 'fire',
            'latitude' => 12.9716,
            'longitude' => 77.5946,
        ])
        ->assertStatus(422);
});

it('lets government admins acknowledge and close sos events', function () {
    $citizen = User::factory()->create();
    $admin = User::factory()->create();
    $admin->assignAdminRole(AdminRole::GOVERNMENT_ADMIN);
    $adminToken = $admin->createToken('test')->plainTextToken;

    $event = SosEvent::query()->create([
        'user_id' => $citizen->id,
        'sos_type' => 'medical',
        'status' => SosEventStatus::Active,
        'latitude' => 12.9716,
        'longitude' => 77.5946,
    ]);

    $this->withToken($adminToken)
        ->postJson("/api/v1/admin/sos/{$event->uuid}/acknowledge")
        ->assertOk()
        ->assertJsonPath('data.status', 'acknowledged');

    $this->withToken($adminToken)
        ->postJson("/api/v1/admin/sos/{$event->uuid}/close", [
            'notes' => 'Responder on site.',
        ])
        ->assertOk()
        ->assertJsonPath('data.status', 'closed');
});

it('lists active sos events for operators', function () {
    $admin = User::factory()->create();
    $admin->assignAdminRole(AdminRole::GOVERNMENT_ADMIN);
    $token = $admin->createToken('test')->plainTextToken;

    SosEvent::query()->create([
        'user_id' => User::factory()->create()->id,
        'sos_type' => 'safety',
        'status' => SosEventStatus::Active,
        'latitude' => 12.97,
        'longitude' => 77.59,
    ]);

    $this->withToken($token)
        ->getJson('/api/v1/admin/sos/active')
        ->assertOk()
        ->assertJsonCount(1, 'data');
});
