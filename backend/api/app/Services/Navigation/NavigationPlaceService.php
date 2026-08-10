<?php

namespace App\Services\Navigation;

use App\Contracts\Navigation\PlaceSearchProvider;
use Illuminate\Support\Collection;

final class NavigationPlaceService
{
    public function __construct(
        private readonly PlaceSearchProvider $provider,
    ) {}

    /**
     * @param  array{
     *     query?: string|null,
     *     latitude?: float|null,
     *     longitude?: float|null,
     *     limit?: int|null
     * }  $payload
     * @return Collection<int, array{
     *     id: string,
     *     name: string,
     *     subtitle: string,
     *     latitude: float,
     *     longitude: float
     * }>
     */
    public function search(array $payload): Collection
    {
        $query = (string) ($payload['query'] ?? '');
        $limit = (int) ($payload['limit'] ?? config('citygen.navigation.places_limit', 10));

        return $this->provider->search(
            $query,
            isset($payload['latitude']) ? (float) $payload['latitude'] : null,
            isset($payload['longitude']) ? (float) $payload['longitude'] : null,
            $limit,
        );
    }

    /**
     * @param  array{
     *     address?: string|null,
     *     latitude?: float|null,
     *     longitude?: float|null
     * }  $payload
     * @return array<string, mixed>|null
     */
    public function geocode(array $payload): ?array
    {
        if (isset($payload['address'])) {
            $place = $this->provider->geocode((string) $payload['address']);

            return $place === null ? null : ['place' => $place];
        }

        if (isset($payload['latitude'], $payload['longitude'])) {
            return $this->provider->reverseGeocode(
                (float) $payload['latitude'],
                (float) $payload['longitude'],
            );
        }

        return null;
    }

    /**
     * @return Collection<int, array{
     *     id: string,
     *     name: string,
     *     subtitle: string,
     *     latitude: float,
     *     longitude: float
     * }>
     */
    public function suggested(): Collection
    {
        if ($this->provider instanceof MockPlaceSearchProvider) {
            return collect($this->provider->suggested());
        }

        return $this->provider->search('', limit: (int) config('citygen.navigation.places_limit', 10));
    }
}
