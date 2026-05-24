<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = [
        'task_id', 'offer_id', 'client_id', 'freelancer_id',
        'reviewer_role', 'rating', 'comment',
    ];

    protected $casts = [
        'rating' => 'integer',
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

    // ─── Scopes ───────────────────────────────────────────────────────────

    public function scopeByClient($query)
    {
        return $query->where('reviewer_role', 'client');
    }

    public function scopeByFreelancer($query)
    {
        return $query->where('reviewer_role', 'freelancer');
    }

    // ─── Accessors ─────────────────────────────────────────────────────────

    public function getStarsAttribute(): string
    {
        return str_repeat('★', $this->rating).str_repeat('☆', 5 - $this->rating);
    }
}
