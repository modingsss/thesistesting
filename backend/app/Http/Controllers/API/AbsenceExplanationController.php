<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\AbsenceExplanation;
use App\Models\HrAttendance;
use App\Models\HrEmployee;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class AbsenceExplanationController extends Controller
{
    private function getTrainingCenterId(Request $request): ?int
    {
        $user = $request->user();

        if ($user->isOwner()) {
            return $user->trainingCenter?->id;
        }

        return $user->training_center_id;
    }

    private function getHrEmployeeForUser($user, $trainingCenterId)
    {
        return HrEmployee::where('training_center_id', $trainingCenterId)
            ->where(function ($query) use ($user) {
                $query->where('email', $user->email)
                      ->orWhereRaw('LOWER(name) = ?', [strtolower(trim($user->first_name . ' ' . $user->last_name))]);
            })
            ->first();
    }

    /**
     * Submit an explanation for an absence
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'attendance_id' => 'required|exists:hr_attendance,id',
            'reason' => 'required|string|max:1000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120', // 5MB max
        ]);

        $user = $request->user();
        $trainingCenterId = $this->getTrainingCenterId($request);

        if (!$trainingCenterId) {
            return response()->json(['message' => 'Training center not found'], 404);
        }

        $hrEmployee = $this->getHrEmployeeForUser($user, $trainingCenterId);

        if (!$hrEmployee) {
            return response()->json(['message' => 'Employee record not found'], 404);
        }

        // Verify the attendance record belongs to this employee and is marked absent
        $attendance = HrAttendance::where('id', $validated['attendance_id'])
            ->where('employee_id', $hrEmployee->id)
            ->where('status', 'absent')
            ->first();

        if (!$attendance) {
            return response()->json(['message' => 'Attendance record not found or not marked as absent'], 404);
        }

        // Check if explanation already exists
        $existingExplanation = AbsenceExplanation::where('attendance_id', $attendance->id)->first();

        if ($existingExplanation) {
            return response()->json(['message' => 'Explanation already submitted for this absence'], 409);
        }

        // Handle file upload
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = time() . '_' . $hrEmployee->id . '_' . $file->getClientOriginalName();
            $attachmentPath = $file->storeAs('absence_attachments', $filename, 'public');
        }

        // Create explanation
        $explanation = AbsenceExplanation::create([
            'attendance_id' => $attendance->id,
            'employee_id' => $hrEmployee->id,
            'training_center_id' => $trainingCenterId,
            'absence_date' => $attendance->date,
            'reason' => $validated['reason'],
            'attachment_path' => $attachmentPath,
            'status' => 'pending',
        ]);

        // Notify owner and managers
        $this->notifyManagement($trainingCenterId, $hrEmployee, $attendance->date);

        return response()->json([
            'message' => 'Absence explanation submitted successfully',
            'data' => $explanation->load(['employee', 'attendance']),
        ], 201);
    }

    /**
     * Get all absence explanations (for owners/managers)
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if (!$user->isOwner() && !$user->isManager()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $trainingCenterId = $this->getTrainingCenterId($request);

        if (!$trainingCenterId) {
            return response()->json([], 200);
        }

        $query = AbsenceExplanation::where('training_center_id', $trainingCenterId)
            ->with(['employee', 'attendance', 'reviewedBy']);

        // Filter by status if specified
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $explanations = $query
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($explanations, 200);
    }

    /**
     * Get my absence explanations (for employees)
     */
    public function myExplanations(Request $request)
    {
        $user = $request->user();
        $trainingCenterId = $this->getTrainingCenterId($request);

        if (!$trainingCenterId) {
            return response()->json([], 200);
        }

        $hrEmployee = $this->getHrEmployeeForUser($user, $trainingCenterId);

        if (!$hrEmployee) {
            return response()->json([], 200);
        }

        $explanations = AbsenceExplanation::where('employee_id', $hrEmployee->id)
            ->with(['attendance', 'reviewedBy'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($explanations, 200);
    }

    /**
     * Review an absence explanation (approve/reject)
     */
    public function review(Request $request, $id)
    {
        $user = $request->user();

        if (!$user->isOwner() && !$user->isManager()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
            'review_notes' => 'nullable|string|max:500',
        ]);

        $trainingCenterId = $this->getTrainingCenterId($request);

        $explanation = AbsenceExplanation::where('id', $id)
            ->where('training_center_id', $trainingCenterId)
            ->first();

        if (!$explanation) {
            return response()->json(['message' => 'Explanation not found'], 404);
        }

        $explanation->update([
            'status' => $validated['status'],
            'reviewed_by' => $user->id,
            'reviewed_at' => Carbon::now(),
            'review_notes' => $validated['review_notes'] ?? null,
        ]);

        // Notify the employee about the review
        $this->notifyEmployee($explanation, $validated['status']);

        return response()->json([
            'message' => 'Explanation reviewed successfully',
            'data' => $explanation->load(['employee', 'attendance', 'reviewedBy']),
        ], 200);
    }

    /**
     * Get pending absence notifications for a user
     */
    /**
     * Get all absences for owners/managers with explanation status
     */
    public function allAbsences(Request $request)
    {
        $user = $request->user();

        if (!$user->isOwner() && !$user->isManager()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $trainingCenterId = $this->getTrainingCenterId($request);

        if (!$trainingCenterId) {
            return response()->json([], 200);
        }

        // Get all absences with optional date filtering
        $query = HrAttendance::where('training_center_id', $trainingCenterId)
            ->where('status', 'absent')
            ->with(['employee', 'absenceExplanation.reviewedBy']);

        // Filter by date range if provided
        if ($request->has('start_date')) {
            $query->where('date', '>=', $request->start_date);
        }
        if ($request->has('end_date')) {
            $query->where('date', '<=', $request->end_date);
        }

        $absences = $query->orderBy('date', 'desc')->get();

        // Transform to include explanation status
        $result = $absences->map(function ($attendance) {
            $explanation = $attendance->absenceExplanation;
            
            return [
                'id' => $attendance->id,
                'employee_id' => $attendance->employee_id,
                'employee' => $attendance->employee,
                'absence_date' => $attendance->date,
                'status' => $explanation ? $explanation->status : 'no_explanation',
                'reason' => $explanation?->reason,
                'attachment_path' => $explanation?->attachment_path,
                'explanation_id' => $explanation?->id,
                'reviewed_by' => $explanation?->reviewedBy,
                'reviewed_at' => $explanation?->reviewed_at,
                'review_notes' => $explanation?->review_notes,
                'created_at' => $explanation?->created_at ?? $attendance->created_at,
            ];
        });

        return response()->json($result, 200);
    }

    public function pendingAbsences(Request $request)
    {
        $user = $request->user();
        $trainingCenterId = $this->getTrainingCenterId($request);

        if (!$trainingCenterId) {
            return response()->json([], 200);
        }

        $hrEmployee = $this->getHrEmployeeForUser($user, $trainingCenterId);

        if (!$hrEmployee) {
            return response()->json([], 200);
        }

        // Get absences without explanations
        $pendingAbsences = HrAttendance::where('employee_id', $hrEmployee->id)
            ->where('status', 'absent')
            ->whereDoesntHave('absenceExplanation')
            ->orderBy('date', 'desc')
            ->limit(10)
            ->get();

        return response()->json($pendingAbsences, 200);
    }

    /**
     * Notify management about new absence explanation
     */
    private function notifyManagement($trainingCenterId, $employee, $absenceDate)
    {
        // Find owner and managers
        $recipients = User::where(function ($query) use ($trainingCenterId) {
            $query->where('training_center_id', $trainingCenterId)
                  ->whereIn('role', ['manager'])
                  ->orWhere(function ($q) use ($trainingCenterId) {
                      $q->where('role', 'owner')
                        ->whereHas('trainingCenter', function ($tc) use ($trainingCenterId) {
                            $tc->where('id', $trainingCenterId);
                        });
                  });
        })->get();

        foreach ($recipients as $recipient) {
            Notification::create([
                'user_id' => $recipient->id,
                'training_center_id' => $trainingCenterId,
                'type' => 'absence_explanation',
                'title' => 'New Absence Explanation',
                'message' => "{$employee->name} submitted an explanation for their absence on " . Carbon::parse($absenceDate)->format('M d, Y'),
                'data' => [
                    'employee_id' => $employee->id,
                    'employee_name' => $employee->name,
                    'absence_date' => $absenceDate,
                ],
                'is_read' => false,
            ]);
        }
    }

    /**
     * Notify employee about review decision
     */
    private function notifyEmployee($explanation, $status)
    {
        $employee = $explanation->employee;

        $user = $this->findUserForEmployee($employee, $explanation->training_center_id);

        if (!$user) {
            return;
        }

        $statusText = $status === 'approved' ? 'accepted' : 'declined';

        Notification::create([
            'user_id' => $user->id,
            'training_center_id' => $explanation->training_center_id,
            'type' => 'absence_review',
            'title' => 'Absence Explanation ' . ucfirst($statusText),
            'message' => "Your absence explanation for " . Carbon::parse($explanation->absence_date)->format('M d, Y') . " has been {$statusText}.",
            'data' => [
                'explanation_id' => $explanation->id,
                'absence_date' => $explanation->absence_date,
                'status' => $status,
            ],
            'is_read' => false,
        ]);
    }

    /**
     * Resolve the user account for an employee with tolerant name/email matching.
     */
    private function findUserForEmployee(HrEmployee $employee, int $trainingCenterId): ?User
    {
        $employeeEmail = strtolower(trim((string) $employee->email));
        $employeeName = strtolower(trim((string) $employee->name));

        $query = User::query()
            ->where('training_center_id', $trainingCenterId)
            ->where(function ($q) use ($employeeEmail, $employeeName) {
                if ($employeeEmail !== '') {
                    $q->orWhereRaw('LOWER(TRIM(email)) = ?', [$employeeEmail]);
                }

                if ($employeeName !== '') {
                    $q->orWhereRaw(
                        'LOWER(TRIM(REGEXP_REPLACE(CONCAT_WS(" ", first_name, middle_name, last_name), "\\\\s+", " "))) = ?',
                        [$employeeName]
                    )->orWhereRaw(
                        'LOWER(TRIM(REGEXP_REPLACE(CONCAT_WS(" ", first_name, last_name), "\\\\s+", " "))) = ?',
                        [$employeeName]
                    );
                }
            })
            ->orderByRaw(
                'CASE WHEN LOWER(TRIM(email)) = ? THEN 0 ELSE 1 END',
                [$employeeEmail !== '' ? $employeeEmail : '__no_email_match__']
            )
            ->orderBy('id');

        try {
            return $query->first();
        } catch (\Throwable $e) {
            return User::where('training_center_id', $trainingCenterId)
                ->where(function ($q) use ($employeeEmail, $employeeName) {
                    if ($employeeEmail !== '') {
                        $q->orWhereRaw('LOWER(TRIM(email)) = ?', [$employeeEmail]);
                    }

                    if ($employeeName !== '') {
                        $q->orWhereRaw('LOWER(TRIM(CONCAT(first_name, " ", last_name))) = ?', [$employeeName]);
                    }
                })
                ->orderBy('id')
                ->first();
        }
    }
}
