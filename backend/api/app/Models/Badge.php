<?php

namespace App\Models;

use App\Enums\BadgeCriteriaType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Badge extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'criteria_type' => BadgeCriteriaType::class,
        'criteria_value' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function awards(): HasMany
    {
        return $this->hasMany(UserBadge::class);
    }
}
