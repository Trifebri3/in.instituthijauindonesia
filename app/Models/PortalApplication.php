<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalApplication extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'tagline',
        'description',
        'url',
        'sso_callback_url',
        'sso_enabled',
        'visibility',
        'icon',
        'badge',
        'color',
        'is_featured',
        'is_active',
        'sort_order',
        'open_in_new_tab',
        'allowed_roles',
    ];

    protected function casts(): array
    {
        return [
            'sso_enabled' => 'boolean',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'open_in_new_tab' => 'boolean',
            'sort_order' => 'integer',
            'allowed_roles' => 'array',
        ];
    }

    public function category()
    {
        return $this->belongsTo(PortalCategory::class, 'category_id');
    }

    public function launchLogs()
    {
        return $this->hasMany(AppLaunchLog::class, 'application_id');
    }

    public function scopeForMode($query, string $mode)
    {
        $allowedVisibility = $mode === 'internal'
            ? ['internal_only', 'both']
            : ['public_only', 'both'];

        return $query->where('is_active', true)
            ->whereIn('visibility', $allowedVisibility)
            ->orderBy('sort_order');
    }

    public function isAccessibleBy(?User $user, string $mode): bool
    {
        if (!$this->is_active) {
            return false;
        }

        // DTI Support Portal hanya muncul & dapat diakses oleh akun dti@instituthijauindonesia.or.id
        if ($this->slug === 'dti') {
            return $user !== null && strtolower($user->email) === 'dti@instituthijauindonesia.or.id';
        }

        if ($this->visibility === 'internal_only' && (!$user || !$user->canAccessInternalMode() || $mode !== 'internal')) {
            return false;
        }

        if ($this->visibility === 'public_only' && $mode === 'internal') {
            return false;
        }

        // Akun dti@instituthijauindonesia.or.id selalu memiliki akses penuh ke aplikasi internal (termasuk website-ihi & profil-ihi)
        if ($user && strtolower($user->email) === 'dti@instituthijauindonesia.or.id') {
            return true;
        }

        if (!empty($this->allowed_roles)) {
            if (!$user) {
                return false;
            }
            return in_array($user->role, $this->allowed_roles, true) || $user->isSuperAdmin();
        }

        return true;
    }
}
