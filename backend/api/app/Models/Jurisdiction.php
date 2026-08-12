<?php

namespace App\Models;

use App\Enums\GovOrganizationStatus;
use App\Enums\JurisdictionType;
use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Jurisdiction extends BaseModel
{
    use HasPublicUuid;

    protected $casts = [
        'jurisdiction_type' => JurisdictionType::class,
        'status' => GovOrganizationStatus::class,
        'center_latitude' => 'float',
        'center_longitude' => 'float',
        'radius_meters' => 'integer',
    ];

    public function municipality(): BelongsTo
    {
        return $this->belongsTo(Municipality::class);
    }

    public function departments(): BelongsToMany
    {
        return $this->belongsToMany(Department::class, 'department_jurisdiction');
    }

    public function isActive(): bool
    {
        return $this->status === GovOrganizationStatus::Active;
    }
}
