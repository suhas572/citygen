<?php

namespace App\Models;

use App\Enums\XpAction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class XpLedgerEntry extends Model
{
    public $timestamps = false;

    protected $table = 'xp_ledger';

    protected $guarded = ['id'];

    protected $casts = [
        'action' => XpAction::class,
        'amount' => 'integer',
        'created_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
