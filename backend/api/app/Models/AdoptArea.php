<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AdoptArea extends Model
{
    use HasPublicUuid;

    protected $guarded = ['id'];

    protected $casts = [
        'center_latitude' => 'float',
        'center_longitude' => 'float',
        'radius_meters' => 'int',
        'max_adopters' => 'int',
        'is_active' => 'bool',
    ];

    public function municipality(): BelongsTo
    {
        return $this->belongsTo(Municipality::class);
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(AdoptAreaMembership::class);
    }
}
