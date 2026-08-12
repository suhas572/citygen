<?php

namespace App\Models;

use App\Enums\NavigationImpact;
use App\Enums\ReportSeverity;
use App\Enums\ReportSource;
use App\Enums\ReportStatus;
use App\Enums\ReportVisibility;
use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Report extends BaseModel
{
    use HasPublicUuid;

    protected $casts = [
        'source' => ReportSource::class,
        'status' => ReportStatus::class,
        'visibility' => ReportVisibility::class,
        'severity' => ReportSeverity::class,
        'navigation_impact' => NavigationImpact::class,
        'latitude' => 'float',
        'longitude' => 'float',
        'location_accuracy' => 'float',
        'confidence' => 'integer',
        'verification_due_at' => 'datetime',
        'expires_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ReportCategory::class, 'report_category_id');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(ReportStatusHistory::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(ReportMedia::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ReportComment::class);
    }

    public function verifications(): HasMany
    {
        return $this->hasMany(ReportVerification::class);
    }

    public function duplicateOf(): HasOne
    {
        return $this->hasOne(ReportDuplicate::class, 'duplicate_report_id');
    }

    public function duplicates(): HasMany
    {
        return $this->hasMany(ReportDuplicate::class, 'primary_report_id');
    }

    public function assignment(): HasOne
    {
        return $this->hasOne(ReportAssignment::class);
    }

    public function officialUpdates(): HasMany
    {
        return $this->hasMany(OfficialUpdate::class);
    }
}
