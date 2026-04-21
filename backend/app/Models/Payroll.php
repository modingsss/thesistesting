<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'month',
        'year',
        'basic_salary',
        'allowances',
        'deductions',
        'bonus',
        'overtime_pay',
        'gross_salary',
        'net_salary',
        'working_days',
        'total_hours',
        'leave_days',
        'status',
        'notes',
        'processed_by',
        'paid_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'basic_salary' => 'decimal:2',
        'allowances' => 'decimal:2',
        'deductions' => 'decimal:2',
        'bonus' => 'decimal:2',
        'overtime_pay' => 'decimal:2',
        'gross_salary' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'total_hours' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    /**
     * Get the user (employee) for this payroll record
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the user who processed this payroll
     */
    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}