<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainerSessionRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'training_center_id',
        'trainer_id',
        'request_type',
        'sparring_with',
        'sparring_partner_member_id',
        'preferred_date',
        'preferred_start_time',
        'preferred_end_time',
        'goals',
        'notes',
        'status',
        'decision_note',
        'decided_by',
        'decided_at',
    ];

    protected $casts = [
        'preferred_date' => 'date',
        'decided_at' => 'datetime',
    ];

    public function member()
    {
        return $this->belongsTo(User::class, 'member_id');
    }

    public function trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }

    public function trainingCenter()
    {
        return $this->belongsTo(TrainingCenter::class, 'training_center_id');
    }

    public function sparringPartnerMember()
    {
        return $this->belongsTo(User::class, 'sparring_partner_member_id');
    }

    public function decidedBy()
    {
        return $this->belongsTo(User::class, 'decided_by');
    }

    public function scheduledSession()
    {
        return $this->hasOne(TrainerSession::class, 'trainer_session_request_id');
    }
}
