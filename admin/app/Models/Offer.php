<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Offer extends Model
{
    protected $fillable = [
        'task_id', 'freelancer_id', 'cover_letter', 'price',
        'duration_days', 'status', 'work_result',
        'progress_percent', 'work_status', 'progress_notes', 'progress_updated_at',
    ];

    protected $casts = [
        'price'               => 'float',
        'progress_percent'    => 'integer',
        'progress_updated_at' => 'datetime',
    ];

    // ─── Relations ────────────────────────────────────────────────────────

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    public function freelancer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'freelancer_id');
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function reviews(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Review::class);
    }

    // ─── Accessors ─────────────────────────────────────────────────────────

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending'   => 'warning',
            'accepted'  => 'success',
            'rejected'  => 'danger',
            'withdrawn' => 'gray',
            default     => 'gray',
        };
    }

    public function getWorkStatusColorAttribute(): string
    {
        return match ($this->work_status) {
            'on_track'    => 'info',
            'in_progress' => 'warning',
            'revision'    => 'danger',
            'completed'   => 'success',
            default       => 'gray',
        };
    }
}
