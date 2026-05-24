<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Review model — mendukung mutual review:
 *   - client  → freelancer (reviewer_role = 'client')
 *   - freelancer → client  (reviewer_role = 'freelancer')
 */
class Review extends Model
{
    protected $fillable = [
        'task_id',
        'offer_id',
        'client_id',
        'freelancer_id',
        'reviewer_role',
        'rating',
        'comment',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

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

    /**
     * Review oleh client (tentang freelancer)
     */
    public function scopeByClient($query)
    {
        return $query->where('reviewer_role', 'client');
    }

    /**
     * Review oleh freelancer (tentang client)
     */
    public function scopeByFreelancer($query)
    {
        return $query->where('reviewer_role', 'freelancer');
    }
}
