<?php

namespace App\Http\Resources;

use App\Models\OfficialUpdate;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin OfficialUpdate */
class OfficialUpdateResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'body' => $this->body,
            'is_public' => $this->is_public,
            'author_name' => $this->author?->name ?? 'Official',
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
