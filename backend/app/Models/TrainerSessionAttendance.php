<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainerSessionAttendance extends Model
{
    use HasFactory;

    protected $table = 'trainer_session_attendance';

    protected $fillable = [
        'session_id',
        'trainer_id',
        'training_center_id',
        'trainer_name',
        'check_in',
        'check_out',
        'minutes_worked',
    ];

    protected $casts = [
        'check_in' => 'datetime',
        'check_out' => 'datetime',
        'minutes_worked' => 'decimal:2',
    ];

    public function session()
    {
        return $this->belongsTo(TrainerSession::class, 'session_id');
    }

    public function trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }
}
