<?php

namespace App\Contracts\Navigation;

use Illuminate\Support\Collection;

interface PlaceSearchProvider
{
    /**
     * @return Collection<int, array{
     *     id: string,
     *     name: string,
     *     subtitle: string,
     *     latitude: float,
     *     longitude: float
     * }>
     */
    public function search(
        string $query,
        ?float $latitude = null,
        ?float $longitude = null,
        int $limit = 10,
    ): Collection;

    /**
     * @return array{
     *     id: string,
     *     name: string,
     *     subtitle: string,
     *     latitude: float,
     *     longitude: float
     * }|null
     */
    public function geocode(string $address): ?array;

    /**
     * @return array{
     *     formatted_address: string,
     *     latitude: float,
     *     longitude: float
     * }|null
     */
    public function reverseGeocode(float $latitude, float $longitude): ?array;
}
