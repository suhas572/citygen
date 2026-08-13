<?php

namespace App\Services\Navigation\Mapbox;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

final class MapboxClient
{
    private const GEOCODING_BASE = 'https://api.mapbox.com/geocoding/v5/mapbox.places';

    private const DIRECTIONS_BASE = 'https://api.mapbox.com/directions/v5/mapbox/driving';

    public function __construct(
        private readonly string $accessToken,
    ) {}

    /**
     * @return array<string, mixed>|null
     */
    public function searchPlaces(
        string $query,
        ?float $latitude = null,
        ?float $longitude = null,
        int $limit = 10,
    ): ?array {
        $encoded = rawurlencode($query);
        $url = self::GEOCODING_BASE.'/'.$encoded.'.json';

        $queryParams = [
            'access_token' => $this->accessToken,
            'limit' => $limit,
            'autocomplete' => 'true',
        ];

        if ($latitude !== null && $longitude !== null) {
            $queryParams['proximity'] = sprintf('%F,%F', $longitude, $latitude);
        }

        $response = $this->request()->get($url, $queryParams);

        if (! $response->successful()) {
            return null;
        }

        return $response->json();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function geocodeAddress(string $address): ?array
    {
        return $this->searchPlaces($address, limit: 1);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function reverseGeocode(float $latitude, float $longitude): ?array
    {
        $url = self::GEOCODING_BASE.'/'.sprintf('%F,%F', $longitude, $latitude).'.json';

        $response = $this->request()->get($url, [
            'access_token' => $this->accessToken,
            'limit' => 1,
        ]);

        if (! $response->successful()) {
            return null;
        }

        return $response->json();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function directions(
        float $originLatitude,
        float $originLongitude,
        float $destinationLatitude,
        float $destinationLongitude,
    ): ?array {
        $coordinates = sprintf(
            '%F,%F;%F,%F',
            $originLongitude,
            $originLatitude,
            $destinationLongitude,
            $destinationLatitude,
        );

        $response = $this->request()->get(
            self::DIRECTIONS_BASE.'/'.$coordinates,
            [
                'access_token' => $this->accessToken,
                'geometries' => 'geojson',
                'steps' => 'true',
                'alternatives' => 'true',
                'overview' => 'full',
            ],
        );

        if (! $response->successful()) {
            return null;
        }

        return $response->json();
    }

    private function request(): PendingRequest
    {
        return Http::acceptJson()->timeout(15);
    }
}
