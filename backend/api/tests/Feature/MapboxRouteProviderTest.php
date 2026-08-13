<?php

use App\Services\Navigation\Mapbox\MapboxClient;
use App\Services\Navigation\MapboxRouteProvider;
use Illuminate\Support\Facades\Http;

it('maps mapbox directions to route candidates with steps', function () {
    Http::fake([
        'api.mapbox.com/directions/v5/mapbox/driving/*' => Http::response([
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
                                    'distance' => 120,
                                    'maneuver' => [
                                        'instruction' => 'Head north on MG Road',
                                        'location' => [77.5946, 12.9716],
                                    ],
                                ],
                                [
                                    'distance' => 5080,
                                    'maneuver' => [
                                        'instruction' => 'Turn right onto Hospital Road',
                                        'location' => [77.6063, 12.9750],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
                [
                    'distance' => 5600,
                    'duration' => 1020,
                    'geometry' => [
                        'coordinates' => [
                            [77.5946, 12.9716],
                            [77.6000, 12.9730],
                            [77.6063, 12.9750],
                        ],
                    ],
                    'legs' => [
                        [
                            'steps' => [
                                [
                                    'distance' => 5600,
                                    'maneuver' => [
                                        'instruction' => 'Take the safer route',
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

    $provider = new MapboxRouteProvider(new MapboxClient('test-token'));
    $routes = $provider->calculateRoutes([
        'origin_latitude' => 12.9716,
        'origin_longitude' => 77.5946,
        'destination_latitude' => 12.9750,
        'destination_longitude' => 77.6063,
    ]);

    expect($routes)->toHaveCount(2)
        ->and($routes[0]['label'])->toBe('Fastest')
        ->and($routes[1]['label'])->toBe('Safer')
        ->and($routes[0]['hazard_count'])->toBe(0)
        ->and($routes[0]['polyline'])->toHaveCount(2)
        ->and($routes[0]['steps'])->toHaveCount(2)
        ->and($routes[0]['steps'][0]['instruction'])->toBe('Head north on MG Road')
        ->and($routes[0]['steps'][0]['distance_meters'])->toBe(120);
});

it('returns empty collection when mapbox directions fail', function () {
    Http::fake([
        'api.mapbox.com/directions/v5/mapbox/driving/*' => Http::response([], 500),
    ]);

    $provider = new MapboxRouteProvider(new MapboxClient('test-token'));
    $routes = $provider->calculateRoutes([
        'origin_latitude' => 12.9716,
        'origin_longitude' => 77.5946,
        'destination_latitude' => 12.9750,
        'destination_longitude' => 77.6063,
    ]);

    expect($routes)->toBeEmpty();
});
