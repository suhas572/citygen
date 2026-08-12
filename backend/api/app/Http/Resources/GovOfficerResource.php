<?php

namespace App\Http\Resources;

use App\Models\GovOfficer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin GovOfficer */
class GovOfficerResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'role' => $this->role?->value,
            'status' => $this->status?->value,
            'assigned_at' => $this->assigned_at?->toIso8601String(),
            'user_uuid' => $this->user?->uuid,
            'user_name' => $this->user?->name,
            'department_uuid' => $this->department?->uuid,
            'department_name' => $this->department?->name,
        ];
    }
}
