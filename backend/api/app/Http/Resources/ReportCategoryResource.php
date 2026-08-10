<?php

namespace App\Http\Resources;

use App\Models\ReportCategory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin ReportCategory */
class ReportCategoryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->slug,
            'uuid' => $this->uuid,
            'slug' => $this->slug,
            'name' => $this->name,
            'icon_key' => $this->icon_key,
            'sort_order' => $this->sort_order,
            'requires_media' => $this->requires_media,
            'default_severity' => $this->default_severity?->value,
            'allowed_severities' => $this->allowed_severities,
            'description' => $this->description,
            'rules' => [
                'lifetime_hours' => $this->lifetime_hours,
                'verification_interval_hours' => $this->verification_interval_hours,
                'navigation_impact' => $this->navigation_impact?->value,
            ],
        ];
    }
}
