<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSettings extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'profile_photo',
        'specialization',
        'phone',
        'address',
        'email_notifications',
        'push_notifications',
        'sms_notifications',
        'announcement_notifications',
        'leave_notifications',
        'payroll_notifications',
        'session_reminders',
        'reminder_hours_before',
        'booking_reminders',
        'booking_reminder_hours',
        'membership_expiry_reminders',
        'expiry_reminder_days',
        'newsletter_subscription',
        'preferred_contact_method',
        'show_profile_to_trainers',
        'preferred_training_center_id',
        'two_factor_enabled',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'timezone',
        'date_format',
        'time_format',
        'currency_format',
        'theme',
        'role_settings',
    ];

    protected $casts = [
        'email_notifications' => 'boolean',
        'push_notifications' => 'boolean',
        'sms_notifications' => 'boolean',
        'announcement_notifications' => 'boolean',
        'leave_notifications' => 'boolean',
        'payroll_notifications' => 'boolean',
        'session_reminders' => 'boolean',
        'booking_reminders' => 'boolean',
        'membership_expiry_reminders' => 'boolean',
        'newsletter_subscription' => 'boolean',
        'show_profile_to_trainers' => 'boolean',
        'two_factor_enabled' => 'boolean',
        'role_settings' => 'array',
        'reminder_hours_before' => 'integer',
        'booking_reminder_hours' => 'integer',
        'expiry_reminder_days' => 'integer',
    ];

    protected $hidden = [
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * Get the user that owns the settings.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the preferred training center.
     */
    public function preferredTrainingCenter(): BelongsTo
    {
        return $this->belongsTo(TrainingCenter::class, 'preferred_training_center_id');
    }

    /**
     * Get the profile photo URL.
     */
    public function getProfilePhotoUrlAttribute(): ?string
    {
        if ($this->profile_photo) {
            return asset('storage/' . $this->profile_photo);
        }
        return null;
    }
}
