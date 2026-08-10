<?php

namespace App\Http\Resources;

use App\Models\ReportComment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin ReportComment */
class ReportCommentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $profile = $this->author?->profile;

        return [
            'uuid' => $this->uuid,
            'body' => $this->body,
            'is_official' => $this->is_official,
            'author' => [
                'uuid' => $this->author?->uuid,
                'display_name' => $profile?->display_name
                    ?? $this->author?->name
                    ?? 'Citizen',
            ],
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
