<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalAnnouncement extends Model
{
    protected $fillable = [
        'title',
        'content',
        'type',
        'visibility',
        'is_active',
        'starts_at',
        'ends_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeActiveForMode($query, string $mode)
    {
        $now = now();

        return $query->where('is_active', true)
            ->whereIn('visibility', [$mode, 'both'])
            ->where(function ($q) use ($now) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
            })
            ->latest();
    }
}
