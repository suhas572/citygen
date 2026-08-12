<?php

namespace App\Http\Resources;

use App\Models\ContentFlag;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin ContentFlag */
class ContentFlagResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'target_type' => $this->target_type?->value,
            'target_id' => $this->target_id,
            'reason' => $this->reason?->value,
            'details' => $this->details,
            'status' => $this->status?->value,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
