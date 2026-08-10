<?php

use App\Services\Navigation\SaferRouteSelector;
use Illuminate\Support\Collection;

it('recommends a safer route when hazards improve within time budget', function () {
    $selector = app(SaferRouteSelector::class);

    $result = $selector->apply(collect([
        [
            'id' => 'fastest',
            'label' => 'Fastest',
            'duration_minutes' => 20,
            'distance_km' => 8.0,
            'hazard_count' => 3,
            'is_safer' => false,
            'polyline' => [],
        ],
        [
            'id' => 'safer',
            'label' => 'Safer',
            'duration_minutes' => 23,
            'distance_km' => 8.8,
            'hazard_count' => 0,
            'is_safer' => false,
            'polyline' => [],
        ],
    ]));

    expect($result['recommended_route_id'])->toBe('safer');
    expect($result['routes']->firstWhere('id', 'safer')['is_safer'])->toBeTrue();
});

it('does not recommend safer route when extra time exceeds threshold', function () {
    $selector = app(SaferRouteSelector::class);

    $result = $selector->apply(collect([
        [
            'id' => 'fastest',
            'label' => 'Fastest',
            'duration_minutes' => 20,
            'distance_km' => 8.0,
            'hazard_count' => 3,
            'is_safer' => false,
            'polyline' => [],
        ],
        [
            'id' => 'safer',
            'label' => 'Safer',
            'duration_minutes' => 35,
            'distance_km' => 10.0,
            'hazard_count' => 0,
            'is_safer' => false,
            'polyline' => [],
        ],
    ]));

    expect($result['recommended_route_id'])->toBeNull();
});
