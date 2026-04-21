<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActiveSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'token_id',
        'device_name',
        'browser',
        'platform',
        'ip_address',
        'location',
        'last_activity_at',
        'is_current',
    ];

    protected $casts = [
        'last_activity_at' => 'datetime',
        'is_current' => 'boolean',
    ];

    /**
     * Get the user that owns the session.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope a query to only include active sessions.
     */
    public function scopeActive($query)
    {
        return $query->where('last_activity_at', '>=', now()->subDays(7));
    }

    /**
     * Check if the session is expired (no activity in 7 days).
     */
    public function isExpired(): bool
    {
        return $this->last_activity_at && $this->last_activity_at->lt(now()->subDays(7));
    }

    /**
     * Get formatted device info.
     */
    public function getDeviceInfoAttribute(): string
    {
        $parts = array_filter([$this->browser, $this->platform]);
        return implode(' on ', $parts) ?: 'Unknown Device';
    }
}
