<?php

namespace App\Http\Resources;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Report */
class MapReportResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'category' => [
                'id' => $this->category?->slug,
                'slug' => $this->category?->slug,
                'name' => $this->category?->name,
                'icon_key' => $this->category?->icon_key,
            ],
            'severity' => $this->severity?->value,
            'status' => $this->status?->value,
            'description' => $this->description,
            'location' => [
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,
                'accuracy' => $this->location_accuracy,
            ],
            'distance_meters' => $this->when(
                isset($this->distance_meters),
                (int) round((float) $this->distance_meters),
            ),
            'confirmations' => $this->when(
                isset($this->confirmations_count),
                (int) $this->confirmations_count,
            ),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
