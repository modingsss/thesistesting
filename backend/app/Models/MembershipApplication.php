<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MembershipApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'training_center_id',
        'offer_id',
        'membership_fee_id',
        'status',
        'rejection_reason',
        'submitted_at',
        'approved_at',
        'approved_by',
        'risk_score',
        'risk_level',
        'home_address',
        'weight_kg',
        'combat_sport',
        'weight_division_name',
        'weight_division_code',
        'emergency_contact_name',
        'emergency_contact_number',
        'emergency_contact_relationship',
        'training_program',
        'training_level',
        'has_experience',
        'years_experience',
        'preferred_schedule',
        'fitness_goals',
        'medical_clearance_path',
        'questionnaire',
        'waivers',
        'signature_name',
        'signed_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
        'has_experience' => 'boolean',
        'questionnaire' => 'array',
        'waivers' => 'array',
        'risk_score' => 'integer',
        'weight_kg' => 'float',
        'signed_at' => 'date',
    ];

    public function member()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function trainingCenter()
    {
        return $this->belongsTo(TrainingCenter::class);
    }

    public function offer()
    {
        return $this->belongsTo(TrainingCenterOffer::class, 'offer_id');
    }

    public function membershipFee()
    {
        return $this->belongsTo(MembershipFee::class, 'membership_fee_id');
    }

    public function payment()
    {
        return $this->hasOne(MembershipPayment::class);
    }

    public function membershipExpiresAt(): ?Carbon
    {
        if ($this->status !== 'approved' || !$this->approved_at) {
            return null;
        }

        $durationMonths = (int) ($this->membershipFee?->duration_months ?? 0);
        if ($durationMonths <= 0) {
            return null;
        }

        return $this->approved_at
            ->copy()
            ->addMonthsNoOverflow($durationMonths)
            ->endOfDay();
    }

    public function membershipDaysLeft(?Carbon $reference = null): ?int
    {
        $expiresAt = $this->membershipExpiresAt();
        if (!$expiresAt) {
            return null;
        }

        $today = ($reference ?: Carbon::now())->startOfDay();
        return $today->diffInDays($expiresAt->copy()->startOfDay(), false);
    }

    public function membershipIsExpired(?Carbon $reference = null): bool
    {
        $expiresAt = $this->membershipExpiresAt();
        if (!$expiresAt) {
            return false;
        }

        return ($reference ?: Carbon::now())->greaterThan($expiresAt);
    }

    public function membershipIsActive(?Carbon $reference = null): bool
    {
        if ($this->status !== 'approved') {
            return false;
        }

        return !$this->membershipIsExpired($reference);
    }
}
