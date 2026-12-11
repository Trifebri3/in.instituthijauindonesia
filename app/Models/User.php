<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'password',
    'google_id',
    'avatar_url',
    'domain',
    'is_internal',
    'is_provisioned',
    'is_blocked',
    'role',
    'managed_program_id',
    'managed_program_name',
    'preferred_mode',
    'last_login_at',
    'email_verified_at',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_internal' => 'boolean',
            'is_provisioned' => 'boolean',
            'is_blocked' => 'boolean',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isInternalAdmin(): bool
    {
        return in_array($this->role, ['super_admin', 'internal_admin'], true);
    }

    public function canAccessInternalMode(): bool
    {
        return !$this->is_blocked && $this->is_internal && $this->is_provisioned;
    }

    public function getPortalRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'super_admin' => 'Super Admin',
            'internal_admin' => 'Admin Internal',
            'internal_staff' => 'Civitas / Staf IHI',
            default => 'Pengguna Publik',
        };
    }

    public function launchLogs()
    {
        return $this->hasMany(AppLaunchLog::class);
    }
}
