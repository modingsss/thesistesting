<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HrEmployee;
use App\Models\TrainingCenter;
use App\Models\User;
use App\Notifications\StaffWelcomeNotification;
use App\Support\GeneratedPassword;
use App\Support\StaffDirectoryOptions;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    /**
     * Get training center ID based on user role
     */
    private function getTrainingCenterId(Request $request): ?int
    {
        $user = $request->user();
        
        if ($user->isOwner()) {
            // Owner - get from their training center
            return $user->trainingCenter?->id;
        }
        
        // Non-owner staff - get from their assigned training center
        return $user->training_center_id;
    }

    /**
     * Get all employees for the training center
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $trainingCenterId = $this->getTrainingCenterId($request);
            
            if (!$trainingCenterId) {
                return response()->json([
                    'employees' => [],
                    'hr_count' => 0,
                ], 200);
            }

            $employees = User::where('training_center_id', $trainingCenterId)
                ->whereNotIn('role', ['owner', 'admin', 'member', 'member_applicant'])
                ->select('id', 'first_name', 'last_name', 'email', 'phone', 'position', 'department', 'salary', 'hire_date', 'status', 'training_center_id', 'created_at', 'role')
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($user) {
                    return [
                        'id' => $user->id,
                        'name' => $user->first_name . ' ' . $user->last_name,
                        'first_name' => $user->first_name,
                        'last_name' => $user->last_name,
                        'email' => $user->email,
                        'phone' => $user->phone,
                        'position' => $user->position,
                        'department' => $user->department,
                        'salary' => $user->salary,
                        'hire_date' => $user->hire_date,
                        'status' => $user->status,
                        'training_center_id' => $user->training_center_id,
                        'role' => $user->role,
                        'created_at' => $user->created_at,
                    ];
                });

            $hrCount = User::where('training_center_id', $trainingCenterId)
                ->where('role', 'hr')
                ->count();

            return response()->json([
                'employees' => $employees,
                'hr_count' => $hrCount,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get single employee
     */
    public function show(Request $request, $id): JsonResponse
    {
        try {
            $trainingCenterId = $this->getTrainingCenterId($request);
            
            $employee = User::where('training_center_id', $trainingCenterId)
                ->whereIn('role', ['employee', 'hr', 'hr_staff', 'hr_manager', 'manager', 'finance', 'frontdesk'])
                ->where('id', $id)
                ->first();

            if (!$employee) {
                return response()->json([
                    'message' => 'Employee not found. Please refresh the list and try again.'
                ], 404);
            }

            return response()->json([
                'id' => $employee->id,
                'name' => $employee->first_name . ' ' . $employee->last_name,
                'first_name' => $employee->first_name,
                'last_name' => $employee->last_name,
                'email' => $employee->email,
                'phone' => $employee->phone,
                'position' => $employee->position,
                'department' => $employee->department,
                'salary' => $employee->salary,
                'hire_date' => $employee->hire_date,
                'status' => $employee->status,
                'training_center_id' => $employee->training_center_id,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Create new employee (permission-gated) - Creates User account
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $trainingCenterId = $this->getTrainingCenterId($request);
            
            if (!$trainingCenterId) {
                return response()->json(['error' => 'Training center not found'], 400);
            }

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'sex' => 'required|string|in:male,female',
                'phone' => 'nullable|string|max:20',
                'position' => 'nullable|string|max:100',
                'department' => 'nullable|string|max:100',
                'salary' => 'nullable|numeric|min:0',
                'hire_date' => 'nullable|date',
                'status' => 'nullable|in:active,inactive',
            ]);

            if ($response = $this->validateDepartmentPositionSelection($validated['department'] ?? null, $validated['position'] ?? null)) {
                return $response;
            }

            // Extract name into first and last name
            $nameParts = explode(' ', $validated['name'], 2);
            $firstName = $nameParts[0] ?? '';
            $lastName = $nameParts[1] ?? '';
            $generatedPassword = GeneratedPassword::make();
            $primaryRole = $this->resolvePrimaryRoleFromDepartment($validated['department'] ?? null);

            // Create User account for employee
            $user = User::create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $validated['email'],
                'sex' => strtolower((string) $validated['sex']),
                'password' => Hash::make($generatedPassword),
                'role' => $primaryRole,
                'training_center_id' => $trainingCenterId,
                'is_verified' => true,
                'created_by_user_id' => $request->user()?->id,
                'phone' => $validated['phone'] ?? null,
                'position' => $validated['position'] ?? null,
                'department' => $validated['department'] ?? null,
                'salary' => $validated['salary'] ?? null,
                'hire_date' => $validated['hire_date'] ?? null,
                'status' => $validated['status'] ?? 'active',
            ]);

            $rolesToAssign = [$primaryRole, 'employee'];
            if ($primaryRole === 'hr_staff') {
                $rolesToAssign[] = 'hr';
            }

            foreach (array_values(array_unique(array_filter($rolesToAssign))) as $roleName) {
                if (\Spatie\Permission\Models\Role::where('name', $roleName)->exists() && !$user->hasRole($roleName)) {
                    $user->assignRole($roleName);
                }
            }

            // Register in hr_employees table without changing role behavior
            HrEmployee::updateOrCreate(
                [
                    'training_center_id' => $trainingCenterId,
                    'email' => $user->email,
                ],
                [
                    'name' => trim($user->first_name . ' ' . $user->last_name),
                    'phone' => $user->phone,
                    'department' => $user->department,
                    'position' => $user->position,
                    'salary' => $user->salary ?? 0,
                    'hire_date' => $user->hire_date,
                    'status' => $user->status ?? 'active',
                ]
            );

            // Send welcome email with temporary password
            $trainingCenterObj = TrainingCenter::find($trainingCenterId);
            $centerName = $trainingCenterObj->center_name ?? 'the training center';
            try {
                $user->notify(new StaffWelcomeNotification($generatedPassword, $centerName));
            } catch (\Exception $mailEx) {
                \Log::warning('StaffWelcomeNotification failed (employee)', ['user_id' => $user->id, 'error' => $mailEx->getMessage()]);
            }

            return response()->json([
                'message' => 'Employee account created successfully',
                'generated_password' => $generatedPassword,
                'password_note' => 'Share this password with the staff member. They must change it on their first login.',
                'employee' => [
                    'id' => $user->id,
                    'name' => $user->first_name . ' ' . $user->last_name,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'position' => $user->position,
                    'department' => $user->department,
                    'salary' => $user->salary,
                    'hire_date' => $user->hire_date,
                    'status' => $user->status,
                    'training_center_id' => $user->training_center_id,
                ],
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    private function resolvePrimaryRoleFromDepartment(?string $department): string
    {
        $normalized = strtolower(trim((string) $department));

        return match ($normalized) {
            'front desk' => 'frontdesk',
            'finance' => 'finance',
            'management' => 'manager',
            'human resources' => 'hr_staff',
            'training', 'operations' => 'employee',
            default => 'employee',
        };
    }

    /**
     * Update employee (permission-gated)
     */
    public function update(Request $request, $id): JsonResponse
    {
        try {
            $trainingCenterId = $this->getTrainingCenterId($request);
            
            $employee = User::where('training_center_id', $trainingCenterId)
                ->whereIn('role', ['employee', 'hr', 'hr_staff', 'manager', 'finance', 'frontdesk'])
                ->where('id', $id)
                ->first();

            if (!$employee) {
                return response()->json([
                    'message' => 'Employee not found. Please refresh the list and try again.'
                ], 404);
            }

            $validated = $request->validate([
                'name' => 'sometimes|string|max:255',
                'first_name' => 'sometimes|string|max:255',
                'last_name' => 'sometimes|string|max:255',
                'email' => 'sometimes|email|unique:users,email,' . $id,
                'phone' => 'nullable|string|max:20',
                'position' => 'nullable|string|max:100',
                'department' => 'nullable|string|max:100',
                'salary' => 'nullable|numeric|min:0',
                'hire_date' => 'nullable|date',
                'status' => 'nullable|in:active,inactive',
            ]);

            if ($request->has('department') || $request->has('position')) {
                $effectiveDepartment = array_key_exists('department', $validated)
                    ? $validated['department']
                    : $employee->department;
                $effectivePosition = array_key_exists('position', $validated)
                    ? $validated['position']
                    : $employee->position;

                if ($response = $this->validateDepartmentPositionSelection($effectiveDepartment, $effectivePosition)) {
                    return $response;
                }
            }

            // Handle name field if provided
            if ($request->has('name') && !$request->has('first_name')) {
                $nameParts = explode(' ', $request->input('name'), 2);
                $validated['first_name'] = $nameParts[0] ?? '';
                $validated['last_name'] = $nameParts[1] ?? '';
            }

            if (array_key_exists('name', $validated)) {
                unset($validated['name']);
            }

            $originalEmail = $employee->email;

            $employee->update($validated);

            $hrEmployee = HrEmployee::where('email', $originalEmail)->first();
            $hrPayload = [
                'training_center_id' => $employee->training_center_id,
                'name' => trim($employee->first_name . ' ' . $employee->last_name),
                'email' => $employee->email,
                'phone' => $employee->phone,
                'department' => $employee->department,
                'position' => $employee->position,
                'salary' => $employee->salary ?? 0,
                'hire_date' => $employee->hire_date,
                'status' => $employee->status ?? 'active',
            ];

            if ($hrEmployee) {
                $hrEmployee->update($hrPayload);
            } else {
                HrEmployee::create($hrPayload);
            }

            return response()->json([
                'id' => $employee->id,
                'name' => $employee->first_name . ' ' . $employee->last_name,
                'first_name' => $employee->first_name,
                'last_name' => $employee->last_name,
                'email' => $employee->email,
                'phone' => $employee->phone,
                'position' => $employee->position,
                'department' => $employee->department,
                'salary' => $employee->salary,
                'hire_date' => $employee->hire_date,
                'status' => $employee->status,
                'training_center_id' => $employee->training_center_id,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Delete employee (permission-gated)
     */
    public function destroy(Request $request, $id): JsonResponse
    {
        try {
            $trainingCenterId = $this->getTrainingCenterId($request);
            
            $employee = User::where('training_center_id', $trainingCenterId)
                ->whereIn('role', ['employee', 'hr', 'manager'])
                ->where('id', $id)
                ->first();

            if (!$employee) {
                return response()->json([
                    'message' => 'Employee not found.'
                ], 404);
            }

            $employee->delete();

            return response()->json(['message' => 'Employee deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    private function validateDepartmentPositionSelection($department, $position): ?JsonResponse
    {
        if (StaffDirectoryOptions::isValidCombination($department, $position)) {
            return null;
        }

        $errors = [];

        if ($position !== null && trim((string) $position) !== '' && ($department === null || trim((string) $department) === '')) {
            $errors['department'][] = 'Department is required when position is provided.';
        }

        if (!StaffDirectoryOptions::isValidDepartment($department)) {
            $errors['department'][] = 'Selected department is not allowed.';
        }

        if ($position !== null && trim((string) $position) !== '') {
            $errors['position'][] = 'Selected position is invalid for the selected department.';
        }

        return response()->json([
            'errors' => $errors,
        ], 422);
    }
}
