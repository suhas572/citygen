<?php

namespace App\Models;

use App\Enums\PollStatus;
use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Poll extends Model
{
    use HasPublicUuid;

    protected $guarded = ['id'];

    protected $casts = [
        'status' => PollStatus::class,
        'opens_at' => 'datetime',
        'closes_at' => 'datetime',
    ];

    public function municipality(): BelongsTo
    {
        return $this->belongsTo(Municipality::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(PollOption::class)->orderBy('sort_order');
    }

    public function votes(): HasMany
    {
        return $this->hasMany(PollVote::class);
    }

    public function isOpen(): bool
    {
        if ($this->status !== PollStatus::Active) {
            return false;
        }

        $now = now();

        if ($this->opens_at !== null && $this->opens_at->greaterThan($now)) {
            return false;
        }

        if ($this->closes_at !== null && $this->closes_at->lessThan($now)) {
            return false;
        }

        return true;
    }
}
