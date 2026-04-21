<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HrAttendance extends Model
{
    use HasFactory;

    protected $table = 'hr_attendance';

    protected $fillable = [
        'training_center_id',
        'employee_id',
        'date',
        'check_in',
        'check_out',
        'status',
    ];

    protected $casts = [
        'date' => 'date:Y-m-d',
    ];

    public function employee()
    {
        return $this->belongsTo(HrEmployee::class, 'employee_id');
    }

    public function trainingCenter()
    {
        return $this->belongsTo(TrainingCenter::class);
    }

    public function overtimeRequest()
    {
        return $this->hasOne(HrOvertimeRequest::class, 'attendance_id');
    }

    public function absenceExplanation()
    {
        return $this->hasOne(AbsenceExplanation::class, 'attendance_id');
    }
}