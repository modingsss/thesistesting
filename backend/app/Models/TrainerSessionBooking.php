<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainerSessionBooking extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'member_id',
        'training_center_id',
        'amount_paid',
        'payment_status',
        'status',
        'payment_reference',
        'booked_at',
        'check_in_at',
        'check_out_at',
        'attended_at',
    ];

    protected $casts = [
        'amount_paid' => 'decimal:2',
        'booked_at' => 'datetime',
        'check_in_at' => 'datetime',
        'check_out_at' => 'datetime',
        'attended_at' => 'datetime',
    ];

    public function session()
    {
        return $this->belongsTo(TrainerSession::class, 'session_id');
    }

    public function member()
    {
        return $this->belongsTo(User::class, 'member_id');
    }
}
