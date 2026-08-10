<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AppSetting extends BaseModel
{
    use HasFactory;
    use HasPublicUuid;

    protected $fillable = [
        'uuid',
        'key',
        'group',
        'value',
        'value_type',
        'is_public',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'array',
            'is_public' => 'boolean',
        ];
    }
}
