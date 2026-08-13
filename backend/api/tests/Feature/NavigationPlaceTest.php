<?php

use App\Models\User;

it('requires authentication to search places', function () {
    $this->postJson('/api/v1/navigation/places/search', [
        'query' => 'hospital',
    ])->assertUnauthorized();
});

it('searches places by query', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/v1/navigation/places/search', [
            'query' => 'hospital',
            'latitude' => 12.9716,
            'longitude' => 77.5946,
        ])
        ->assertOk()
        ->assertJsonPath('data.places.0.name', 'City Hospital')
        ->assertJsonStructure([
            'data' => [
                'places' => [
                    [
                        'id',
                        'name',
                        'subtitle',
                        'latitude',
                        'longitude',
                    ],
                ],
            ],
        ]);
});

it('returns suggested places', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->getJson('/api/v1/navigation/places/suggested')
        ->assertOk()
        ->assertJsonCount(9, 'data.places');
});

it('searches kengeri in mock place catalog', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/v1/navigation/places/search', [
            'query' => 'kengeri',
            'latitude' => 12.9716,
            'longitude' => 77.5946,
        ])
        ->assertOk()
        ->assertJsonFragment(['name' => 'Kengeri']);
});

it('geocodes an address to a place', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/v1/navigation/geocode', [
            'address' => 'Central Station',
        ])
        ->assertOk()
        ->assertJsonPath('data.place.name', 'Central Station');
});

it('reverse geocodes coordinates', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/v1/navigation/geocode', [
            'latitude' => 12.9767,
            'longitude' => 77.5713,
        ])
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                'formatted_address',
                'latitude',
                'longitude',
            ],
        ]);
});

it('returns not found when geocode has no match', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/v1/navigation/geocode', [
            'address' => 'nonexistent place xyz',
        ])
        ->assertNotFound()
        ->assertJsonPath('code', 'place_not_found');
});
