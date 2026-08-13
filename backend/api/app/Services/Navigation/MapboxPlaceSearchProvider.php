<?php

namespace App\Services\Navigation;

use App\Contracts\Navigation\PlaceSearchProvider;
use App\Services\Navigation\Mapbox\MapboxClient;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

final class MapboxPlaceSearchProvider implements PlaceSearchProvider
{
    public function __construct(
        private readonly MapboxClient $client,
    ) {}

    public function search(
        string $query,
        ?float $latitude = null,
        ?float $longitude = null,
        int $limit = 10,
    ): Collection {
        $needle = trim($query);

        if ($needle === '') {
            return collect();
        }

        $payload = $this->client->searchPlaces($needle, $latitude, $longitude, $limit);

        return $this->mapFeatures($payload)->take($limit);
    }

    public function geocode(string $address): ?array
    {
        $needle = trim($address);

        if ($needle === '') {
            return null;
        }

        $payload = $this->client->geocodeAddress($needle);

        return $this->mapFeatures($payload)->first();
    }

    public function reverseGeocode(float $latitude, float $longitude): ?array
    {
        $payload = $this->client->reverseGeocode($latitude, $longitude);
        $feature = collect($payload['features'] ?? [])->first();

        if (! is_array($feature)) {
            return null;
        }

        return [
            'formatted_address' => (string) ($feature['place_name'] ?? $feature['text'] ?? 'Unknown location'),
            'latitude' => $latitude,
            'longitude' => $longitude,
        ];
    }

    /**
     * @param  array<string, mixed>|null  $payload
     * @return Collection<int, array{
     *     id: string,
     *     name: string,
     *     subtitle: string,
     *     latitude: float,
     *     longitude: float
     * }>
     */
    private function mapFeatures(?array $payload): Collection
    {
        $features = $payload['features'] ?? [];

        return collect($features)
            ->filter(fn (mixed $feature): bool => is_array($feature))
            ->map(function (array $feature): ?array {
                $coordinates = $feature['geometry']['coordinates'] ?? null;

                if (! is_array($coordinates) || count($coordinates) < 2) {
                    return null;
                }

                $name = (string) ($feature['text'] ?? $feature['place_name'] ?? 'Unknown');
                $subtitle = (string) ($feature['place_name'] ?? '');
                $mapboxId = (string) ($feature['properties']['mapbox_id'] ?? $feature['id'] ?? Str::uuid()->toString());

                return [
                    'id' => Str::slug($mapboxId),
                    'name' => $name,
                    'subtitle' => $subtitle !== $name ? $subtitle : '',
                    'latitude' => (float) $coordinates[1],
                    'longitude' => (float) $coordinates[0],
                ];
            })
            ->filter()
            ->values();
    }
}
