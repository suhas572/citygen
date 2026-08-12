<?php

namespace App\Http\Resources;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Department */
class DepartmentResource extends JsonResource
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
            'description' => $this->description,
            'contact_email' => $this->contact_email,
            'status' => $this->status?->value,
            'organization_uuid' => $this->organization?->uuid,
            'municipality_uuid' => $this->municipality?->uuid,
            'jurisdictions' => JurisdictionResource::collection($this->whenLoaded('jurisdictions')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
