<?php

namespace App\Services\Navigation;

use App\Contracts\Navigation\RouteProvider;
use Illuminate\Support\Collection;

final class MockRouteProvider implements RouteProvider
{
    private const BENGALURU_LAT = 12.9716;

    private const BENGALURU_LNG = 77.5946;

    /** Snap distant simulator GPS (e.g. US default) to Bengaluru for urban mock routing. */
    private const URBAN_SNAP_THRESHOLD_KM = 50;

    public function calculateRoutes(array $payload): Collection
    {
        $originLat = (float) $payload['origin_latitude'];
        $originLng = (float) $payload['origin_longitude'];
        $destinationLat = (float) $payload['destination_latitude'];
        $destinationLng = (float) $payload['destination_longitude'];

        $directDistanceKm = $this->distanceKm($originLat, $originLng, $destinationLat, $destinationLng);

        if ($directDistanceKm > self::URBAN_SNAP_THRESHOLD_KM) {
            $originLat = self::BENGALURU_LAT;
            $originLng = self::BENGALURU_LNG;
            $directDistanceKm = $this->distanceKm($originLat, $originLng, $destinationLat, $destinationLng);
        }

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
                'hazard_count' => min(3, (int) round($directDistanceKm / 2)),
                'is_safer' => false,
                'polyline' => $fastPolyline,
            ],
            [
                'id' => 'safer',
                'label' => 'Safer',
                'duration_minutes' => $baseDuration + 3,
                'distance_km' => round($directDistanceKm * 1.08, 1),
                'hazard_count' => 0,
                'is_safer' => true,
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
        $points = [];
        $segments = 8;

        for ($step = 0; $step <= $segments; $step++) {
            $t = $step / $segments;
            $lat = $originLat + ($destinationLat - $originLat) * $t;
            $lng = $originLng + ($destinationLng - $originLng) * $t;
            $wave = sin($t * M_PI) * $offset;

            $points[] = [
                'latitude' => $lat + $wave,
                'longitude' => $lng - ($wave * 0.6),
            ];
        }

        return $points;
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
