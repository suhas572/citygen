<?php

namespace App\Http\Resources;

use App\Models\ReportComment;
use App\Models\ReportMedia;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin ReportMedia|ReportComment */
class ModerationQueueItemResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        if ($this->resource instanceof ReportMedia) {
            return [
                'type' => 'media',
                'uuid' => $this->uuid,
                'media_type' => $this->media_type?->value,
                'moderation_state' => $this->moderation_state?->value,
                'report_uuid' => $this->report?->uuid,
                'uploader_uuid' => $this->uploader?->uuid,
                'created_at' => $this->created_at?->toIso8601String(),
            ];
        }

        /** @var ReportComment $comment */
        $comment = $this->resource;

        return [
            'type' => 'comment',
            'uuid' => $comment->uuid,
            'body' => $comment->body,
            'moderation_state' => $comment->moderation_state?->value,
            'report_uuid' => $comment->report?->uuid,
            'author_uuid' => $comment->author?->uuid,
            'created_at' => $comment->created_at?->toIso8601String(),
        ];
    }
}
