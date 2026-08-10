<?php

namespace App\Contracts\Navigation;

use Illuminate\Support\Collection;

interface RouteProvider
{
    /**
     * @param  array{
     *     origin_latitude: float,
     *     origin_longitude: float,
     *     destination_latitude: float,
     *     destination_longitude: float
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
    public function calculateRoutes(array $payload): Collection;
}
