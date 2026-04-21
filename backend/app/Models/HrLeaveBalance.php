<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HrLeaveBalance extends Model
{
    use HasFactory;

    protected $table = 'hr_leave_balances';

    protected $fillable = [
        'training_center_id',
        'employee_id',
        'year',
        'leave_type',
        'entitled_days',
        'used_days',
    ];

    protected $casts = [
        'entitled_days' => 'float',
        'used_days'     => 'float',
        'year'          => 'integer',
    ];

    protected $appends = ['remaining_days'];

    public function getRemainingDaysAttribute(): float
    {
        return max(0.0, (float) $this->entitled_days - (float) $this->used_days);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(HrEmployee::class, 'employee_id');
    }

    // -------------------------------------------------------------------------
    // Philippine Leave Entitlements (Labor Code + special laws)
    // -------------------------------------------------------------------------

    /**
     * Annual entitled days per leave type under Philippine law / standard PH company practice.
     */
    public static function getEntitledDays(string $leaveType): float
    {
        return match (strtolower(trim($leaveType))) {
            'vacation_leave'          => 15.0,  // Standard company VL (not legally mandated but universal)
            'sick_leave'              => 15.0,  // Standard company SL
            'service_incentive_leave' => 5.0,   // Labor Code Art. 95 — mandatory after 1 yr service
            'maternity_leave'         => 105.0, // RA 11210 — Expanded Maternity Leave Law
            'paternity_leave'         => 7.0,   // RA 8187 — Paternity Leave Act
            'solo_parent_leave'       => 7.0,   // RA 8972 — Solo Parents' Welfare Act
            'special_leave_women'     => 60.0,  // RA 9710 — Magna Carta for Women (gynecological)
            'vawc_leave'              => 10.0,  // RA 9262 — VAWC Law
            'bereavement_leave'       => 3.0,   // Common company policy (not legally mandated)
            'emergency_leave'         => 3.0,   // Common company policy
            default                   => 0.0,
        };
    }

    /**
     * Human-readable label for each PH leave type.
     */
    public static function getLabel(string $leaveType): string
    {
        return match (strtolower(trim($leaveType))) {
            'vacation_leave'          => 'Vacation Leave (VL)',
            'sick_leave'              => 'Sick Leave (SL)',
            'service_incentive_leave' => 'Service Incentive Leave (SIL)',
            'maternity_leave'         => 'Maternity Leave',
            'paternity_leave'         => 'Paternity Leave',
            'solo_parent_leave'       => 'Solo Parent Leave',
            'special_leave_women'     => 'Special Leave for Women',
            'vawc_leave'              => 'VAWC Leave',
            'bereavement_leave'       => 'Bereavement Leave',
            'emergency_leave'         => 'Emergency Leave',
            default                   => ucwords(str_replace('_', ' ', $leaveType)),
        };
    }

    /**
     * Normalizes legacy free-text leave types to standardized keys.
     */
    public static function normalizeType(string $leaveType): string
    {
        $map = [
            'sick'                      => 'sick_leave',
            'sick leave'                => 'sick_leave',
            'vacation'                  => 'vacation_leave',
            'vacation leave'            => 'vacation_leave',
            'emergency'                 => 'emergency_leave',
            'emergency leave'           => 'emergency_leave',
            'personal'                  => 'vacation_leave',
            'personal leave'            => 'vacation_leave',
            'maternity'                 => 'maternity_leave',
            'paternity'                 => 'paternity_leave',
            'bereavement'               => 'bereavement_leave',
            'service incentive leave'   => 'service_incentive_leave',
            'solo parent'               => 'solo_parent_leave',
            'solo parent leave'         => 'solo_parent_leave',
            'vawc'                      => 'vawc_leave',
            'special leave'             => 'special_leave_women',
            'special leave for women'   => 'special_leave_women',
        ];

        $lower = strtolower(trim($leaveType));
        return $map[$lower] ?? $leaveType;
    }

    /**
     * All standardized PH leave type keys.
     */
    public static function allTypes(): array
    {
        return [
            'vacation_leave',
            'sick_leave',
            'service_incentive_leave',
            'maternity_leave',
            'paternity_leave',
            'solo_parent_leave',
            'special_leave_women',
            'vawc_leave',
            'bereavement_leave',
            'emergency_leave',
        ];
    }

    /**
     * Leave types available for an employee sex under Philippine standards.
     */
    public static function allTypesForSex(?string $sex): array
    {
        $common = [
            'vacation_leave',
            'sick_leave',
            'service_incentive_leave',
            'solo_parent_leave',
            'bereavement_leave',
            'emergency_leave',
        ];

        $normalizedSex = strtolower(trim((string) $sex));
        if ($normalizedSex === 'female') {
            return array_values(array_unique(array_merge($common, [
                'maternity_leave',
                'special_leave_women',
                'vawc_leave',
            ])));
        }

        if ($normalizedSex === 'male') {
            return array_values(array_unique(array_merge($common, [
                'paternity_leave',
            ])));
        }

        // Unknown sex: fall back to common leaves only.
        return $common;
    }

    public static function isLeaveTypeEligibleForSex(string $leaveType, ?string $sex): bool
    {
        $normalizedType = static::normalizeType($leaveType);
        return in_array($normalizedType, static::allTypesForSex($sex), true);
    }

    /**
     * Find or auto-create a balance record for the given employee/year/type.
     * Uses PH law defaults for entitled_days.
     */
    public static function findOrCreateForYear(
        int $employeeId,
        int $trainingCenterId,
        string $leaveType,
        int $year
    ): self {
        $normalized = static::normalizeType($leaveType);

        return static::firstOrCreate(
            ['employee_id' => $employeeId, 'year' => $year, 'leave_type' => $normalized],
            [
                'training_center_id' => $trainingCenterId,
                'entitled_days'      => static::getEntitledDays($normalized),
                'used_days'          => 0.0,
            ]
        );
    }
}
