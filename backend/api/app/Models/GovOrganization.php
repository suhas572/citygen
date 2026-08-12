<?php

namespace App\Models;

use App\Enums\GovOrganizationStatus;
use App\Enums\GovOrganizationType;
use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GovOrganization extends BaseModel
{
    use HasPublicUuid;

    protected $casts = [
        'org_type' => GovOrganizationType::class,
        'status' => GovOrganizationStatus::class,
    ];

    public function municipalities(): HasMany
    {
        return $this->hasMany(Municipality::class);
    }

    public function isActive(): bool
    {
        return $this->status === GovOrganizationStatus::Active;
    }
}
