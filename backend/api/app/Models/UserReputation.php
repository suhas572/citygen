<?php

namespace App\Models;

use App\Enums\ReputationTier;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserReputation extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'score' => 'integer',
        'tier' => ReputationTier::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
