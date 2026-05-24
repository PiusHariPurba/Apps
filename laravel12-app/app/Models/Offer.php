<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Offer extends Model
{
    protected $fillable = [
        'task_id',
        'freelancer_id',
        'cover_letter',
        'price',
        'duration_days',
        'status',
        'work_result',
        // ── Kolom baru untuk fitur progres ──
        'progress_percent',
        'work_status',
        'progress_notes',
        'progress_updated_at',
    ];

    protected $casts = [
        'price'               => 'float',
        'progress_percent'    => 'integer',
        'progress_updated_at' => 'datetime',
    ];

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    public function freelancer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'freelancer_id');
    }
}
