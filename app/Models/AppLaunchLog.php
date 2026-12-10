<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppLaunchLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'application_id',
        'app_slug',
        'portal_mode',
        'via_sso',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'via_sso' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function application()
    {
        return $this->belongsTo(PortalApplication::class, 'application_id');
    }
}
