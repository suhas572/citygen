<?php

namespace App\Models;

use App\Enums\ChallengeCriteriaType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Challenge extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'criteria_type' => ChallengeCriteriaType::class,
        'target' => 'integer',
        'coin_reward' => 'integer',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function progressRecords(): HasMany
    {
        return $this->hasMany(UserChallengeProgress::class);
    }
}
