<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationPreference extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'nearby_hazards' => 'boolean',
        'report_updates' => 'boolean',
        'verification_requests' => 'boolean',
        'comments' => 'boolean',
        'resolution' => 'boolean',
        'navigation_hazards' => 'boolean',
        'badges' => 'boolean',
        'challenges' => 'boolean',
        'government_updates' => 'boolean',
        'system_announcements' => 'boolean',
        'push_enabled' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
