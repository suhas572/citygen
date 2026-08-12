<?php

namespace App\Models;

use App\Enums\GovOrganizationStatus;
use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Municipality extends BaseModel
{
    use HasPublicUuid;

    protected $casts = [
        'status' => GovOrganizationStatus::class,
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(GovOrganization::class, 'gov_organization_id');
    }

    public function isActive(): bool
    {
        return $this->status === GovOrganizationStatus::Active;
    }
}
