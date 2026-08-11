<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NavigationSession extends Model
{
    use HasPublicUuid;

    protected $guarded = ['id'];

    protected $casts = [
        'destination_latitude' => 'float',
        'destination_longitude' => 'float',
        'distance_km_estimate' => 'float',
        'duration_minutes_estimate' => 'integer',
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
