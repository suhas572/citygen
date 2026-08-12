<?php

namespace App\Http\Resources;

use App\Models\SosEvent;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin SosEvent */
class SosEventResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'sos_type' => $this->sos_type?->value,
            'status' => $this->status?->value,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'location_accuracy' => $this->location_accuracy,
            'description' => $this->description,
            'created_at' => $this->created_at?->toIso8601String(),
            'acknowledged_at' => $this->acknowledged_at?->toIso8601String(),
            'closed_at' => $this->closed_at?->toIso8601String(),
            'user_uuid' => $this->whenLoaded('user', $this->user?->uuid),
            'user_name' => $this->whenLoaded('user', $this->user?->name),
        ];
    }
}
