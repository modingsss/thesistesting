<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HrLeaveBalance;
use App\Models\HrLeaveRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class LeaveRequestController extends Controller
{
    private function canReviewLeaveRequests(Request $request): bool
    {
        $permissionNames = array_map(
            static fn ($name) => strtolower((string) $name),
            $request->user()->getAllPermissions()->pluck('name')->toArray()
        );

        return count(array_intersect($permissionNames, [
            'leave_management_manage',
            'leave_management_approve_reject',
            'leave_management_full_access',
        ])) > 0;
    }

    private function getTrainingCenterId(Request $request): ?int
    {
        $user = $request->user();
        
        if ($user->isOwner()) {
            return $user->trainingCenter?->id;
        }
        
        return $user->training_center_id;
    }

    public function index(Request $request): JsonResponse
    {
        try {
            $trainingCenterId = $this->getTrainingCenterId($request);
            
            if (!$trainingCenterId) {
                return response()->json([], 200);
            }

            $query = HrLeaveRequest::with(['employee', 'approvedBy'])
                ->where('training_center_id', $trainingCenterId)
                ->orderBy('created_at', 'desc');

            // Scope to own records only if user does NOT have leave management permission
            $userPermissions = array_map(
                'strtolower',
                $request->user()->getAllPermissions()->pluck('name')->toArray()
            );
            $hasLeaveManagement = count(array_intersect($userPermissions, [
                'leave_management_view',
                'leave_management_manage',
                'leave_management_approve_reject',
                'leave_management_full_access',
            ])) > 0;

            if (!$hasLeaveManagement) {
                $hrEmployee = \App\Models\HrEmployee::where('email', $request->user()->email)->first();
                if (!$hrEmployee) {
                    return response()->json([], 200);
                }
                $query->where('employee_id', $hrEmployee->id);
            }

            $rows = $query->get();

            // Pre-fetch leave balances for all employees in one query (avoids N+1)
            $year       = now()->year;
            $empIds     = $rows->pluck('employee_id')->unique()->values()->toArray();
            $balanceMap = HrLeaveBalance::whereIn('employee_id', $empIds)
                ->where('year', $year)
                ->get()
                ->keyBy(fn ($b) => $b->employee_id . '|' . $b->leave_type);

            $leaveRequests = $rows->map(function ($request) use ($balanceMap) {
                $normalized = HrLeaveBalance::normalizeType($request->leave_type ?? '');
                $balanceKey = $request->employee_id . '|' . $normalized;
                $bal        = $balanceMap->get($balanceKey);

                $daysRequested = ($request->start_date && $request->end_date)
                    ? ($request->start_date->diffInDays($request->end_date) + 1)
                    : 0;

                return [
                    'id'               => $request->id,
                    'employee_id'      => $request->employee_id,
                    'leave_type'       => $request->leave_type,
                    'leave_type_label' => HrLeaveBalance::getLabel($normalized),
                    'start_date'       => $request->start_date,
                    'end_date'         => $request->end_date,
                    'days_requested'   => $daysRequested,
                    'reason'           => $request->reason,
                    'attachment_path'  => $request->attachment_path,
                    'attachment_url'   => $request->attachment_path
                        ? url('/storage/' . $request->attachment_path)
                        : null,
                    'status'           => $request->status,
                    'decision_note'    => $request->decision_note,
                    'is_paid'          => $request->is_paid,
                    'approved_by'      => $request->approvedBy ? [
                        'id'   => $request->approvedBy->id,
                        'name' => trim(($request->approvedBy->first_name ?? '') . ' ' . ($request->approvedBy->last_name ?? '')),
                    ] : null,
                    'approved_by_name' => $request->approvedBy
                        ? trim(($request->approvedBy->first_name ?? '') . ' ' . ($request->approvedBy->last_name ?? ''))
                        : null,
                    'approved_at'      => $request->approved_at,
                    'employee'         => $request->employee ? [
                        'id'         => $request->employee->id,
                        'name'       => $request->employee->name,
                        'department' => $request->employee->department,
                        'position'   => $request->employee->position,
                    ] : null,
                    'created_at'       => $request->created_at,
                    // Balance snapshot for the current year
                    'entitled_days'    => $bal ? (float) $bal->entitled_days  : null,
                    'used_days'        => $bal ? (float) $bal->used_days       : null,
                    'remaining_days'   => $bal ? (float) $bal->remaining_days  : null,
                ];
            })
            ->unique(function ($request) {
                // Keep one entry per logical request for multi-role accounts and accidental duplicate inserts.
                return implode('|', [
                    $request['employee_id'] ?? '',
                    $request['leave_type'] ?? '',
                    $request['start_date'] ?? '',
                    $request['end_date'] ?? '',
                    trim((string) ($request['reason'] ?? '')),
                    $request['status'] ?? '',
                ]);
            })
            ->values();

            return response()->json($leaveRequests);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $trainingCenterId = $this->getTrainingCenterId($request);
            
            if (!$trainingCenterId) {
                return response()->json(['error' => 'Training center not found'], 400);
            }

            $validated = $request->validate([
                'leave_type' => 'required|string|max:50',
                'start_date' => 'required|date|after_or_equal:today',
                'end_date' => 'required|date|after_or_equal:start_date|after_or_equal:today',
                'reason' => 'nullable|string',
                'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            ]);

            $normalizedLeaveType = HrLeaveBalance::normalizeType($validated['leave_type']);

            $hrEmployee = \App\Models\HrEmployee::where('email', $request->user()->email)->first();
            if (!$hrEmployee) {
                return response()->json(['error' => 'Employee record not found'], 404);
            }

            $employeeUser = User::where('training_center_id', $trainingCenterId)
                ->where('email', $request->user()->email)
                ->first();

            if (!HrLeaveBalance::isLeaveTypeEligibleForSex($normalizedLeaveType, $employeeUser?->sex)) {
                return response()->json([
                    'error' => 'The selected leave type is not allowed for this employee profile.',
                ], 422);
            }

            $leaveRequest = DB::transaction(function () use ($request, $validated, $trainingCenterId, $hrEmployee, $normalizedLeaveType) {
                // Lock employee row so simultaneous submissions from the same account don't create duplicates.
                \App\Models\HrEmployee::where('id', $hrEmployee->id)->lockForUpdate()->first();

                $existingPending = HrLeaveRequest::where('training_center_id', $trainingCenterId)
                    ->where('employee_id', $hrEmployee->id)
                    ->where('leave_type', $normalizedLeaveType)
                    ->whereDate('start_date', $validated['start_date'])
                    ->whereDate('end_date', $validated['end_date'])
                    ->where('status', 'pending')
                    ->latest('id')
                    ->first();

                if ($existingPending) {
                    return [$existingPending, false];
                }

                $payload = [
                    'employee_id' => $hrEmployee->id,
                    'training_center_id' => $trainingCenterId,
                    'leave_type' => $normalizedLeaveType,
                    'start_date' => $validated['start_date'],
                    'end_date' => $validated['end_date'],
                    'reason' => $validated['reason'] ?? null,
                    'status' => 'pending',
                ];

                if ($request->hasFile('attachment')) {
                    $payload['attachment_path'] = $request->file('attachment')->store('leave-attachments', 'public');
                }

                $created = HrLeaveRequest::create($payload);
                return [$created, true];
            });

            [$record, $created] = $leaveRequest;
            return response()->json($record, $created ? 201 : 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id): JsonResponse
    {
        try {
            if (!$this->canReviewLeaveRequests($request)) {
                return response()->json(['error' => 'Only users with leave-management permissions can review leave requests.'], 403);
            }
            $trainingCenterId = $this->getTrainingCenterId($request);
            
            $leaveRequest = HrLeaveRequest::where('training_center_id', $trainingCenterId)
                ->findOrFail($id);

            $validated = $request->validate([
                'status' => 'required|in:approved,rejected',
                'is_paid' => 'nullable|boolean',
                'decision_note' => 'nullable|string|max:1000|required_if:status,rejected',
            ]);

            if ($leaveRequest->status !== 'pending') {
                return response()->json(['error' => 'Only pending requests can be reviewed'], 400);
            }

            DB::transaction(function () use ($request, $validated, $leaveRequest) {
                $updateData = [
                    'status'      => $validated['status'],
                    'approved_by' => $request->user()->id,
                    'approved_at' => now(),
                    'decision_note' => $validated['decision_note'] ?? null,
                ];

                if ($validated['status'] === 'approved') {
                    $employeeUser = User::where('training_center_id', $leaveRequest->training_center_id)
                        ->where('email', $leaveRequest->employee?->email)
                        ->first();

                    $normalizedLeaveType = HrLeaveBalance::normalizeType($leaveRequest->leave_type ?? '');
                    if (!HrLeaveBalance::isLeaveTypeEligibleForSex($normalizedLeaveType, $employeeUser?->sex)) {
                        throw new \InvalidArgumentException('This leave type is not allowed for the employee sex profile.');
                    }

                    $startDate = $leaveRequest->start_date instanceof \Carbon\CarbonInterface
                        ? $leaveRequest->start_date
                        : Carbon::parse((string) $leaveRequest->start_date);
                    $endDate = $leaveRequest->end_date instanceof \Carbon\CarbonInterface
                        ? $leaveRequest->end_date
                        : Carbon::parse((string) $leaveRequest->end_date);

                    $days = $startDate->diffInDays($endDate) + 1;
                    $year = (int) $startDate->year;

                    // Get or auto-create balance for this employee / leave type / year
                    $balance = HrLeaveBalance::findOrCreateForYear(
                        $leaveRequest->employee_id,
                        $leaveRequest->training_center_id,
                        $normalizedLeaveType,
                        $year
                    );

                    // HR can explicitly override paid/unpaid; default = paid when enough days remain
                    $isPaid = (array_key_exists('is_paid', $validated) && $validated['is_paid'] !== null)
                        ? (bool) $validated['is_paid']
                        : ($balance->remaining_days >= $days);

                    $updateData['is_paid'] = $isPaid;

                    // Deduct consumed days from the employee's balance
                    $balance->increment('used_days', $days);
                } else {
                    // rejected — HR may still record paid/unpaid for the decision
                    if (array_key_exists('is_paid', $validated) && $validated['is_paid'] !== null) {
                        $updateData['is_paid'] = (bool) $validated['is_paid'];
                    }
                }

                $leaveRequest->update($updateData);
            });

            $leaveRequest->refresh()->loadMissing(['employee', 'approvedBy']);

            return response()->json($leaveRequest);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function cancel(Request $request, $id): JsonResponse
    {
        try {
            $trainingCenterId = $this->getTrainingCenterId($request);

            $hrEmployee = \App\Models\HrEmployee::where('email', $request->user()->email)->first();
            if (!$hrEmployee) {
                return response()->json(['error' => 'Employee record not found'], 404);
            }

            $leaveRequest = HrLeaveRequest::where('training_center_id', $trainingCenterId)
                ->where('employee_id', $hrEmployee->id)
                ->where('status', 'pending')
                ->findOrFail($id);

            $leaveRequest->update(['status' => 'cancelled']);

            return response()->json($leaveRequest);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['error' => 'Leave request not found or cannot be cancelled'], 404);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Return only the authenticated user's own leave requests (no leave_management permission required).
     */
    public function myRequests(Request $request): JsonResponse
    {
        try {
            $trainingCenterId = $this->getTrainingCenterId($request);

            if (!$trainingCenterId) {
                return response()->json([], 200);
            }

            $user = $request->user();
            $hrEmployee = \App\Models\HrEmployee::where('email', $user->email)
                ->where('training_center_id', $trainingCenterId)
                ->first();

            // Auto-create HrEmployee if missing so new staff can use self-service
            if (!$hrEmployee) {
                try {
                    $name = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) ?: ($user->name ?? 'Staff');
                    $hrEmployee = \App\Models\HrEmployee::create([
                        'training_center_id' => $trainingCenterId,
                        'email'              => $user->email,
                        'name'               => $name,
                        'status'             => 'active',
                    ]);
                } catch (\Exception $e) {
                    return response()->json([], 200);
                }
            }

            $year = now()->year;
            $rows = HrLeaveRequest::with(['employee', 'approvedBy'])
                ->where('training_center_id', $trainingCenterId)
                ->where('employee_id', $hrEmployee->id)
                ->orderBy('created_at', 'desc')
                ->get();

            $balanceMap = HrLeaveBalance::where('employee_id', $hrEmployee->id)
                ->where('year', $year)
                ->get()
                ->keyBy(fn ($b) => $b->employee_id . '|' . $b->leave_type);

            $leaveRequests = $rows->map(function ($req) use ($balanceMap) {
                $normalized = HrLeaveBalance::normalizeType($req->leave_type ?? '');
                $bal = $balanceMap->get($req->employee_id . '|' . $normalized);

                $daysRequested = ($req->start_date && $req->end_date)
                    ? ($req->start_date->diffInDays($req->end_date) + 1)
                    : 0;

                return [
                    'id' => $req->id,
                    'employee_id' => $req->employee_id,
                    'leave_type' => $req->leave_type,
                    'leave_type_label' => HrLeaveBalance::getLabel($normalized),
                    'start_date' => $req->start_date,
                    'end_date' => $req->end_date,
                    'days_requested' => $daysRequested,
                    'reason' => $req->reason,
                    'attachment_path' => $req->attachment_path,
                    'attachment_url' => $req->attachment_path
                        ? url('/storage/' . $req->attachment_path)
                        : null,
                    'status' => $req->status,
                    'decision_note' => $req->decision_note,
                    'is_paid' => $req->is_paid,
                    'approved_by_name' => $req->approvedBy
                        ? trim(($req->approvedBy->first_name ?? '') . ' ' . ($req->approvedBy->last_name ?? ''))
                        : null,
                    'approved_at' => $req->approved_at,
                    'employee' => $req->employee ? [
                        'id' => $req->employee->id,
                        'name' => $req->employee->name,
                        'department' => $req->employee->department,
                        'position' => $req->employee->position,
                    ] : null,
                    'created_at' => $req->created_at,
                    'entitled_days' => $bal ? (float) $bal->entitled_days : null,
                    'used_days' => $bal ? (float) $bal->used_days : null,
                    'remaining_days' => $bal ? (float) $bal->remaining_days : null,
                ];
            })->values();

            return response()->json($leaveRequests);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}