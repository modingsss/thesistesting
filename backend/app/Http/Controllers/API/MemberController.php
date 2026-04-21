<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\MemberDocument;
use App\Models\User;
use App\Notifications\OTPNotification;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class MemberController extends Controller
{
    /**
     * REGISTER MEMBER (Step 1: Send OTP)
     */
    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'sex' => 'required|in:male,female,other',
            'date_of_birth' => 'required|date',
            'email' => 'required|email|unique:users',
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'confirmed',
            ],
            'contact_number' => ['required', 'string', 'regex:/^\+639\d{9}$/'],
            'emergency_contact_name' => 'required|string|max:255',
            'emergency_contact_number' => ['required', 'string', 'regex:/^\+639\d{9}$/'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
            ], 422);
        }

        $dob = Carbon::parse($request->date_of_birth);
        if ($dob->greaterThan(Carbon::now()->subYears(18))) {
            return response()->json([
                'errors' => [
                    'date_of_birth' => ['You must be at least 18 years old to register.'],
                ],
            ], 422);
        }

        // Generate 6-digit OTP
        $otpCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $otpExpiresAt = Carbon::now()->addMinutes(10);

        $user = User::create([
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'sex' => $request->sex,
            'date_of_birth' => $request->date_of_birth,
            'contact_number' => $request->contact_number,
            'emergency_contact_name' => $request->emergency_contact_name,
            'emergency_contact_number' => $request->emergency_contact_number,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => false,
            'role' => 'member',
            'otp_code' => $otpCode,
            'otp_expires_at' => $otpExpiresAt,
            'is_verified' => false,
            'status' => 'unverified',
        ]);

        // Send OTP via email
        try {
            $user->notify(new OTPNotification($otpCode));
        } catch (\Exception $e) {
            \Log::error('Member OTP Email failed: ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'Registration successful. Please check your email for OTP verification.',
            'user_id' => $user->id,
            'email' => $user->email,
            'otp_expires_at' => $otpExpiresAt,
        ], 201);
    }

    /**
     * VERIFY MEMBER OTP
     */
    public function verifyOTP(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'otp_code' => 'required|string|size:6',
        ]);

        $user = User::where('email', $request->email)
            ->where('role', 'member')
            ->first();

        if (!$user) {
            return response()->json([
                'message' => 'Member not found',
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

        $user->update([
            'is_verified' => true,
            'email_verified_at' => Carbon::now(),
            'otp_code' => null,
            'otp_expires_at' => null,
        ]);

        $token = $user->createToken('member_token')->plainTextToken;

        return response()->json([
            'message' => 'Email verified successfully!',
            'token' => $token,
            'member' => $user,
        ], 200);
    }

    /**
     * RESEND MEMBER OTP
     */
    public function resendOTP(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)
            ->where('role', 'member')
            ->first();

        if (!$user) {
            return response()->json([
                'message' => 'Member not found',
            ], 404);
        }

        if ($user->is_verified) {
            return response()->json([
                'message' => 'Email already verified',
            ], 400);
        }

        $otpCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $otpExpiresAt = Carbon::now()->addMinutes(10);

        $user->update([
            'otp_code' => $otpCode,
            'otp_expires_at' => $otpExpiresAt,
        ]);

        try {
            $user->notify(new OTPNotification($otpCode));
        } catch (\Exception $e) {
            \Log::error('Member OTP Email failed: ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'New OTP sent to your email',
            'otp_expires_at' => $otpExpiresAt,
        ], 200);
    }

    /**
     * UPLOAD MEMBER VALID ID
     */
    public function uploadId(Request $request): JsonResponse
    {
        $request->validate([
            'valid_id' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $user = $request->user();

        if (!$user || $user->role !== 'member') {
            return response()->json([
                'message' => 'Unauthorized',
            ], 401);
        }

        if ($user->valid_id_path) {
            Storage::disk('public')->delete($user->valid_id_path);
        }

        // Delete old member document records for this type
        $oldDocs = MemberDocument::where('user_id', $user->id)
            ->where('type', MemberDocument::TYPE_VALID_ID)
            ->get();
        foreach ($oldDocs as $oldDoc) {
            /** @var MemberDocument $oldDoc */
            Storage::disk('public')->delete($oldDoc->file_path);
            $oldDoc->delete();
        }

        $path = $request->file('valid_id')->store('member-ids', 'public');

        // Save to member_documents table
        MemberDocument::create([
            'user_id' => $user->id,
            'type' => MemberDocument::TYPE_VALID_ID,
            'file_path' => $path,
        ]);

        $updates = [
            'valid_id_path' => $path,
        ];

        if ($user->status === 'rejected') {
            $updates['status'] = 'unverified';
            $updates['rejection_reason'] = null;
        }

        $user->update($updates);

        return response()->json([
            'message' => 'ID uploaded successfully',
            'member' => $user,
        ], 200);
    }

    /**
     * SUBMIT MEMBER VERIFICATION
     */
    public function submitVerification(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user || $user->role !== 'member') {
            return response()->json([
                'message' => 'Unauthorized',
            ], 401);
        }

        if (!$user->valid_id_path) {
            return response()->json([
                'message' => 'Please upload a valid ID before submitting.',
            ], 400);
        }

        $user->update([
            'status' => 'pending',
            'rejection_reason' => null,
        ]);

        return response()->json([
            'message' => 'Verification submitted successfully',
            'member' => $user,
        ], 200);
    }

    /**
     * GET MEMBER DSS PREFERENCES
     */
    public function getPreferences(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user || $user->role !== 'member') {
            return response()->json([
                'message' => 'Unauthorized',
            ], 401);
        }

        return response()->json([
            'member_preferences' => $user->member_preferences ?? [
                'preferredService' => '',
                'maxBudget' => null,
                'prioritizeBy' => 'balanced',
            ],
        ], 200);
    }

    /**
     * UPDATE MEMBER DSS PREFERENCES
     */
    public function updatePreferences(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user || $user->role !== 'member') {
            return response()->json([
                'message' => 'Unauthorized',
            ], 401);
        }

        $validated = $request->validate([
            'preferredService' => 'nullable|string|max:120',
            'maxBudget' => 'nullable|numeric|min:0|max:999999',
            'prioritizeBy' => 'required|in:balanced,nearest,highest_rated,lowest_price',
        ]);

        $normalized = [
            'preferredService' => trim((string) ($validated['preferredService'] ?? '')),
            'maxBudget' => array_key_exists('maxBudget', $validated)
                ? (is_null($validated['maxBudget']) ? null : (float) $validated['maxBudget'])
                : null,
            'prioritizeBy' => $validated['prioritizeBy'] ?? 'balanced',
        ];

        $user->member_preferences = $normalized;
        $user->save();

        return response()->json([
            'message' => 'Preferences updated successfully',
            'member_preferences' => $user->member_preferences,
        ], 200);
    }
}
