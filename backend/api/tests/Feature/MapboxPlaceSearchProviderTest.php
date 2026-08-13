<?php

use App\Services\Navigation\Mapbox\MapboxClient;
use App\Services\Navigation\MapboxPlaceSearchProvider;
use Illuminate\Support\Facades\Http;

it('maps mapbox geocoding features to place suggestions', function () {
    Http::fake([
        'api.mapbox.com/geocoding/v5/mapbox.places/*' => Http::response([
            'features' => [
                [
                    'id' => 'poi.123',
                    'text' => 'City Hospital',
                    'place_name' => 'City Hospital, MG Road, Bengaluru',
                    'geometry' => [
                        'coordinates' => [77.6063, 12.9750],
                    ],
                ],
            ],
        ]),
    ]);

    $provider = new MapboxPlaceSearchProvider(new MapboxClient('test-token'));
    $results = $provider->search('hospital', 12.9716, 77.5946, 5);

    expect($results)->toHaveCount(1)
        ->and($results->first()['name'])->toBe('City Hospital')
        ->and($results->first()['latitude'])->toBe(12.975)
        ->and($results->first()['longitude'])->toBe(77.6063);
});

it('geocodes an address via mapbox', function () {
    Http::fake([
        'api.mapbox.com/geocoding/v5/mapbox.places/*' => Http::response([
            'features' => [
                [
                    'id' => 'poi.456',
                    'text' => 'Central Station',
                    'place_name' => 'Central Station, Bengaluru',
                    'geometry' => [
                        'coordinates' => [77.5713, 12.9767],
                    ],
                ],
            ],
        ]),
    ]);

    $provider = new MapboxPlaceSearchProvider(new MapboxClient('test-token'));
    $place = $provider->geocode('Central Station');

    expect($place)->not->toBeNull()
        ->and($place['name'])->toBe('Central Station');
});

it('reverse geocodes coordinates via mapbox', function () {
    Http::fake([
        'api.mapbox.com/geocoding/v5/mapbox.places/*' => Http::response([
            'features' => [
                [
                    'text' => 'MG Road',
                    'place_name' => 'MG Road, Bengaluru',
                ],
            ],
        ]),
    ]);

    $provider = new MapboxPlaceSearchProvider(new MapboxClient('test-token'));
    $result = $provider->reverseGeocode(12.9750, 77.6063);

    expect($result)->not->toBeNull()
        ->and($result['formatted_address'])->toContain('MG Road')
        ->and($result['latitude'])->toBe(12.975)
        ->and($result['longitude'])->toBe(77.6063);
});
