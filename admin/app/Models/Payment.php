<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'task_id', 'offer_id', 'client_id', 'freelancer_id',
        'amount', 'status', 'proof_image', 'payment_method',
        'notes', 'verified_at',
    ];

    protected $casts = [
        'amount'      => 'float',
        'verified_at' => 'datetime',
    ];

    // ─── Relations ────────────────────────────────────────────────────────

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    public function offer(): BelongsTo
    {
        return $this->belongsTo(Offer::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function freelancer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'freelancer_id');
    }

    // ─── Accessors ─────────────────────────────────────────────────────────

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'verified' => 'success',
            'pending'  => 'warning',
            'failed'   => 'danger',
            'refunded' => 'info',
            default    => 'gray',
        };
    }

    public function getAmountFormattedAttribute(): string
    {
        return 'Rp '.number_format($this->amount, 0, ',', '.');
    }
}
