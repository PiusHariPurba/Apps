<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FreelancerProfile extends Model
{
    protected $fillable = [
        'user_id', 'avatar', 'bio', 'skills', 'location',
        'hourly_rate', 'rating', 'total_reviews', 'completed_jobs', 'portfolio',
    ];

    protected $casts = [
        'skills'      => 'array',
        'portfolio'   => 'array',
        'rating'      => 'float',
        'hourly_rate' => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
