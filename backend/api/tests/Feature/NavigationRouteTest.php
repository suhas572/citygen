<?php

use App\Models\User;

it('requires authentication to calculate routes', function () {
    $this->postJson('/api/v1/navigation/routes', [
        'origin_latitude' => 12.9716,
        'origin_longitude' => 77.5946,
        'destination_latitude' => 12.9750,
        'destination_longitude' => 77.6063,
    ])->assertUnauthorized();
});

it('returns fastest and safer route candidates', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/v1/navigation/routes', [
            'origin_latitude' => 12.9716,
            'origin_longitude' => 77.5946,
            'destination_latitude' => 12.9750,
            'destination_longitude' => 77.6063,
            'destination_name' => 'City Hospital',
        ])
        ->assertOk()
        ->assertJsonCount(2, 'data.routes')
        ->assertJsonPath('data.routes.0.label', 'Fastest')
        ->assertJsonPath('data.routes.1.label', 'Safer')
        ->assertJsonPath('data.routes.1.is_safer', true)
        ->assertJsonStructure([
            'data' => [
                'routes' => [
                    [
                        'id',
                        'label',
                        'duration_minutes',
                        'distance_km',
                        'hazard_count',
                        'is_safer',
                        'polyline' => [
                            ['latitude', 'longitude'],
                        ],
                    ],
                ],
            ],
        ]);
});

it('validates route calculation coordinates', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/v1/navigation/routes', [
            'origin_latitude' => 120,
            'origin_longitude' => 77.5946,
            'destination_latitude' => 12.9750,
            'destination_longitude' => 77.6063,
        ])
        ->assertUnprocessable()
        ->assertJsonPath('code', 'validation_error');
});
