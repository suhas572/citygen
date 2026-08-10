<?php

namespace App\Models;

use App\Enums\VerificationResponse;
use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportVerification extends Model
{
    use HasPublicUuid;

    protected $guarded = ['id'];

    public $timestamps = true;

    protected $casts = [
        'response' => VerificationResponse::class,
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verifier_id');
    }
}
