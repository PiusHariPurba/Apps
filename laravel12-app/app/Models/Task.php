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

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class);
    }

    public function chats(): HasMany
    {
        return $this->hasMany(Chat::class);
    }

    public function acceptedOffer(): HasOne
    {
        return $this->hasOne(Offer::class)->where('status', 'accepted');
    }
}
