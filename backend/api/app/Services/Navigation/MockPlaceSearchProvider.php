<?php

namespace App\Services\Navigation;

use App\Contracts\Navigation\PlaceSearchProvider;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

final class MockPlaceSearchProvider implements PlaceSearchProvider
{
    /**
     * @var list<array{
     *     id: string,
     *     name: string,
     *     subtitle: string,
     *     latitude: float,
     *     longitude: float
     * }>
     */
    private const PLACES = [
        [
            'id' => 'city-hospital',
            'name' => 'City Hospital',
            'subtitle' => 'MG Road, Bengaluru',
            'latitude' => 12.9750,
            'longitude' => 77.6063,
        ],
        [
            'id' => 'central-station',
            'name' => 'Central Station',
            'subtitle' => 'Railway Area, Bengaluru',
            'latitude' => 12.9767,
            'longitude' => 77.5713,
        ],
        [
            'id' => 'lake-park',
            'name' => 'Lake Park',
            'subtitle' => 'North Lake, Bengaluru',
            'latitude' => 13.0500,
            'longitude' => 77.5900,
        ],
        [
            'id' => 'tech-hub',
            'name' => 'Tech Hub',
            'subtitle' => 'IT Corridor, Bengaluru',
            'latitude' => 12.9279,
            'longitude' => 77.6271,
        ],
        [
            'id' => 'cubbon-park',
            'name' => 'Cubbon Park',
            'subtitle' => 'Kasturba Road, Bengaluru',
            'latitude' => 12.9763,
            'longitude' => 77.5929,
        ],
        [
            'id' => 'majestic-bus-stand',
            'name' => 'Majestic Bus Stand',
            'subtitle' => 'Kempegowda, Bengaluru',
            'latitude' => 12.9770,
            'longitude' => 77.5713,
        ],
        [
            'id' => 'kengeri',
            'name' => 'Kengeri',
            'subtitle' => 'Kengeri, Bengaluru',
            'latitude' => 12.8996,
            'longitude' => 77.4820,
        ],
        [
            'id' => 'kengeri-railway-station',
            'name' => 'Kengeri Railway Station',
            'subtitle' => 'Kengeri, Bengaluru',
            'latitude' => 12.9170,
            'longitude' => 77.4870,
        ],
        [
            'id' => 'kengeri-bus-stand',
            'name' => 'Kengeri Bus Stand',
            'subtitle' => 'Mysore Road, Bengaluru',
            'latitude' => 12.9030,
            'longitude' => 77.4850,
        ],
    ];

    public function search(
        string $query,
        ?float $latitude = null,
        ?float $longitude = null,
        int $limit = 10,
    ): Collection {
        $needle = Str::lower(trim($query));

        $results = collect(self::PLACES)
            ->when($needle !== '', function (Collection $places) use ($needle): Collection {
                return $places->filter(function (array $place) use ($needle): bool {
                    $id = Str::replace('-', ' ', Str::lower($place['id']));

                    return Str::contains(Str::lower($place['name']), $needle)
                        || Str::contains(Str::lower($place['subtitle']), $needle)
                        || Str::contains($id, $needle);
                });
            })
            ->values();

        if ($latitude !== null && $longitude !== null) {
            $results = $results
                ->sortBy(fn (array $place): float => $this->distanceMeters(
                    $latitude,
                    $longitude,
                    $place['latitude'],
                    $place['longitude'],
                ))
                ->values();
        }

        return $results->take($limit);
    }

    public function geocode(string $address): ?array
    {
        $needle = Str::lower(trim($address));

        if ($needle === '') {
            return null;
        }

        return collect(self::PLACES)->first(function (array $place) use ($needle): bool {
            return Str::contains(Str::lower($place['name']), $needle)
                || Str::contains(Str::lower($place['subtitle']), $needle);
        });
    }

    public function reverseGeocode(float $latitude, float $longitude): ?array
    {
        $nearest = collect(self::PLACES)
            ->sortBy(fn (array $place): float => $this->distanceMeters(
                $latitude,
                $longitude,
                $place['latitude'],
                $place['longitude'],
            ))
            ->first();

        if ($nearest === null) {
            return null;
        }

        return [
            'formatted_address' => $nearest['name'].', '.$nearest['subtitle'],
            'latitude' => $latitude,
            'longitude' => $longitude,
        ];
    }

    /**
     * @return list<array{
     *     id: string,
     *     name: string,
     *     subtitle: string,
     *     latitude: float,
     *     longitude: float
     * }>
     */
    public function suggested(): array
    {
        return self::PLACES;
    }

    private function distanceMeters(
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

        return $earthRadius * $c;
    }
}
