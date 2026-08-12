<?php

namespace App\Models;

use App\Enums\GovOfficerRole;
use App\Enums\GovOrganizationStatus;
use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GovOfficer extends BaseModel
{
    use HasPublicUuid;

    protected $casts = [
        'role' => GovOfficerRole::class,
        'status' => GovOrganizationStatus::class,
        'assigned_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function isActive(): bool
    {
        return $this->status === GovOrganizationStatus::Active;
    }
}
