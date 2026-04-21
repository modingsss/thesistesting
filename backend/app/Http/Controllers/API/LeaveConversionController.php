<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HrEmployee;
use App\Models\HrLeaveBalance;
use App\Models\HrLeaveConversion;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeaveConversionController extends Controller
{
    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    private function getTrainingCenterId(Request $request): ?int
    {
        $user = $request->user();

        if ($user->isOwner()) {
            return $user->trainingCenter?->id;
        }

        return $user->training_center_id;
    }

    private function resolveHrEmployee(Request $request, int $trainingCenterId): ?HrEmployee
    {
        $user       = $request->user();
        $hrEmployee = HrEmployee::where('email', $user->email)
            ->where('training_center_id', $trainingCenterId)
            ->first();

        if (!$hrEmployee) {
            // Auto-create so new staff can immediately use self-service leave features
            try {
                $name       = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) ?: ($user->name ?? 'Staff');
                $hrEmployee = HrEmployee::create([
                    'training_center_id' => $trainingCenterId,
                    'email'              => $user->email,
                    'name'               => $name,
                    'salary'             => $user->salary ?? 0,
                    'status'             => 'active',
                ]);
            } catch (\Exception $e) {
                return null;
            }
        }

        return $hrEmployee;
    }

    private function formatConversion(HrLeaveConversion $c): array
    {
        return [
            'id'              => $c->id,
            'employee_id'     => $c->employee_id,
            'leave_type'      => $c->leave_type,
            'leave_type_label'=> HrLeaveBalance::getLabel($c->leave_type),
            'days_requested'  => (float) $c->days_requested,
            'daily_rate'      => (float) $c->daily_rate,
            'total_amount'    => (float) $c->total_amount,
            'status'          => $c->status,
            'reason'          => $c->reason,
            'decision_note'   => $c->decision_note,
            'approved_by_name'=> $c->approvedBy
                ? trim(($c->approvedBy->first_name ?? '') . ' ' . ($c->approvedBy->last_name ?? ''))
                : null,
            'approved_at'     => $c->approved_at,
            'employee'        => $c->employee ? [
                'id'         => $c->employee->id,
                'name'       => $c->employee->name,
                'department' => $c->employee->department,
                'position'   => $c->employee->position,
                'salary'     => (float) ($c->employee->salary ?? 0),
            ] : null,
            'created_at'      => $c->created_at,
        ];
    }

    // -------------------------------------------------------------------------
    // Self-service endpoints (accessible by all authenticated staff)
    // -------------------------------------------------------------------------

    /**
     * GET /hr/leave-conversions/my
     * Return the authenticated employee's own conversion requests.
     */
    public function myRequests(Request $request): JsonResponse
    {
        try {
            $trainingCenterId = $this->getTrainingCenterId($request);
            if (!$trainingCenterId) {
                return response()->json([], 200);
            }

            $hrEmployee = $this->resolveHrEmployee($request, $trainingCenterId);
            if (!$hrEmployee) {
                return response()->json([], 200);
            }

            $conversions = HrLeaveConversion::with(['employee', 'approvedBy'])
                ->where('training_center_id', $trainingCenterId)
                ->where('employee_id', $hrEmployee->id)
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function (HrLeaveConversion $c): array { return $this->formatConversion($c); })
                ->values();

            return response()->json($conversions);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * POST /hr/leave-conversions
     * Submit a new leave conversion / monetisation request.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'leave_type'     => 'required|string|in:' . implode(',', HrLeaveConversion::CONVERTIBLE_TYPES),
            'days_requested' => 'required|numeric|min:0.5',
            'reason'         => 'nullable|string|max:1000',
        ]);

        try {
            $trainingCenterId = $this->getTrainingCenterId($request);
            if (!$trainingCenterId) {
                return response()->json(['message' => 'No training center found.'], 400);
            }

            $hrEmployee = $this->resolveHrEmployee($request, $trainingCenterId);
            if (!$hrEmployee) {
                return response()->json(['message' => 'Employee record not found.'], 404);
            }

            $year        = now()->year;
            $leaveType   = HrLeaveBalance::normalizeType($validated['leave_type']);
            $daysRequest = (float) $validated['days_requested'];

            // Check there is enough remaining balance
            $balance = HrLeaveBalance::where('employee_id', $hrEmployee->id)
                ->where('year', $year)
                ->where('leave_type', $leaveType)
                ->first();

            $remaining = $balance ? (float) $balance->remaining_days : 0.0;

            if ($daysRequest > $remaining) {
                return response()->json([
                    'message' => "Insufficient leave balance. You only have {$remaining} day(s) remaining for this leave type.",
                ], 422);
            }

            // Check for existing pending request for the same leave type
            $pendingExists = HrLeaveConversion::where('employee_id', $hrEmployee->id)
                ->where('leave_type', $leaveType)
                ->where('status', 'pending')
                ->exists();

            if ($pendingExists) {
                return response()->json([
                    'message' => 'You already have a pending conversion request for this leave type.',
                ], 422);
            }

            // Calculate cash value: (monthly_salary / 26) × days
            $monthlySalary = (float) ($hrEmployee->salary ?? 0);
            $dailyRate     = $monthlySalary > 0 ? round($monthlySalary / 26, 4) : 0;
            $totalAmount   = round($dailyRate * $daysRequest, 2);

            $conversion = HrLeaveConversion::create([
                'training_center_id' => $trainingCenterId,
                'employee_id'        => $hrEmployee->id,
                'leave_type'         => $leaveType,
                'days_requested'     => $daysRequest,
                'daily_rate'         => $dailyRate,
                'total_amount'       => $totalAmount,
                'reason'             => $validated['reason'] ?? null,
                'status'             => 'pending',
            ]);

            $conversion->load(['employee', 'approvedBy']);

            return response()->json([
                'message'    => 'Conversion request submitted successfully.',
                'conversion' => $this->formatConversion($conversion),
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * POST /hr/leave-conversions/{id}/cancel
     * Cancel own pending conversion request.
     */
    public function cancel(Request $request, int $id): JsonResponse
    {
        try {
            $trainingCenterId = $this->getTrainingCenterId($request);
            if (!$trainingCenterId) {
                return response()->json(['message' => 'No training center found.'], 400);
            }

            $hrEmployee = $this->resolveHrEmployee($request, $trainingCenterId);
            if (!$hrEmployee) {
                return response()->json(['message' => 'Employee record not found.'], 404);
            }

            $conversion = HrLeaveConversion::where('id', $id)
                ->where('employee_id', $hrEmployee->id)
                ->where('training_center_id', $trainingCenterId)
                ->first();

            if (!$conversion) {
                return response()->json(['message' => 'Conversion request not found.'], 404);
            }

            if ($conversion->status !== 'pending') {
                return response()->json([
                    'message' => 'Only pending requests can be cancelled.',
                ], 422);
            }

            $conversion->update(['status' => 'cancelled']);

            return response()->json(['message' => 'Conversion request cancelled.']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // -------------------------------------------------------------------------
    // HR management endpoints (requires leave_management permission)
    // -------------------------------------------------------------------------

    /**
     * GET /hr/leave-conversions
     * Return all conversion requests for the training center.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $trainingCenterId = $this->getTrainingCenterId($request);
            if (!$trainingCenterId) {
                return response()->json([], 200);
            }

            $query = HrLeaveConversion::with(['employee', 'approvedBy'])
                ->where('training_center_id', $trainingCenterId)
                ->orderBy('created_at', 'desc');

            if ($request->has('status') && in_array($request->status, ['pending', 'approved', 'rejected', 'cancelled'])) {
                $query->where('status', $request->status);
            }

            $conversions = $query->get()
                ->map(function (HrLeaveConversion $c): array { return $this->formatConversion($c); })
                ->values();

            return response()->json($conversions);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * POST /hr/leave-conversions/{id}/approve
     * Approve a conversion and deduct days from the employee's leave balance.
     */
    public function approve(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'decision_note' => 'nullable|string|max:1000',
        ]);

        try {
            $trainingCenterId = $this->getTrainingCenterId($request);
            if (!$trainingCenterId) {
                return response()->json(['message' => 'No training center found.'], 400);
            }

            $conversion = HrLeaveConversion::where('id', $id)
                ->where('training_center_id', $trainingCenterId)
                ->first();

            if (!$conversion) {
                return response()->json(['message' => 'Conversion request not found.'], 404);
            }

            if ($conversion->status !== 'pending') {
                return response()->json([
                    'message' => 'Only pending requests can be approved.',
                ], 422);
            }

            DB::transaction(function () use ($conversion, $request, $validated) {
                $year      = now()->year;
                $leaveType = $conversion->leave_type;

                // Deduct days from leave balance
                $balance = HrLeaveBalance::where('employee_id', $conversion->employee_id)
                    ->where('year', $year)
                    ->where('leave_type', $leaveType)
                    ->first();

                if ($balance) {
                    $newUsed = min(
                        (float) $balance->entitled_days,
                        (float) $balance->used_days + (float) $conversion->days_requested
                    );
                    $balance->update(['used_days' => $newUsed]);
                }

                // Recalculate total_amount at approval time using latest salary
                $employee      = $conversion->employee;
                $monthlySalary = (float) ($employee->salary ?? 0);
                $dailyRate     = $monthlySalary > 0 ? round($monthlySalary / 26, 4) : (float) $conversion->daily_rate;
                $totalAmount   = round($dailyRate * (float) $conversion->days_requested, 2);

                $conversion->update([
                    'status'        => 'approved',
                    'decision_note' => $validated['decision_note'] ?? null,
                    'approved_by'   => $request->user()->id,
                    'approved_at'   => Carbon::now(),
                    'daily_rate'    => $dailyRate,
                    'total_amount'  => $totalAmount,
                ]);
            });

            $conversion->load(['employee', 'approvedBy']);

            return response()->json([
                'message'    => 'Conversion request approved and leave balance updated.',
                'conversion' => $this->formatConversion($conversion),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * POST /hr/leave-conversions/{id}/reject
     * Reject a conversion request with an optional note.
     */
    public function reject(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'decision_note' => 'nullable|string|max:1000',
        ]);

        try {
            $trainingCenterId = $this->getTrainingCenterId($request);
            if (!$trainingCenterId) {
                return response()->json(['message' => 'No training center found.'], 400);
            }

            $conversion = HrLeaveConversion::where('id', $id)
                ->where('training_center_id', $trainingCenterId)
                ->first();

            if (!$conversion) {
                return response()->json(['message' => 'Conversion request not found.'], 404);
            }

            if ($conversion->status !== 'pending') {
                return response()->json([
                    'message' => 'Only pending requests can be rejected.',
                ], 422);
            }

            $conversion->update([
                'status'        => 'rejected',
                'decision_note' => $validated['decision_note'] ?? null,
                'approved_by'   => $request->user()->id,
                'approved_at'   => Carbon::now(),
            ]);

            $conversion->load(['employee', 'approvedBy']);

            return response()->json([
                'message'    => 'Conversion request rejected.',
                'conversion' => $this->formatConversion($conversion),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
