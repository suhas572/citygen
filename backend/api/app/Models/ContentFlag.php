<?php

namespace App\Models;

use App\Enums\ContentFlagReason;
use App\Enums\ContentFlagStatus;
use App\Enums\ContentFlagTargetType;
use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentFlag extends Model
{
    use HasPublicUuid;

    protected $guarded = ['id'];

    protected $casts = [
        'target_type' => ContentFlagTargetType::class,
        'reason' => ContentFlagReason::class,
        'status' => ContentFlagStatus::class,
        'resolved_at' => 'datetime',
    ];

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function resolvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by_id');
    }
}
