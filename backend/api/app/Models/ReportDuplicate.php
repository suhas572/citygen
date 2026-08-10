<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportDuplicate extends Model
{
    protected $guarded = ['id'];

    public function primaryReport(): BelongsTo
    {
        return $this->belongsTo(Report::class, 'primary_report_id');
    }

    public function duplicateReport(): BelongsTo
    {
        return $this->belongsTo(Report::class, 'duplicate_report_id');
    }

    public function linkedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'linked_by_user_id');
    }
}
