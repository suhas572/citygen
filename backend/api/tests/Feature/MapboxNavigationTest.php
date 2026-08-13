<?php

use App\Models\User;
use App\Services\Navigation\Mapbox\MapboxClient;
use App\Services\Navigation\MapboxPlaceSearchProvider;
use App\Services\Navigation\MapboxRouteProvider;
use Illuminate\Support\Facades\Http;

it('uses mapbox place search when configured', function () {
    config([
        'citygen.navigation.provider' => 'mapbox',
        'citygen.navigation.mapbox_access_token' => 'test-token',
    ]);

    Http::fake([
        'api.mapbox.com/geocoding/*' => Http::response([
            'features' => [
                [
                    'id' => 'place.123',
                    'text' => 'Kengeri',
                    'place_name' => 'Kengeri, Bengaluru, Karnataka, India',
                    'geometry' => ['coordinates' => [77.4820, 12.8996]],
                    'properties' => ['mapbox_id' => 'kengeri-id'],
                ],
            ],
        ]),
    ]);

    $provider = new MapboxPlaceSearchProvider(new MapboxClient('test-token'));
    $results = $provider->search('kengeri', 12.9716, 77.5946, 5);

    expect($results)->toHaveCount(1)
        ->and($results->first()['name'])->toBe('Kengeri');
});

it('uses mapbox directions for route calculation', function () {
    Http::fake([
        'api.mapbox.com/directions/*' => Http::response([
            'routes' => [
                [
                    'distance' => 5200,
                    'duration' => 900,
                    'geometry' => [
                        'coordinates' => [
                            [77.5946, 12.9716],
                            [77.6063, 12.9750],
                        ],
                    ],
                    'legs' => [
                        [
                            'steps' => [
                                [
                                    'distance' => 5200,
                                    'maneuver' => [
                                        'instruction' => 'Drive northeast on MG Road',
                                        'location' => [77.5946, 12.9716],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ]),
    ]);

    $provider = new MapboxRouteProvider(new MapboxClient('test-token'));
    $routes = $provider->calculateRoutes([
        'origin_latitude' => 12.9716,
        'origin_longitude' => 77.5946,
        'destination_latitude' => 12.9750,
        'destination_longitude' => 77.6063,
    ]);

    expect($routes)->toHaveCount(1)
        ->and($routes->first()['label'])->toBe('Fastest')
        ->and($routes->first()['steps'][0]['instruction'])->toContain('MG Road')
        ->and($routes->first()['polyline'])->toHaveCount(2);
});

it('returns route steps in navigation api when mapbox is configured', function () {
    config([
        'citygen.navigation.provider' => 'mapbox',
        'citygen.navigation.mapbox_access_token' => 'test-token',
    ]);

    Http::fake([
        'api.mapbox.com/directions/*' => Http::response([
            'routes' => [
                [
                    'distance' => 5200,
                    'duration' => 900,
                    'geometry' => [
                        'coordinates' => [
                            [77.5946, 12.9716],
                            [77.6063, 12.9750],
                        ],
                    ],
                    'legs' => [
                        [
                            'steps' => [
                                [
                                    'distance' => 5200,
                                    'maneuver' => [
                                        'instruction' => 'Turn right onto Hospital Road',
                                        'location' => [77.6000, 12.9730],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ]),
    ]);

    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/v1/navigation/routes', [
            'origin_latitude' => 12.9716,
            'origin_longitude' => 77.5946,
            'destination_latitude' => 12.9750,
            'destination_longitude' => 77.6063,
        ])
        ->assertOk()
        ->assertJsonPath('data.routes.0.steps.0.instruction', 'Turn right onto Hospital Road');
});
