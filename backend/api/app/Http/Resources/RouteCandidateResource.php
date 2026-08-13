<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin array{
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
 * }
 */
class RouteCandidateResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource['id'],
            'label' => $this->resource['label'],
            'duration_minutes' => $this->resource['duration_minutes'],
            'distance_km' => $this->resource['distance_km'],
            'hazard_count' => $this->resource['hazard_count'],
            'is_safer' => $this->resource['is_safer'],
            'polyline' => $this->resource['polyline'],
            'steps' => $this->resource['steps'] ?? [],
        ];
    }
}
