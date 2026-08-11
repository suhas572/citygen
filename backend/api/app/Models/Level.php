<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'number' => 'integer',
        'min_xp' => 'integer',
        'sort_order' => 'integer',
    ];
}
