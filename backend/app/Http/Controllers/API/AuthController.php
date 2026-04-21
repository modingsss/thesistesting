<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\TrainingCenter;
use App\Models\HrEmployee;
use App\Models\Activity;
use App\Notifications\OTPNotification;
use App\Notifications\PasswordResetNotification;
use App\Notifications\StaffWelcomeNotification;
use App\Support\GeneratedPassword;
use App\Support\StaffDirectoryOptions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AuthController extends Controller
{
    /**
     * CHECK EMAIL AVAILABILITY (Real-time validation)
     */
    public function checkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $exists = User::where('email', $request->email)->exists();

        if ($exists) {
            return response()->json([
                'available' => false,
                'message' => 'Email is already taken by another user',
            ], 200);
        }

        return response()->json([
            'available' => true,
            'message' => 'Email is available',
        ], 200);
    }

    /**
     * REGISTER TRAINING CENTER OWNER (Step 1: Send OTP)
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'center_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[A-Z]/',
                'confirmed',
            ],
            'city' => 'required|string|max:255',
            'barangay' => 'required|string|max:255',
            'floor_no' => 'nullable|string|max:255',
            'landmark' => 'nullable|string|max:255',
            'zip_code' => 'required|string|size:4',
            'contact_number' => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
            ], 422);
        }

        // Generate 6-digit OTP
        $otpCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $otpExpiresAt = Carbon::now()->addMinutes(10);

        // Create user (NOT verified yet) - ALWAYS SET ROLE AS 'owner'
        $user = User::create([
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => false,
            'role' => 'owner', // 🔥 SET ROLE AS OWNER
            'otp_code' => $otpCode,
            'otp_expires_at' => $otpExpiresAt,
            'is_verified' => false,
        ]);

        // Create training center (PENDING by default)
        $trainingCenter = TrainingCenter::create([
            'user_id' => $user->id,
            'center_name' => $request->center_name,
            'city' => $request->city,
            'barangay' => $request->barangay,
            'floor_no' => $request->floor_no,
            'landmark' => $request->landmark,
            'zip_code' => $request->zip_code,
            'contact_number' => $request->contact_number,
            'email' => $request->email,
            'status' => 'pending',
        ]);

        // Send OTP via email
        try {
            $user->notify(new OTPNotification($otpCode));
        } catch (\Exception $e) {
            // Log error but don't fail registration
            \Log::error('OTP Email failed: ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'Registration successful. Please check your email for OTP verification.',
            'user_id' => $user->id,
            'email' => $user->email,
            'otp_expires_at' => $otpExpiresAt,
        ], 201);
    }

    /**
     * VERIFY OTP (Step 2: Confirm email)
     */
    public function verifyOTP(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp_code' => 'required|string|size:6',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'message' => 'User not found',
            ], 404);
        }

        if ($user->is_verified) {
            return response()->json([
                'message' => 'Email already verified',
            ], 400);
        }

        if ($user->otp_code !== $request->otp_code) {
            return response()->json([
                'message' => 'Invalid OTP code',
            ], 400);
        }

        if (Carbon::now()->greaterThan($user->otp_expires_at)) {
            return response()->json([
                'message' => 'OTP code has expired',
            ], 400);
        }

        // Mark as verified
        $user->update([
            'is_verified' => true,
            'email_verified_at' => Carbon::now(),
            'otp_code' => null,
            'otp_expires_at' => null,
        ]);

        // Create token
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Email verified successfully!',
            'token' => $token,
            'user' => $user->load('trainingCenter'),
        ], 200);
    }

    /**
     * RESEND OTP
     */
    public function resendOTP(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'message' => 'User not found',
            ], 404);
        }

        if ($user->is_verified) {
            return response()->json([
                'message' => 'Email already verified',
            ], 400);
        }

        // Generate new OTP
        $otpCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $otpExpiresAt = Carbon::now()->addMinutes(10);

        $user->update([
            'otp_code' => $otpCode,
            'otp_expires_at' => $otpExpiresAt,
        ]);

        // Send OTP via email
        try {
            $user->notify(new OTPNotification($otpCode));
        } catch (\Exception $e) {
            \Log::error('OTP Email failed: ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'New OTP sent to your email',
            'otp_expires_at' => $otpExpiresAt,
        ], 200);
    }

    /**
     * LOGIN (Updated to check verification and return role)
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::with(['trainingCenter', 'belongsToTrainingCenter'])
            ->where('email', $request->email)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        }

        // Block inactive employee accounts
        if ($user->isEmployee() && $user->status === 'inactive') {
            return response()->json([
                'message' => 'Your account is inactive. Please contact Human Resources.'
            ], 403);
        }

        // Check if email is verified (skip for admin and for owners with approved training centers)
        if (!$user->isAdmin() && !$user->is_verified) {
            // Allow owners whose training centers are already approved
            if ($user->isOwner() && $user->trainingCenter && $user->trainingCenter->status === 'approved') {
                // Training center is approved, allow login without email verification
            } else {
                return response()->json([
                    'message' => 'Please verify your email first',
                    'requires_verification' => true,
                    'email' => $user->email,
                ], 403);
            }
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'token' => $token,
            'user' => $user,
            'role' => $user->role, // 🔥 RETURN ROLE
            'training_center' => $user->trainingCenter ?? $user->belongsToTrainingCenter,
            'requires_password_change' =>
                $this->requiresFirstLoginPasswordChange($user)
                && $user->password_changed_at === null,
        ]);
    }

    /**
     * LOGOUT
     */
    public function logout(Request $request)
    {
        $user = $request->user();
        if ($user && $user->currentAccessToken()) {
            $user->currentAccessToken()->delete();
        }

        return response()->json([
            'message' => 'Logged out successfully',
        ]);
    }

    /**
     * =========================================
    * 🔥 CREATE HUMAN RESOURCES STAFF ACCOUNT (HUMAN RESOURCES MANAGER ONLY)
     * =========================================
     */
    public function createHrAccount(Request $request)
    {
        if (!$request->user()->isHRManager()) {
            return response()->json([
                'message' => 'Access denied. Only Human Resources managers can create Human Resources staff accounts.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'sex' => 'required|in:male,female',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable|string|max:20',
            'department' => 'nullable|string|max:100',
            'position' => 'nullable|string|max:100',
            'salary' => 'nullable|numeric|min:0',
            'hire_date' => 'nullable|date',
            'status' => 'nullable|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
            ], 422);
        }

        if ($response = $this->validateDepartmentPositionSelection($request->department, $request->position)) {
            return $response;
        }

        $trainingCenter = $request->user()->training_center_id
            ? TrainingCenter::find($request->user()->training_center_id)
            : null;

        if (!$trainingCenter) {
            return response()->json([
                'message' => 'Human Resources manager account is not linked to a training center.',
            ], 400);
        }

        // Legacy rbac_mode gates are intentionally ignored.
        // Access is governed by effective roles (primary + assigned roles).

        $hireDate = $request->hire_date ? Carbon::parse($request->hire_date)->toDateString() : Carbon::today()->toDateString();
        $generatedPassword = GeneratedPassword::make();

        $hrUser = User::create([
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'sex' => strtolower((string) $request->sex),
            'email' => $request->email,
            'password' => Hash::make($generatedPassword),
            'role' => 'hr',
            'is_admin' => false,
            'is_verified' => true,
            'email_verified_at' => Carbon::now(),
            'training_center_id' => $trainingCenter->id,
            'created_by_user_id' => $request->user()->id,
            'phone' => $request->phone,
            'department' => $request->department ?? 'Human Resources',
            'position' => $request->position ?? 'Human Resources Staff',
            'salary' => $request->salary,
            'hire_date' => $hireDate,
            'status' => $request->status ?? 'active',
        ]);

        // Ensure Human Resources staff remains an employee-capable account in dynamic RBAC.
        foreach (['hr', 'hr_staff', 'employee'] as $roleName) {
            if (\Spatie\Permission\Models\Role::where('name', $roleName)->exists() && !$hrUser->hasRole($roleName)) {
                $hrUser->assignRole($roleName);
            }
        }

        HrEmployee::updateOrCreate(
            [
                'training_center_id' => $trainingCenter->id,
                'email' => $hrUser->email,
            ],
            [
                'name' => trim($hrUser->first_name . ' ' . ($hrUser->middle_name ? $hrUser->middle_name . ' ' : '') . $hrUser->last_name),
                'phone' => $hrUser->phone,
                'department' => $hrUser->department ?? 'Human Resources',
                'position' => $hrUser->position ?? 'Human Resources Staff',
                'salary' => $hrUser->salary ?? 0,
                'hire_date' => $hireDate,
                'status' => $hrUser->status ?? 'active',
            ]
        );

        $centerName = $trainingCenter->center_name ?? 'the training center';
        try {
            $hrUser->notify(new StaffWelcomeNotification($generatedPassword, $centerName));
        } catch (\Exception $mailEx) {
            \Log::warning('StaffWelcomeNotification failed (Human Resources staff)', ['user_id' => $hrUser->id, 'error' => $mailEx->getMessage()]);
        }

        return response()->json([
            'message' => 'Human Resources staff account created successfully! A welcome email with login credentials has been sent.',
            'user' => $hrUser,
        ], 201);
    }

    /**
     * =========================================
    * 🔥 LIST ALL HUMAN RESOURCES STAFF FOR HUMAN RESOURCES MANAGER'S TRAINING CENTER
     * =========================================
     */
    public function listManagedHrStaff(Request $request)
    {
        if (!$request->user()->isHRManager()) {
            return response()->json([
                'message' => 'Access denied. Only Human Resources managers can view this list.',
            ], 403);
        }

        $hrStaff = User::where('training_center_id', $request->user()->training_center_id)
            ->where(function ($query) {
                $query->whereIn('role', ['hr', 'hr_staff'])
                    ->orWhereHas('roles', function ($roleQuery) {
                        $roleQuery->whereIn('name', ['hr', 'hr_staff']);
                    });
            })
            ->orderByDesc('created_at')
            ->get([
                'id',
                'first_name',
                'middle_name',
                'last_name',
                'email',
                'phone',
                'department',
                'position',
                'status',
                'hire_date',
                'created_by_user_id',
                'created_at',
            ]);

        return response()->json([
            'hr_staff' => $hrStaff,
            'total' => $hrStaff->count(),
        ]);
    }

    /**
     * =========================================
    * 🔥 HUMAN RESOURCES MANAGER OVERVIEW
     * =========================================
     */
    public function hrManagerOverview(Request $request)
    {
        if (!$request->user()->isHRManager()) {
            return response()->json([
                'message' => 'Access denied. Only Human Resources managers can view this dashboard.',
            ], 403);
        }

        $trainingCenterId = $request->user()->training_center_id;

        if (!$trainingCenterId) {
            return response()->json([
                'message' => 'Human Resources manager account is not linked to a training center.',
            ], 400);
        }

        $staffRoles = ['employee', 'hr', 'hr_staff', 'hr_manager', 'manager', 'finance', 'frontdesk'];

        $totalStaff = User::where('training_center_id', $trainingCenterId)
            ->where(function ($query) use ($staffRoles) {
                $query->whereIn('role', $staffRoles)
                    ->orWhereHas('roles', function ($roleQuery) use ($staffRoles) {
                        $roleQuery->whereIn('name', $staffRoles);
                    });
            })
            ->count();

        $hrStaffCount = User::where('training_center_id', $trainingCenterId)
            ->where(function ($query) {
                $query->whereIn('role', ['hr', 'hr_staff'])
                    ->orWhereHas('roles', function ($roleQuery) {
                        $roleQuery->whereIn('name', ['hr', 'hr_staff']);
                    });
            })
            ->count();

        $activeHrStaffCount = User::where('training_center_id', $trainingCenterId)
            ->where(function ($query) {
                $query->whereIn('role', ['hr', 'hr_staff'])
                    ->orWhereHas('roles', function ($roleQuery) {
                        $roleQuery->whereIn('name', ['hr', 'hr_staff']);
                    });
            })
            ->where('status', 'active')
            ->count();

        $hrManagerCount = User::where('training_center_id', $trainingCenterId)
            ->where(function ($query) {
                $query->where('role', 'hr_manager')
                    ->orWhereHas('roles', function ($roleQuery) {
                        $roleQuery->where('name', 'hr_manager');
                    });
            })
            ->count();

        $employeeCount = User::where('training_center_id', $trainingCenterId)
            ->where(function ($query) {
                $query->where('role', 'employee')
                    ->orWhereHas('roles', function ($roleQuery) {
                        $roleQuery->where('name', 'employee');
                    });
            })
            ->count();

        $recentHrStaff = User::where('training_center_id', $trainingCenterId)
            ->where(function ($query) {
                $query->whereIn('role', ['hr', 'hr_staff'])
                    ->orWhereHas('roles', function ($roleQuery) {
                        $roleQuery->whereIn('name', ['hr', 'hr_staff']);
                    });
            })
            ->orderByDesc('created_at')
            ->limit(5)
            ->get([
                'id',
                'first_name',
                'middle_name',
                'last_name',
                'email',
                'status',
                'created_at',
            ]);

        $trainingCenter = TrainingCenter::find($trainingCenterId);

        return response()->json([
            'training_center' => [
                'id' => $trainingCenter?->id,
                'center_name' => $trainingCenter?->center_name,
                'city' => $trainingCenter?->city,
            ],
            'stats' => [
                'total_staff' => $totalStaff,
                'hr_staff_count' => $hrStaffCount,
                'active_hr_staff_count' => $activeHrStaffCount,
                'hr_manager_count' => $hrManagerCount,
                'employee_count' => $employeeCount,
            ],
            'recent_hr_staff' => $recentHrStaff,
        ]);
    }

    /**
     * =========================================
    * 🔥 UPDATE HUMAN RESOURCES STAFF STATUS (HUMAN RESOURCES MANAGER)
     * =========================================
     */
    public function updateHrStaffStatus(Request $request, int $id)
    {
        if (!$request->user()->isHRManager()) {
            return response()->json([
                'message' => 'Access denied. Only Human Resources managers can update Human Resources staff status.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
            ], 422);
        }

        $trainingCenterId = $request->user()->training_center_id;

        $hrStaff = User::where('training_center_id', $trainingCenterId)
            ->where(function ($query) {
                $query->whereIn('role', ['hr', 'hr_staff'])
                    ->orWhereHas('roles', function ($roleQuery) {
                        $roleQuery->whereIn('name', ['hr', 'hr_staff']);
                    });
            })
            ->where('id', $id)
            ->first();

        if (!$hrStaff) {
            return response()->json([
                'message' => 'Human Resources staff account not found.',
            ], 404);
        }

        $hrStaff->status = $request->status;
        $hrStaff->save();

        HrEmployee::where('email', $hrStaff->email)->update([
            'status' => $request->status,
        ]);

        return response()->json([
            'message' => 'Human Resources staff status updated successfully.',
            'user' => $hrStaff->only([
                'id',
                'first_name',
                'middle_name',
                'last_name',
                'email',
                'status',
            ]),
        ]);
    }

    /**
     * =========================================
     * 🔥 CREATE FRONTDESK ACCOUNT (OWNER/HR/MANAGER)
     * =========================================
     */
    public function createFrontdeskAccount(Request $request)
    {
        if (!$request->user()->isOwner() && !$request->user()->isHR() && !$request->user()->isHRManager() && !$request->user()->isManager()) {
            return response()->json([
                'message' => 'Access denied. Only owners, Human Resources, Human Resources managers, or managers can create frontdesk accounts.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'sex' => 'required|in:male,female',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable|string|max:20',
            'department' => 'nullable|string|max:100',
            'position' => 'nullable|string|max:100',
            'salary' => 'nullable|numeric|min:0',
            'hire_date' => 'nullable|date',
            'status' => 'nullable|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
            ], 422);
        }

        if ($response = $this->validateDepartmentPositionSelection($request->department, $request->position)) {
            return $response;
        }

        $trainingCenter = $request->user()->isOwner()
            ? $request->user()->trainingCenter
            : null;

        if (!$trainingCenter && $request->user()->training_center_id) {
            $trainingCenter = TrainingCenter::find($request->user()->training_center_id);
        }

        if (!$trainingCenter) {
            return response()->json([
                'message' => 'You must have a training center to create frontdesk accounts.',
            ], 400);
        }

        $hireDate = $request->hire_date ? Carbon::parse($request->hire_date)->toDateString() : Carbon::today()->toDateString();
        $generatedPassword = GeneratedPassword::make();

        $frontdesk = User::create([
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'sex' => strtolower((string) $request->sex),
            'email' => $request->email,
            'password' => Hash::make($generatedPassword),
            'role' => 'frontdesk',
            'is_admin' => false,
            'is_verified' => true,
            'email_verified_at' => Carbon::now(),
            'training_center_id' => $trainingCenter->id,
            'created_by_user_id' => $request->user()->id,
            'phone' => $request->phone,
            'department' => $request->department ?? 'Front Desk',
            'position' => $request->position ?? 'Front Desk Staff',
            'salary' => $request->salary,
            'hire_date' => $hireDate,
            'status' => $request->status ?? 'active',
        ]);

        // Staff accounts are employees of the training center.
        foreach (['frontdesk', 'employee'] as $roleName) {
            if (\Spatie\Permission\Models\Role::where('name', $roleName)->exists() && !$frontdesk->hasRole($roleName)) {
                $frontdesk->assignRole($roleName);
            }
        }

        HrEmployee::updateOrCreate(
            [
                'training_center_id' => $trainingCenter->id,
                'email' => $frontdesk->email,
            ],
            [
                'name' => trim($frontdesk->first_name . ' ' . ($frontdesk->middle_name ? $frontdesk->middle_name . ' ' : '') . $frontdesk->last_name),
                'phone' => $frontdesk->phone,
                'department' => $frontdesk->department ?? 'Front Desk',
                'position' => $frontdesk->position ?? 'Front Desk Staff',
                'salary' => $frontdesk->salary ?? 0,
                'hire_date' => $hireDate,
                'status' => $frontdesk->status ?? 'active',
            ]
        );

        $centerName = $trainingCenter->center_name ?? 'the training center';
        try {
            $frontdesk->notify(new StaffWelcomeNotification($generatedPassword, $centerName));
        } catch (\Exception $mailEx) {
            \Log::warning('StaffWelcomeNotification failed (frontdesk)', ['user_id' => $frontdesk->id, 'error' => $mailEx->getMessage()]);
        }

        return response()->json([
            'message' => 'Frontdesk account created successfully! A welcome email with login credentials has been sent.',
            'user' => $frontdesk,
        ], 201);
    }

    /**
     * =========================================
     * 🔥 CREATE FINANCE ACCOUNT (OWNER/HR/MANAGER)
     * =========================================
     */
    public function createFinanceAccount(Request $request)
    {
        if (!$request->user()->isOwner() && !$request->user()->isHR() && !$request->user()->isHRManager() && !$request->user()->isManager()) {
            return response()->json([
                'message' => 'Access denied. Only owners, Human Resources, Human Resources managers, or managers can create finance accounts.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'sex' => 'required|in:male,female',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable|string|max:20',
            'department' => 'nullable|string|max:100',
            'position' => 'nullable|string|max:100',
            'salary' => 'nullable|numeric|min:0',
            'hire_date' => 'nullable|date',
            'status' => 'nullable|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
            ], 422);
        }

        if ($response = $this->validateDepartmentPositionSelection($request->department, $request->position)) {
            return $response;
        }

        $trainingCenter = $request->user()->isOwner()
            ? $request->user()->trainingCenter
            : null;

        if (!$trainingCenter && $request->user()->training_center_id) {
            $trainingCenter = TrainingCenter::find($request->user()->training_center_id);
        }

        if (!$trainingCenter) {
            return response()->json([
                'message' => 'You must have a training center to create finance accounts.',
            ], 400);
        }

        $hireDate = $request->hire_date ? Carbon::parse($request->hire_date)->toDateString() : Carbon::today()->toDateString();
        $generatedPassword = GeneratedPassword::make();

        $finance = User::create([
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'sex' => strtolower((string) $request->sex),
            'email' => $request->email,
            'password' => Hash::make($generatedPassword),
            'role' => 'finance',
            'is_admin' => false,
            'is_verified' => true,
            'email_verified_at' => Carbon::now(),
            'training_center_id' => $trainingCenter->id,
            'created_by_user_id' => $request->user()->id,
            'phone' => $request->phone,
            'department' => $request->department ?? 'Finance',
            'position' => $request->position ?? 'Finance Staff',
            'salary' => $request->salary,
            'hire_date' => $hireDate,
            'status' => $request->status ?? 'active',
        ]);

        // Staff accounts are employees of the training center.
        foreach (['finance', 'employee'] as $roleName) {
            if (\Spatie\Permission\Models\Role::where('name', $roleName)->exists() && !$finance->hasRole($roleName)) {
                $finance->assignRole($roleName);
            }
        }

        HrEmployee::updateOrCreate(
            [
                'training_center_id' => $trainingCenter->id,
                'email' => $finance->email,
            ],
            [
                'name' => trim($finance->first_name . ' ' . ($finance->middle_name ? $finance->middle_name . ' ' : '') . $finance->last_name),
                'phone' => $finance->phone,
                'department' => $finance->department ?? 'Finance',
                'position' => $finance->position ?? 'Finance Staff',
                'salary' => $finance->salary ?? 0,
                'hire_date' => $hireDate,
                'status' => $finance->status ?? 'active',
            ]
        );

        $centerName = $trainingCenter->center_name ?? 'the training center';
        try {
            $finance->notify(new StaffWelcomeNotification($generatedPassword, $centerName));
        } catch (\Exception $mailEx) {
            \Log::warning('StaffWelcomeNotification failed (finance)', ['user_id' => $finance->id, 'error' => $mailEx->getMessage()]);
        }

        return response()->json([
            'message' => 'Finance account created successfully! A welcome email with login credentials has been sent.',
            'user' => $finance,
        ], 201);
    }

    /**
     * =========================================
     * 🔥 UPDATE RBAC MODE (OWNER ONLY)
     * =========================================
     */
    public function updateRbacMode(Request $request)
    {
        if (!$request->user()->isOwner()) {
            return response()->json([
                'message' => 'Access denied. Only training center owners can update RBAC settings.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'rbac_mode' => 'required|in:enabled,disabled',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
            ], 422);
        }

        $trainingCenter = $request->user()->trainingCenter;

        if (!$trainingCenter) {
            return response()->json([
                'message' => 'You must have a training center to update RBAC settings.',
            ], 400);
        }

        // Set rbac_mode: if enabled, set to 'manager'; if disabled, set to 'owner_only'
        $trainingCenter->rbac_mode = $request->rbac_mode === 'enabled' ? 'manager' : 'owner_only';
        $trainingCenter->save();

        return response()->json([
            'message' => 'RBAC mode updated successfully.',
            'rbac_mode' => $trainingCenter->rbac_mode,
        ]);
    }

    /**
     * =========================================
     * 🔥 CREATE EMPLOYEE ACCOUNT (HR ONLY)
     * =========================================
     */
    public function createEmployeeAccount(Request $request)
    {
        // Ensure user is authenticated and is HR
        if (!$request->user()->isHR() && !$request->user()->isHRManager() && !$request->user()->isManager()) {
            return response()->json([
                'message' => 'Access denied. Only Human Resources, Human Resources Manager, or Manager can create employee accounts.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'sex' => 'required|in:male,female',
            'email' => 'required|email|unique:users',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
            ], 422);
        }

        // Get HR's training center
        $trainingCenterId = $request->user()->training_center_id;
        $generatedPassword = GeneratedPassword::make();

        if (!$trainingCenterId) {
            return response()->json([
                'message' => 'Human Resources account is not linked to a training center.',
            ], 400);
        }

        // Create Employee user (auto-verified, no OTP)
        $employee = User::create([
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'sex' => strtolower((string) $request->sex),
            'email' => $request->email,
            'password' => Hash::make($generatedPassword),
            'role' => 'employee', // 🔥 SET ROLE AS EMPLOYEE
            'is_admin' => false,
            'is_verified' => true, // Auto-verified
            'email_verified_at' => Carbon::now(),
            'training_center_id' => $trainingCenterId, // Link to HR's training center
            'created_by_user_id' => $request->user()->id,
        ]);

        if (\Spatie\Permission\Models\Role::where('name', 'employee')->exists() && !$employee->hasRole('employee')) {
            $employee->assignRole('employee');
        }

            // Register employee in hr_employees table without changing role behavior
            HrEmployee::updateOrCreate(
                [
                    'training_center_id' => $trainingCenterId,
                    'email' => $employee->email,
                ],
                [
                    'name' => trim($employee->first_name . ' ' . $employee->last_name),
                    'phone' => $employee->phone,
                    'department' => $employee->department,
                    'position' => $employee->position,
                    'salary' => $employee->salary ?? 0,
                    'hire_date' => $employee->hire_date,
                    'status' => $employee->status ?? 'active',
                ]
            );

        $trainingCenterObj = TrainingCenter::find($trainingCenterId);
        $centerName = $trainingCenterObj->center_name ?? 'the training center';
        try {
            $employee->notify(new StaffWelcomeNotification($generatedPassword, $centerName));
        } catch (\Exception $mailEx) {
            \Log::warning('StaffWelcomeNotification failed (employee)', ['user_id' => $employee->id, 'error' => $mailEx->getMessage()]);
        }

        return response()->json([
            'message' => 'Employee account created successfully! A welcome email with login credentials has been sent.',
            'user' => $employee,
        ], 201);
    }

    private function requiresFirstLoginPasswordChange(User $user): bool
    {
        return !$user->is_admin
            && !$user->isOwner()
            && $user->created_by_user_id !== null
            && !in_array(strtolower((string) $user->role), ['owner', 'member'], true);
    }

    private function validateDepartmentPositionSelection($department, $position)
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

    /**
     * FORGOT PASSWORD - Send reset code to email
     */
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'message' => 'No account found with that email address.',
            ], 404);
        }

        $resetCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = Carbon::now()->addMinutes(10);

        $user->update([
            'otp_code' => $resetCode,
            'otp_expires_at' => $expiresAt,
        ]);

        try {
            $user->notify(new PasswordResetNotification($resetCode));
        } catch (\Exception $e) {
            \Log::error('Password reset email failed: ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'Reset code has been sent to your email.',
        ], 200);
    }

    /**
     * VERIFY RESET CODE
     */
    public function verifyResetCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'reset_code' => 'required|string|size:6',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'message' => 'Invalid email or reset code.',
            ], 400);
        }

        if ($user->otp_code !== $request->reset_code) {
            return response()->json([
                'message' => 'Invalid reset code.',
            ], 400);
        }

        if (Carbon::now()->greaterThan($user->otp_expires_at)) {
            return response()->json([
                'message' => 'Reset code has expired. Please request a new one.',
            ], 400);
        }

        return response()->json([
            'message' => 'Reset code verified successfully.',
        ], 200);
    }

    /**
     * RESET PASSWORD
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'reset_code' => 'required|string|size:6',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'message' => 'Invalid email or reset code.',
            ], 400);
        }

        if ($user->otp_code !== $request->reset_code) {
            return response()->json([
                'message' => 'Invalid reset code.',
            ], 400);
        }

        if (Carbon::now()->greaterThan($user->otp_expires_at)) {
            return response()->json([
                'message' => 'Reset code has expired. Please request a new one.',
            ], 400);
        }

        if (Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'New password cannot be the same as your old password.',
            ], 422);
        }

        $user->update([
            'password' => Hash::make($request->password),
            'otp_code' => null,
            'otp_expires_at' => null,
            'password_changed_at' => Carbon::now(),
        ]);

        return response()->json([
            'message' => 'Password has been reset successfully.',
        ], 200);
    }
}
