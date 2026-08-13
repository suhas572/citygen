<?php

namespace App\Services\Navigation;

use Illuminate\Support\Collection;

final class SaferRouteSelector
{
    /**
     * @param  Collection<int, array{
     *     id: string,
     *     label: string,
     *     duration_minutes: int,
     *     distance_km: float,
     *     hazard_count: int,
     *     is_safer: bool,
     *     polyline: list<array{latitude: float, longitude: float}>,
     *     steps?: list<array{
     *         instruction: string,
     *         distance_meters: int,
     *         latitude: float,
     *         longitude: float
     *     }>
     * }>  $routes
     * @return array{
     *     routes: Collection<int, array<string, mixed>>,
     *     recommended_route_id: string|null
     * }
     */
    public function apply(Collection $routes): array
    {
        if ($routes->isEmpty()) {
            return [
                'routes' => $routes,
                'recommended_route_id' => null,
            ];
        }

        $fastest = $routes
            ->sortBy(fn (array $route): array => [$route['duration_minutes'], $route['hazard_count']])
            ->first();

        $maxExtraMinutes = (int) config('citygen.navigation.max_safer_extra_minutes', 10);

        $recommended = $routes
            ->filter(function (array $route) use ($fastest, $maxExtraMinutes): bool {
                return $route['hazard_count'] < $fastest['hazard_count']
                    && $route['duration_minutes'] <= ($fastest['duration_minutes'] + $maxExtraMinutes);
            })
            ->sortBy(fn (array $route): array => [$route['hazard_count'], $route['duration_minutes']])
            ->first();

        $recommendedId = $recommended['id'] ?? null;

        $routes = $routes->map(function (array $route) use ($recommendedId): array {
            $route['is_safer'] = $recommendedId !== null && $route['id'] === $recommendedId;

            return $route;
        });

        return [
            'routes' => $routes,
            'recommended_route_id' => $recommendedId,
        ];
    }
}
