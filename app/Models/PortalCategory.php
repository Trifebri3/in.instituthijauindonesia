<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'mode',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function applications()
    {
        return $this->hasMany(PortalApplication::class, 'category_id')->orderBy('sort_order');
    }

    public function scopeForMode($query, string $mode)
    {
        return $query->where('is_active', true)
            ->whereIn('mode', [$mode, 'both'])
            ->orderBy('sort_order');
    }
}
