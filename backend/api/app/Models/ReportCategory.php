<?php

namespace App\Models;

use App\Enums\NavigationImpact;
use App\Enums\ReportSeverity;
use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReportCategory extends BaseModel
{
    use HasPublicUuid;

    protected $casts = [
        'is_enabled' => 'boolean',
        'requires_media' => 'boolean',
        'default_severity' => ReportSeverity::class,
        'allowed_severities' => 'array',
        'navigation_impact' => NavigationImpact::class,
        'archived_at' => 'datetime',
        'sort_order' => 'integer',
        'lifetime_hours' => 'integer',
        'verification_interval_hours' => 'integer',
    ];

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeAvailableForClient(Builder $query): Builder
    {
        return $query
            ->where('is_enabled', true)
            ->whereNull('archived_at')
            ->orderBy('sort_order')
            ->orderBy('name');
    }

    public function isArchived(): bool
    {
        return $this->archived_at !== null;
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }
}
