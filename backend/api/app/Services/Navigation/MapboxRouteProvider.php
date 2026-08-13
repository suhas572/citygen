<?php

namespace App\Services\Navigation;

use App\Contracts\Navigation\RouteProvider;
use App\Services\Navigation\Mapbox\MapboxClient;
use Illuminate\Support\Collection;

final class MapboxRouteProvider implements RouteProvider
{
    private const LABELS = ['Fastest', 'Safer'];

    public function __construct(
        private readonly MapboxClient $client,
    ) {}

    public function calculateRoutes(array $payload): Collection
    {
        $response = $this->client->directions(
            (float) $payload['origin_latitude'],
            (float) $payload['origin_longitude'],
            (float) $payload['destination_latitude'],
            (float) $payload['destination_longitude'],
        );

        $routes = $response['routes'] ?? [];

        if (! is_array($routes) || $routes === []) {
            return collect();
        }

        return collect($routes)
            ->values()
            ->take(2)
            ->map(function (array $route, int $index): array {
                $polyline = $this->decodePolyline($route);
                $steps = $this->decodeSteps($route);
                $distanceKm = round(((float) ($route['distance'] ?? 0)) / 1000, 1);
                $durationMinutes = max(1, (int) round(((float) ($route['duration'] ?? 0)) / 60));

                return [
                    'id' => $index === 0 ? 'fastest' : 'safer',
                    'label' => self::LABELS[$index] ?? 'Route '.($index + 1),
                    'duration_minutes' => $durationMinutes,
                    'distance_km' => $distanceKm,
                    'hazard_count' => 0,
                    'is_safer' => $index === 1,
                    'polyline' => $polyline,
                    'steps' => $steps,
                ];
            });
    }

    /**
     * @param  array<string, mixed>  $route
     * @return list<array{latitude: float, longitude: float}>
     */
    private function decodePolyline(array $route): array
    {
        $coordinates = $route['geometry']['coordinates'] ?? [];

        if (! is_array($coordinates)) {
            return [];
        }

        return collect($coordinates)
            ->filter(fn (mixed $coord): bool => is_array($coord) && count($coord) >= 2)
            ->map(fn (array $coord): array => [
                'latitude' => (float) $coord[1],
                'longitude' => (float) $coord[0],
            ])
            ->values()
            ->all();
    }

    /**
     * @param  array<string, mixed>  $route
     * @return list<array{
     *     instruction: string,
     *     distance_meters: int,
     *     latitude: float,
     *     longitude: float
     * }>
     */
    private function decodeSteps(array $route): array
    {
        $legs = $route['legs'] ?? [];
        $steps = [];

        foreach ($legs as $leg) {
            if (! is_array($leg)) {
                continue;
            }

            foreach ($leg['steps'] ?? [] as $step) {
                if (! is_array($step)) {
                    continue;
                }

                $maneuver = $step['maneuver'] ?? [];
                $location = $maneuver['location'] ?? null;
                $maneuverType = (string) ($maneuver['type'] ?? '');
                $instruction = (string) ($maneuver['instruction'] ?? $maneuver['type'] ?? 'Continue');

                if ($maneuverType === 'depart' && $instruction === 'depart') {
                    $instruction = 'Head toward your destination';
                }

                if (! is_array($location) || count($location) < 2) {
                    continue;
                }

                $steps[] = [
                    'instruction' => $instruction,
                    'distance_meters' => (int) round((float) ($step['distance'] ?? 0)),
                    'latitude' => (float) $location[1],
                    'longitude' => (float) $location[0],
                ];
            }
        }

        return $steps;
    }
}
