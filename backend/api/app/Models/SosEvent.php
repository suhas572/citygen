<?php

namespace App\Models;

use App\Enums\SosEventStatus;
use App\Enums\SosEventType;
use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SosEvent extends Model
{
    use HasPublicUuid;

    protected $guarded = ['id'];

    protected $casts = [
        'sos_type' => SosEventType::class,
        'status' => SosEventStatus::class,
        'latitude' => 'float',
        'longitude' => 'float',
        'location_accuracy' => 'float',
        'acknowledged_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function acknowledgedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acknowledged_by_id');
    }
}
