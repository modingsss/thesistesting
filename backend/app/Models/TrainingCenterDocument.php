<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingCenterDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'training_center_id',
        'type',
        'file_path',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function trainingCenter()
    {
        return $this->belongsTo(TrainingCenter::class);
    }

    /**
     * Tier 1 document types
     */
    public static function tier1Types()
    {
        return ['DTI', 'BUSINESS_PERMIT', 'BARANGAY_PERMIT', 'SEC_REGISTRATION'];
    }

    /**
     * Tier 2 document types
     */
    public static function tier2Types()
    {
        return [
            'VIDEO_TOUR',
            'PHOTO_GALLERY',
            'OWNER_ID',
            'OWNER_SELFIE',
            'PROOF_OF_ADDRESS'
        ];
    }

    /**
     * Get human-readable label for document type
     */
    public function getTypeLabel()
    {
        $labels = [
            'DTI' => 'DTI Certificate',
            'BUSINESS_PERMIT' => 'Business Permit',
            'VIDEO_TOUR' => 'Video Tour',
            'PHOTO_GALLERY' => 'Photo Gallery (10 photos)',
            'OWNER_ID' => 'Owner Government ID',
            'OWNER_SELFIE' => 'Owner Selfie with Signage',
            'PROOF_OF_ADDRESS' => 'Proof of Address',
        ];

        return $labels[$this->type] ?? $this->type;
    }
}