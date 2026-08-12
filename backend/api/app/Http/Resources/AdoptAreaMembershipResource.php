<?php

namespace App\Http\Resources;

use App\Models\AdoptAreaMembership;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin AdoptAreaMembership */
class AdoptAreaMembershipResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'status' => $this->status?->value,
            'adopted_at' => $this->adopted_at?->toIso8601String(),
            'last_check_in_at' => $this->last_check_in_at?->toIso8601String(),
            'abandoned_at' => $this->abandoned_at?->toIso8601String(),
            'area' => $this->whenLoaded(
                'adoptArea',
                fn () => new AdoptAreaResource($this->adoptArea),
            ),
        ];
    }
}
