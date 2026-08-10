<?php

namespace App\Services\Navigation;

use App\Contracts\Navigation\RouteProvider;
use Illuminate\Support\Collection;

final class MockRouteProvider implements RouteProvider
{
    public function calculateRoutes(array $payload): Collection
    {
        $originLat = (float) $payload['origin_latitude'];
        $originLng = (float) $payload['origin_longitude'];
        $destinationLat = (float) $payload['destination_latitude'];
        $destinationLng = (float) $payload['destination_longitude'];

        $directDistanceKm = $this->distanceKm($originLat, $originLng, $destinationLat, $destinationLng);
        $baseDuration = max(5, (int) round($directDistanceKm * 3));

        $fastPolyline = $this->buildPolyline(
            $originLat,
            $originLng,
            $destinationLat,
            $destinationLng,
            offset: 0.0008,
        );

        $saferPolyline = $this->buildPolyline(
            $originLat,
            $originLng,
            $destinationLat,
            $destinationLng,
            offset: -0.0012,
        );

        return collect([
            [
                'id' => 'fastest',
                'label' => 'Fastest',
                'duration_minutes' => $baseDuration,
                'distance_km' => round($directDistanceKm, 1),
                'hazard_count' => 3,
                'is_safer' => false,
                'polyline' => $fastPolyline,
            ],
            [
                'id' => 'safer',
                'label' => 'Safer',
                'duration_minutes' => $baseDuration + 3,
                'distance_km' => round($directDistanceKm * 1.08, 1),
                'hazard_count' => 0,
                'is_safer' => false,
                'polyline' => $saferPolyline,
            ],
        ]);
    }

    /**
     * @return list<array{latitude: float, longitude: float}>
     */
    private function buildPolyline(
        float $originLat,
        float $originLng,
        float $destinationLat,
        float $destinationLng,
        float $offset,
    ): array {
        $midLat = ($originLat + $destinationLat) / 2 + $offset;
        $midLng = ($originLng + $destinationLng) / 2 - $offset;

        return [
            ['latitude' => $originLat, 'longitude' => $originLng],
            ['latitude' => $midLat, 'longitude' => $midLng],
            ['latitude' => $destinationLat, 'longitude' => $destinationLng],
        ];
    }

    private function distanceKm(
        float $lat1,
        float $lng1,
        float $lat2,
        float $lng2,
    ): float {
        $earthRadius = 6371000;
        $latFrom = deg2rad($lat1);
        $latTo = deg2rad($lat2);
        $latDelta = deg2rad($lat2 - $lat1);
        $lngDelta = deg2rad($lng2 - $lng1);

        $a = sin($latDelta / 2) ** 2
            + cos($latFrom) * cos($latTo) * sin($lngDelta / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return ($earthRadius * $c) / 1000;
    }
}
