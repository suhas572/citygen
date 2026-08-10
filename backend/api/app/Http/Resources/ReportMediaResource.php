<?php

namespace App\Http\Resources;

use App\Enums\MediaProcessingState;
use App\Models\ReportMedia;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin ReportMedia */
class ReportMediaResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'media_type' => $this->media_type?->value,
            'mime_type' => $this->mime_type,
            'size_bytes' => $this->size_bytes,
            'original_filename' => $this->original_filename,
            'width' => $this->width,
            'height' => $this->height,
            'duration_seconds' => $this->duration_seconds,
            'processing_state' => $this->processing_state?->value,
            'moderation_state' => $this->moderation_state?->value,
            'url' => $this->when(
                $this->processing_state === MediaProcessingState::Ready && $this->relationLoaded('report'),
                fn () => route('api.v1.reports.media.show', [
                    'report' => $this->report->uuid,
                    'media' => $this->uuid,
                ]),
            ),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
