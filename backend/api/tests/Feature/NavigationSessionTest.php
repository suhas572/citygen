<?php

use App\Models\NavigationSession;
use App\Models\User;

it('requires authentication to start navigation session', function () {
    $this->postJson('/api/v1/navigation/sessions', [
        'destination_name' => 'City Hospital',
        'destination_latitude' => 12.9750,
        'destination_longitude' => 77.6063,
        'route_id' => 'fastest',
        'route_label' => 'Fastest',
        'duration_minutes' => 20,
        'distance_km' => 8.4,
    ])->assertUnauthorized();
});

it('starts and ends a navigation session', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $response = $this->withToken($token)
        ->postJson('/api/v1/navigation/sessions', [
            'destination_name' => 'City Hospital',
            'destination_latitude' => 12.9750,
            'destination_longitude' => 77.6063,
            'route_id' => 'fastest',
            'route_label' => 'Fastest',
            'duration_minutes' => 20,
            'distance_km' => 8.4,
        ])
        ->assertCreated()
        ->assertJsonPath('data.status', 'active')
        ->assertJsonPath('data.destination_name', 'City Hospital');

    $sessionUuid = $response->json('data.uuid');

    $this->withToken($token)
        ->patchJson("/api/v1/navigation/sessions/{$sessionUuid}", [
            'status' => 'completed',
        ])
        ->assertOk()
        ->assertJsonPath('data.status', 'completed');
});

it('returns the active navigation session', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    NavigationSession::query()->create([
        'user_id' => $user->id,
        'destination_name' => 'Lake Park',
        'destination_latitude' => 13.05,
        'destination_longitude' => 77.59,
        'route_id' => 'safer',
        'route_label' => 'Safer',
        'duration_minutes_estimate' => 18,
        'distance_km_estimate' => 7.5,
        'status' => 'active',
        'started_at' => now(),
    ]);

    $this->withToken($token)
        ->getJson('/api/v1/navigation/sessions/active')
        ->assertOk()
        ->assertJsonPath('data.destination_name', 'Lake Park');
});

it('cancels prior active session when starting a new one', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    NavigationSession::query()->create([
        'user_id' => $user->id,
        'destination_name' => 'Old destination',
        'destination_latitude' => 12.97,
        'destination_longitude' => 77.59,
        'route_id' => 'fastest',
        'route_label' => 'Fastest',
        'duration_minutes_estimate' => 10,
        'distance_km_estimate' => 4.0,
        'status' => 'active',
        'started_at' => now()->subMinutes(5),
    ]);

    $this->withToken($token)
        ->postJson('/api/v1/navigation/sessions', [
            'destination_name' => 'City Hospital',
            'destination_latitude' => 12.9750,
            'destination_longitude' => 77.6063,
            'route_id' => 'fastest',
            'route_label' => 'Fastest',
            'duration_minutes' => 20,
            'distance_km' => 8.4,
        ])
        ->assertCreated();

    expect(NavigationSession::query()->where('status', 'cancelled')->count())->toBe(1);
    expect(NavigationSession::query()->where('status', 'active')->count())->toBe(1);
});
