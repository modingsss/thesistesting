<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use App\Models\TrainingCenterOffer;
use App\Models\TrainerSession;
use App\Models\TrainingCenterReview;

class TrainingCenter extends Model
{
    use HasFactory;

    protected $table = 'training_centers';

    protected $fillable = [
        'user_id',
        'center_name',
        'city',
        'barangay',
        'floor_no',
        'landmark',
        'zip_code',
        'lat',
        'lng',
        'contact_number',
        'email',
        'status',
        'rejection_reason',
        'verification_tier',
        'badge_type',
        'rbac_mode',
        'has_official_permit',
    ];

    protected $appends = ['full_address'];

    protected $casts = [
        'has_official_permit' => 'boolean',
    ];

    /**
     * Get full address attribute
     */
    public function getFullAddressAttribute()
    {
        $parts = array_filter([
            $this->floor_no,
            $this->barangay,
            $this->city,
            $this->landmark ? "({$this->landmark})" : null,
            $this->zip_code,
        ]);
        return implode(', ', $parts);
    }

    /**
     * Owner (user) of the training center
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Uploaded documents (all tiers)
     */
    public function documents()
    {
        return $this->hasMany(TrainingCenterDocument::class);
    }

    /**
     * Offers and pricing for the training center
     */
    public function offers()
    {
        return $this->hasMany(TrainingCenterOffer::class);
    }

    public function membershipFees()
    {
        return $this->hasMany(MembershipFee::class);
    }

    public function trainerSessions()
    {
        return $this->hasMany(TrainerSession::class);
    }

    public function trainingCenterUsers()
    {
        return $this->hasMany(User::class, 'training_center_id');
    }

    public function reviews()
    {
        return $this->hasMany(TrainingCenterReview::class);
    }

    /**
     * Location is considered configured only when coordinates are present
     * and not the placeholder pair (0,0).
     */
    public function hasValidMemberLocation(): bool
    {
        if ($this->lat === null || $this->lng === null) {
            return false;
        }

        return !((float) $this->lat === 0.0 && (float) $this->lng === 0.0);
    }

    /**
     * Services are considered configured when there is at least one active
     * offer with a non-empty title.
     */
    public function hasActiveMemberServices(): bool
    {
        return $this->offers()
            ->where('is_active', true)
            ->whereNotNull('title')
            ->whereRaw("TRIM(title) <> ''")
            ->exists();
    }

    /**
     * Membership pricing is considered configured when at least one active
     * fee exists with price > 0.
     */
    public function hasActiveMembershipPricing(): bool
    {
        return $this->membershipFees()
            ->where('is_active', true)
            ->whereNotNull('price')
            ->where('price', '>', 0)
            ->exists();
    }

    /**
     * Trainers are considered available when at least one trainer or staff
     * member can manage training sessions.
     */
    public function hasActiveTrainers(): bool
    {
        return $this->trainingCenterUsers()
            ->where(function (Builder $userQuery) {
                $userQuery->whereIn('role', ['trainer', 'coach'])
                    ->orWhereHas('roles', function (Builder $rolesQuery) {
                        $rolesQuery->where('name', 'like', '%trainer%')
                            ->orWhere('name', 'like', '%coach%');
                    })
                    ->orWhereHas('permissions', function (Builder $permissionsQuery) {
                        $permissionsQuery->where('name', 'like', 'training_sessions_%');
                    });
            })
            ->exists();
    }

    public function isVisibleToMembers(): bool
    {
        return $this->status === 'approved'
            && $this->hasValidMemberLocation()
            && $this->hasActiveMemberServices()
            && $this->hasActiveMembershipPricing()
            && $this->hasActiveTrainers();
    }

    /**
     * Scope for training centers that are ready to be shown to members.
     */
    public function scopeVisibleToMembers(Builder $query): Builder
    {
        return $query
            ->where('status', 'approved')
            ->whereNotNull('lat')
            ->whereNotNull('lng')
            ->where(function (Builder $coordQuery) {
                $coordQuery->where('lat', '!=', 0)
                    ->orWhere('lng', '!=', 0);
            })
            ->whereHas('offers', function (Builder $offerQuery) {
                $offerQuery->where('is_active', true)
                    ->whereNotNull('title')
                    ->whereRaw("TRIM(title) <> ''");
            })
            ->whereHas('membershipFees', function (Builder $feeQuery) {
                $feeQuery->where('is_active', true)
                    ->whereNotNull('price')
                    ->where('price', '>', 0);
            })
            ->whereHas('trainingCenterUsers', function (Builder $userQuery) {
                $userQuery->whereIn('role', ['trainer', 'coach'])
                    ->orWhereHas('roles', function (Builder $rolesQuery) {
                        $rolesQuery->where('name', 'like', '%trainer%')
                            ->orWhere('name', 'like', '%coach%');
                    })
                    ->orWhereHas('permissions', function (Builder $permissionsQuery) {
                        $permissionsQuery->where('name', 'like', 'training_sessions_%');
                    });
            });
    }

    /**
     * Check if training center has Tier 1 documents
     * NEW REQUIREMENTS: At least 3 out of 4 documents
     * - DTI (required)
     * - Business Permit (required)
     * - Barangay Permit (required)
     * - SEC Registration (optional - only for corporations)
     */
    public function hasTier1Documents()
    {
        $requiredDocs = ['DTI', 'BUSINESS_PERMIT', 'BARANGAY_PERMIT'];
        
        // Check if all 3 required documents exist
        foreach ($requiredDocs as $docType) {
            if (!$this->documents()->where('type', $docType)->exists()) {
                return false;
            }
        }
        
        // All 3 required documents are present
        return true;
    }

    /**
     * Check if training center has all Tier 2 documents (Physical Proof)
     */
    public function hasTier2Documents()
    {
        $required = ['VIDEO_TOUR', 'PHOTO_GALLERY', 'OWNER_ID', 'OWNER_SELFIE', 'PROOF_OF_ADDRESS'];
        
        foreach ($required as $type) {
            if (!$this->documents()->where('type', $type)->exists()) {
                return false;
            }
        }
        
        return true;
    }

    /**
     * Auto-determine tier based on uploaded documents
     */
    public function determineTier()
    {
        if ($this->hasTier1Documents()) {
            return 'TIER_1';
        }

        if ($this->hasTier2Documents()) {
            return 'TIER_2';
        }

        return null;
    }

    /**
     * Auto-assign badge based on tier
     */
    public function assignBadge()
    {
        $tier = $this->verification_tier;

        if ($tier === 'TIER_1') {
            return 'VERIFIED_BUSINESS';
        }

        if ($tier === 'TIER_2' && $this->status === 'approved') {
            return 'LEGIT_GYM';
        }

        if ($tier === 'TIER_2' && $this->status === 'pending') {
            return 'PENDING_REVIEW';
        }

        return null;
    }
}