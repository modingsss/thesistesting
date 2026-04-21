<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HrLeaveConversion extends Model
{
    use HasFactory;

    protected $table = 'hr_leave_conversions';

    /**
     * Leave types that may be monetised under Philippine law / company policy.
     * Maternity, Paternity, VAWC and other statutory leaves are NOT convertible.
     */
    public const CONVERTIBLE_TYPES = [
        'vacation_leave',
        'sick_leave',
        'service_incentive_leave',
    ];

    protected $fillable = [
        'training_center_id',
        'employee_id',
        'leave_type',
        'days_requested',
        'daily_rate',
        'total_amount',
        'status',
        'reason',
        'decision_note',
        'approved_by',
        'approved_at',
        'paid_in_payroll_id',
    ];

    protected $casts = [
        'days_requested' => 'float',
        'daily_rate'     => 'float',
        'total_amount'   => 'float',
        'approved_at'    => 'datetime',
    ];

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function employee(): BelongsTo
    {
        return $this->belongsTo(HrEmployee::class, 'employee_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function trainingCenter(): BelongsTo
    {
        return $this->belongsTo(TrainingCenter::class);
    }
}
