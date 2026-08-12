<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Model;

class SosConfig extends Model
{
    use HasPublicUuid;

    protected $guarded = ['id'];

    protected $casts = [
        'emergency_numbers' => 'array',
        'enabled_types' => 'array',
        'is_active' => 'boolean',
    ];
}
