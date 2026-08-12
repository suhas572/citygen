<?php

namespace App\Models;

use App\Enums\AdoptMembershipStatus;
use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdoptAreaMembership extends Model
{
    use HasPublicUuid;

    protected $guarded = ['id'];

    protected $casts = [
        'status' => AdoptMembershipStatus::class,
        'adopted_at' => 'datetime',
        'last_check_in_at' => 'datetime',
        'abandoned_at' => 'datetime',
    ];

    public function adoptArea(): BelongsTo
    {
        return $this->belongsTo(AdoptArea::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
