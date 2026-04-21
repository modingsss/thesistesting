<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HrEmployee extends Model
{
    use HasFactory;

    protected $table = 'hr_employees';

    protected $fillable = [
        'training_center_id',
        'name',
        'email',
        'phone',
        'department',
        'position',
        'salary',
        'hire_date',
        'sex',
        'status',
    ];

    protected $casts = [
        'salary' => 'decimal:2',
        'hire_date' => 'date',
    ];

    public function trainingCenter()
    {
        return $this->belongsTo(TrainingCenter::class);
    }

    public function attendance()
    {
        return $this->hasMany(HrAttendance::class, 'employee_id');
    }

    public function leaveRequests()
    {
        return $this->hasMany(HrLeaveRequest::class, 'employee_id');
    }

    public function payroll()
    {
        return $this->hasMany(HrPayroll::class, 'employee_id');
    }
}