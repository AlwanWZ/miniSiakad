<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FcmToken extends Model
{
    protected $fillable = [
        'user_id',
        'token',
        'device_name',
        'browser_type',
        'device_type',
        'user_agent',
        'active',
        'last_used_at',
    ];

    protected $casts = [
        'active' => 'boolean',
        'last_used_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Scope for valid tokens
    public function scopeValid($query)
    {
        return $query->where('active', true);
    }
}
