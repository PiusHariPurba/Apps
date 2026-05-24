<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements FilamentUser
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

    // ─── Filament Access Control ───────────────────────────────────────────
    // Hanya user dengan is_admin = true yang bisa masuk panel Filament

    public function canAccessPanel(Panel $panel): bool
    {
        return (bool) $this->is_admin;
    }

    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    // ─── Filament Avatar ───────────────────────────────────────────────────

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->avatar
            ? asset('storage/'.$this->avatar)
            : null;
    }

    // ─── Relations ────────────────────────────────────────────────────────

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

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    // ─── Helper untuk label ────────────────────────────────────────────────

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'freelancer' => 'Freelancer',
            'client'     => 'Client',
            default      => ucfirst($this->role ?? 'client'),
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'suspended' => 'Suspended',
            default     => 'Active',
        };
    }
}
// Note: toApiResponse() already included above — no changes needed
