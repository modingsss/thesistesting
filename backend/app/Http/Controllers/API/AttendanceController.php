<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HrAttendance;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AttendanceController extends Controller
{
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

            $attendance = HrAttendance::where('training_center_id', $trainingCenterId)
                ->orderBy('date', 'desc')
                ->get();

            return response()->json($attendance);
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
                'employee_id' => 'required|exists:hr_employees,id',
                'date' => 'required|date',
                'check_in' => 'nullable',
                'check_out' => 'nullable',
                'status' => 'required|in:present,absent,late,half-day',
            ]);

            $validated['training_center_id'] = $trainingCenterId;

            $attendance = HrAttendance::create($validated);

            return response()->json($attendance, 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function destroy(Request $request, $id): JsonResponse
    {
        try {
            $trainingCenterId = $this->getTrainingCenterId($request);
            
            $attendance = HrAttendance::where('training_center_id', $trainingCenterId)
                ->findOrFail($id);

            $attendance->delete();

            return response()->json(['message' => 'Attendance deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}