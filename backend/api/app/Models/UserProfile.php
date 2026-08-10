<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProfile extends Model
{
    protected $fillable = [
        'user_id',
        'display_name',
        'avatar_url',
        'bio',
        'home_city',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function resolvedDisplayName(): string
    {
        return $this->display_name
            ?? $this->user?->name
            ?? 'CityGen Citizen';
    }
}
