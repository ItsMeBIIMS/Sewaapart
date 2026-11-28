<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'is_admin', 'role',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    public function isKepala(): bool
    {
        return $this->is_admin && $this->role === 'kepala';
    }

    public function isAdminBiasa(): bool
    {
        return $this->is_admin && $this->role === 'admin';
    }

    public function isStaff(): bool
    {
        return $this->is_admin && $this->role === 'staff';
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'kepala' => 'Kepala Admin',
            'admin' => 'Admin',
            'staff' => 'Staff',
            default => 'Admin',
        };
    }

    public function getDisplayNameAttribute(): string
    {
        return "{$this->name} ({$this->role_label})";
    }
}
