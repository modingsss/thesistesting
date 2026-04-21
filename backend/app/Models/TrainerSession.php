<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainerSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'training_center_id',
        'trainer_id',
        'type',
        'class_name',
        'class_level',
        'start_at',
        'end_at',
        'max_capacity',
        'session_fee',
        'status',
        'created_by',
        'trainer_session_request_id',
        'requested_member_id',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
    ];

    public function trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }

    public function attendance()
    {
        return $this->hasMany(TrainerSessionAttendance::class, 'session_id');
    }

    public function bookings()
    {
        return $this->hasMany(TrainerSessionBooking::class, 'session_id');
    }

    public function activePaidBookings()
    {
        return $this->hasMany(TrainerSessionBooking::class, 'session_id')
            ->where('payment_status', 'paid')
            ->whereIn('status', ['booked', 'attended']);
    }

    public function requestedMember()
    {
        return $this->belongsTo(User::class, 'requested_member_id');
    }

    public function trainerSessionRequest()
    {
        return $this->belongsTo(TrainerSessionRequest::class, 'trainer_session_request_id');
    }
}
