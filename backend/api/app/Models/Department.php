<?php

namespace App\Models;

use App\Enums\GovOrganizationStatus;
use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends BaseModel
{
    use HasPublicUuid;

    protected $casts = [
        'status' => GovOrganizationStatus::class,
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(GovOrganization::class, 'gov_organization_id');
    }

    public function municipality(): BelongsTo
    {
        return $this->belongsTo(Municipality::class);
    }

    public function officers(): HasMany
    {
        return $this->hasMany(GovOfficer::class);
    }

    public function jurisdictions(): BelongsToMany
    {
        return $this->belongsToMany(Jurisdiction::class, 'department_jurisdiction');
    }

    public function categoryMaps(): HasMany
    {
        return $this->hasMany(CategoryDepartmentMap::class);
    }

    public function isActive(): bool
    {
        return $this->status === GovOrganizationStatus::Active;
    }
}
