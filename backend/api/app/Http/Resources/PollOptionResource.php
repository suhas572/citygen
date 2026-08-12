<?php

namespace App\Http\Resources;

use App\Models\PollOption;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin PollOption */
class PollOptionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'label' => $this->label,
            'sort_order' => $this->sort_order,
            'vote_count' => $this->when(
                isset($this->votes_count),
                $this->votes_count,
            ),
        ];
    }
}
