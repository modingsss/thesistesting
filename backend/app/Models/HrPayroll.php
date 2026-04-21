<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HrPayroll extends Model
{
    use HasFactory;

    protected $table = 'hr_payroll';

    protected $fillable = [
        'training_center_id',
        'employee_id',
        'pay_period',
        'basic_salary',
        'gross_pay',
        'overtime_pay',
        'leave_conversion_pay',
        'late_undertime_deduction',
        'sss',
        'philhealth',
        'pagibig',
        'withholding_tax',
        'statutory_total',
        'bonus',
        'deductions',
        'net_pay',
        'status',
        'hr_approved_by',
        'hr_approved_at',
        'finance_approved_by',
        'finance_approved_at',
        'owner_approved_by',
        'owner_approved_at',
        'released_at',
    ];

    protected $casts = [
        'basic_salary' => 'decimal:2',
        'gross_pay' => 'decimal:2',
        'overtime_pay' => 'decimal:2',
        'leave_conversion_pay' => 'decimal:2',
        'late_undertime_deduction' => 'decimal:2',
        'sss' => 'decimal:2',
        'philhealth' => 'decimal:2',
        'pagibig' => 'decimal:2',
        'withholding_tax' => 'decimal:2',
        'statutory_total' => 'decimal:2',
        'bonus' => 'decimal:2',
        'deductions' => 'decimal:2',
        'net_pay' => 'decimal:2',
        'hr_approved_at' => 'datetime',
        'finance_approved_at' => 'datetime',
        'owner_approved_at' => 'datetime',
        'released_at' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(HrEmployee::class, 'employee_id');
    }

    public function trainingCenter()
    {
        return $this->belongsTo(TrainingCenter::class);
    }
}