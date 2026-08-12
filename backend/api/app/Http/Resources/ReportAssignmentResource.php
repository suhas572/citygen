<?php

namespace App\Http\Resources;

use App\Models\ReportAssignment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin ReportAssignment */
class ReportAssignmentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'status' => $this->status,
            'department_uuid' => $this->department?->uuid,
            'department_name' => $this->department?->name,
            'officer_uuid' => $this->officer?->uuid,
            'assigned_at' => $this->assigned_at?->toIso8601String(),
        ];
    }
}
