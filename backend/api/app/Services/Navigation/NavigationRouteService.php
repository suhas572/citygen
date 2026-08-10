<?php

namespace App\Services\Navigation;

use App\Contracts\Navigation\RouteProvider;
use Illuminate\Support\Collection;

final class NavigationRouteService
{
    public function __construct(
        private readonly RouteProvider $provider,
        private readonly RouteHazardEvaluator $evaluator,
    ) {}

    /**
     * @param  array{
     *     origin_latitude: float,
     *     origin_longitude: float,
     *     destination_latitude: float,
     *     destination_longitude: float,
     *     destination_id?: string|null,
     *     destination_name?: string|null
     * }  $payload
     * @return Collection<int, array{
     *     id: string,
     *     label: string,
     *     duration_minutes: int,
     *     distance_km: float,
     *     hazard_count: int,
     *     is_safer: bool,
     *     polyline: list<array{latitude: float, longitude: float}>
     * }>
     */
    public function calculate(array $payload): Collection
    {
        return $this->provider->calculateRoutes($payload)
            ->map(function (array $route): array {
                $evaluation = $this->evaluator->evaluate($route['polyline']);
                $route['hazard_count'] = $evaluation['hazard_count'];

                return $route;
            });
    }

    /**
     * @param  list<array{latitude: float, longitude: float}>  $polyline
     * @return array{
     *     hazard_count: int,
     *     hazards: list<array{
     *         report_uuid: string,
     *         severity: string,
     *         distance_meters: int,
     *         category_slug: string|null
     *     }>
     * }
     */
    public function evaluatePolyline(array $polyline): array
    {
        return $this->evaluator->evaluate($polyline);
    }
}
