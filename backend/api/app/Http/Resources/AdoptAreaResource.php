<?php

namespace App\Http\Resources;

use App\Models\AdoptArea;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin AdoptArea */
class AdoptAreaResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'name' => $this->name,
            'description' => $this->description,
            'center_latitude' => $this->center_latitude,
            'center_longitude' => $this->center_longitude,
            'radius_meters' => $this->radius_meters,
            'max_adopters' => $this->max_adopters,
            'active_adopters' => $this->active_memberships_count ?? null,
            'is_active' => $this->is_active,
            'municipality_uuid' => $this->whenLoaded(
                'municipality',
                $this->municipality?->uuid,
            ),
        ];
    }
}
