<?php

namespace App\Http\Resources;

use App\Models\NavigationSession;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin NavigationSession */
class NavigationSessionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'destination_name' => $this->destination_name,
            'destination' => [
                'latitude' => $this->destination_latitude,
                'longitude' => $this->destination_longitude,
            ],
            'route' => [
                'id' => $this->route_id,
                'label' => $this->route_label,
                'duration_minutes' => $this->duration_minutes_estimate,
                'distance_km' => $this->distance_km_estimate,
            ],
            'status' => $this->status,
            'started_at' => $this->started_at?->toIso8601String(),
            'ended_at' => $this->ended_at?->toIso8601String(),
        ];
    }
}
