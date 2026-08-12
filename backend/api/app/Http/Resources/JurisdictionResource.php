<?php

namespace App\Http\Resources;

use App\Models\Jurisdiction;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Jurisdiction */
class JurisdictionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'name' => $this->name,
            'slug' => $this->slug,
            'jurisdiction_type' => $this->jurisdiction_type?->value,
            'center_latitude' => $this->center_latitude,
            'center_longitude' => $this->center_longitude,
            'radius_meters' => $this->radius_meters,
            'status' => $this->status?->value,
            'municipality_uuid' => $this->municipality?->uuid,
        ];
    }
}
