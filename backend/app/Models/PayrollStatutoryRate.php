<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayrollStatutoryRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'effective_from',
        'effective_to',
        'is_active',
        'sss_employee_rate',
        'sss_msc_step',
        'sss_msc_floor',
        'sss_msc_ceiling',
        'philhealth_total_rate',
        'philhealth_employee_share_rate',
        'philhealth_salary_floor',
        'philhealth_salary_ceiling',
        'pagibig_employee_rate_low',
        'pagibig_employee_rate_high',
        'pagibig_salary_threshold',
        'pagibig_salary_cap',
        'train_tax_brackets',
        'notes',
    ];

    protected $casts = [
        'effective_from' => 'date',
        'effective_to' => 'date',
        'is_active' => 'boolean',
        'sss_employee_rate' => 'decimal:4',
        'sss_msc_step' => 'decimal:2',
        'sss_msc_floor' => 'decimal:2',
        'sss_msc_ceiling' => 'decimal:2',
        'philhealth_total_rate' => 'decimal:4',
        'philhealth_employee_share_rate' => 'decimal:4',
        'philhealth_salary_floor' => 'decimal:2',
        'philhealth_salary_ceiling' => 'decimal:2',
        'pagibig_employee_rate_low' => 'decimal:4',
        'pagibig_employee_rate_high' => 'decimal:4',
        'pagibig_salary_threshold' => 'decimal:2',
        'pagibig_salary_cap' => 'decimal:2',
        'train_tax_brackets' => 'array',
    ];
}
