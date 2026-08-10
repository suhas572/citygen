<?php

namespace App\Models;

use App\Enums\MediaModerationState;
use App\Enums\MediaProcessingState;
use App\Enums\ReportMediaType;
use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportMedia extends BaseModel
{
    use HasPublicUuid;

    protected $table = 'report_media';

    protected $casts = [
        'media_type' => ReportMediaType::class,
        'processing_state' => MediaProcessingState::class,
        'moderation_state' => MediaModerationState::class,
        'size_bytes' => 'integer',
        'duration_seconds' => 'integer',
        'width' => 'integer',
        'height' => 'integer',
    ];

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploader_id');
    }
}
