<?php

namespace App\Http\Resources;

use App\Models\Poll;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Poll */
class PollResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status?->value,
            'opens_at' => $this->opens_at?->toIso8601String(),
            'closes_at' => $this->closes_at?->toIso8601String(),
            'is_open' => $this->isOpen(),
            'municipality_uuid' => $this->whenLoaded(
                'municipality',
                $this->municipality?->uuid,
            ),
            'options' => PollOptionResource::collection(
                $this->whenLoaded('options'),
            ),
            'user_vote_option_uuid' => $this->when(
                isset($this->user_vote_option_uuid),
                $this->user_vote_option_uuid,
            ),
            'total_votes' => $this->when(
                isset($this->total_votes),
                $this->total_votes,
            ),
        ];
    }
}
