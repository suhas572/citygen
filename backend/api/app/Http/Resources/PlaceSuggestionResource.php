<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin array{
 *     id: string,
 *     name: string,
 *     subtitle: string,
 *     latitude: float,
 *     longitude: float
 * }
 */
class PlaceSuggestionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource['id'],
            'name' => $this->resource['name'],
            'subtitle' => $this->resource['subtitle'],
            'latitude' => $this->resource['latitude'],
            'longitude' => $this->resource['longitude'],
        ];
    }
}
