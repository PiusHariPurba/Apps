<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Task extends Model
{
    protected $fillable = [
        'client_id', 'title', 'description', 'category',
        'budget_min', 'budget_max', 'deadline', 'status',
        'required_skills', 'attachment',
    ];

    protected $casts = [
        'required_skills' => 'array',
        'deadline'        => 'date',
        'budget_min'      => 'float',
        'budget_max'      => 'float',
    ];

    // ─── Relations ────────────────────────────────────────────────────────

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class);
    }

    public function acceptedOffer(): HasOne
    {
        return $this->hasOne(Offer::class)->where('status', 'accepted');
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function chats(): HasMany
    {
        return $this->hasMany(Chat::class);
    }

    // ─── Accessors ─────────────────────────────────────────────────────────

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'open'        => 'success',
            'in_progress' => 'warning',
            'completed'   => 'primary',
            'cancelled'   => 'danger',
            default       => 'gray',
        };
    }

    public function getBudgetRangeAttribute(): string
    {
        if ($this->budget_min && $this->budget_max) {
            return 'Rp '.number_format($this->budget_min, 0, ',', '.').' – Rp '.number_format($this->budget_max, 0, ',', '.');
        }
        if ($this->budget_min) {
            return 'Rp '.number_format($this->budget_min, 0, ',', '.');
        }
        return 'Negosiasi';
    }
}
