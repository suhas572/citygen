<?php

namespace App\Services\Navigation;

use App\Contracts\Navigation\RouteProvider;
use Illuminate\Support\Collection;

final class NavigationRouteService
{
    public function __construct(
        private readonly RouteProvider $provider,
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
        return $this->provider->calculateRoutes($payload);
    }
}
