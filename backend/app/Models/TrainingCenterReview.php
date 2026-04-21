<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingCenterReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'training_center_id',
        'user_id',
        'membership_application_id',
        'rating',
        'review',
        'is_visible',
        'submitted_at',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_visible' => 'boolean',
        'submitted_at' => 'datetime',
    ];

    public function trainingCenter()
    {
        return $this->belongsTo(TrainingCenter::class);
    }

    public function member()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function membershipApplication()
    {
        return $this->belongsTo(MembershipApplication::class);
    }
}
