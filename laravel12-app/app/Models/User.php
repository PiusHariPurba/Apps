<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'phone_number',
        'avatar',
        'email',
        'password',
        'role',
        'provider',
        'status',
        'is_admin',
        'email_verified_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_admin'          => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    // ─── Relations ────────────────────────────────────────────────────────────

    public function freelancerProfile(): HasOne
    {
        return $this->hasOne(FreelancerProfile::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'client_id');
    }

    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class, 'freelancer_id');
    }

    // ─── API Response ─────────────────────────────────────────────────────────

    public function toApiResponse(): array
    {
        return [
            'id'           => $this->id,
            'name'         => $this->name,
            'username'     => $this->username,
            'phone_number' => $this->phone_number,
            'avatar'       => $this->avatar,
            'email'        => $this->email,
            'role'         => $this->role ?? 'client',
            'provider'     => $this->provider ?? 'email',
            'status'       => $this->status ?? 'active',
            'is_admin'     => $this->is_admin,
            'verified'     => !is_null($this->email_verified_at),
            'created_at'   => $this->created_at,
        ];
    }
}
