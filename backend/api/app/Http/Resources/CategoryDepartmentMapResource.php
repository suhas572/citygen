<?php

namespace App\Http\Resources;

use App\Models\CategoryDepartmentMap;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin CategoryDepartmentMap */
class CategoryDepartmentMapResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'category_uuid' => $this->category?->uuid,
            'category_slug' => $this->category?->slug,
            'department_uuid' => $this->department?->uuid,
            'department_slug' => $this->department?->slug,
            'municipality_uuid' => $this->municipality?->uuid,
            'is_primary' => $this->is_primary,
        ];
    }
}
