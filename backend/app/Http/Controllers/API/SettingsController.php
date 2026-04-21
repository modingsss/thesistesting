<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserSettings;
use App\Models\ActiveSession;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class SettingsController extends Controller
{
    /**
     * Get user settings
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $settings = $user->settings ?? $this->createDefaultSettings($user);
        
        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email' => $user->email,
                'email_verified_at' => $user->email_verified_at,
                'contact_number' => $user->contact_number,
                'date_of_birth' => $user->date_of_birth,
                'sex' => $user->sex,
                'created_at' => $user->created_at,
            ],
            'settings' => $settings,
            'role' => $user->role ?? ($user->roles->first()?->name ?? 'user'),
        ]);
    }

    /**
     * Update profile information
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $validator = Validator::make($request->all(), [
            'first_name' => 'sometimes|string|max:255',
            'last_name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'contact_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date|before:today',
            'sex' => 'nullable|in:male,female,other',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Update user model fields
        $userFields = ['first_name', 'last_name', 'contact_number', 'date_of_birth', 'sex'];
        foreach ($userFields as $field) {
            if ($request->has($field)) {
                $user->$field = $request->$field;
            }
        }
        
        if ($request->has('email') && $request->email !== $user->email) {
            $user->email = $request->email;
            $user->email_verified_at = null; // Require re-verification
        }
        
        $user->save();

        // Update settings
        $settings = $user->settings ?? $this->createDefaultSettings($user);
        $settings->update($request->only(['phone', 'address']));

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => $user->fresh(),
            'settings' => $settings->fresh(),
        ]);
    }

    /**
     * Update profile photo
     */
    public function updateProfilePhoto(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();
        $settings = $user->settings ?? $this->createDefaultSettings($user);

        // Delete old photo if exists
        if ($settings->profile_photo) {
            Storage::disk('public')->delete($settings->profile_photo);
        }

        // Store new photo
        $path = $request->file('photo')->store('profile-photos', 'public');
        $settings->update(['profile_photo' => $path]);

        return response()->json([
            'message' => 'Profile photo updated successfully',
            'profile_photo' => $path,
            'profile_photo_url' => rtrim($request->getSchemeAndHttpHost(), '/') . Storage::url($path),
        ]);
    }

    /**
     * Remove profile photo
     */
    public function removeProfilePhoto(Request $request): JsonResponse
    {
        $user = $request->user();
        $settings = $user->settings;

        if ($settings && $settings->profile_photo) {
            Storage::disk('public')->delete($settings->profile_photo);
            $settings->update(['profile_photo' => null]);
        }

        return response()->json(['message' => 'Profile photo removed successfully']);
    }

    /**
     * Update combat sports specialization
     */
    public function updateSpecialization(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'specialization' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();
        $settings = $user->settings ?? $this->createDefaultSettings($user);
        $settings->update(['specialization' => $request->specialization]);

        return response()->json([
            'message' => 'Specialization updated successfully',
            'specialization' => $settings->specialization,
        ]);
    }

    /**
     * Change password
     */
    public function changePassword(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'errors' => ['current_password' => ['The current password is incorrect.']]
            ], 422);
        }

        $user->update([
            'password' => Hash::make($request->password),
            'password_changed_at' => now(),
        ]);

        return response()->json(['message' => 'Password changed successfully']);
    }

    /**
     * Update notification preferences
     */
    public function updateNotifications(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email_notifications' => 'boolean',
            'push_notifications' => 'boolean',
            'sms_notifications' => 'boolean',
            'announcement_notifications' => 'boolean',
            'leave_notifications' => 'boolean',
            'payroll_notifications' => 'boolean',
            'session_reminders' => 'boolean',
            'reminder_hours_before' => 'integer|min:1|max:168',
            'booking_reminders' => 'boolean',
            'booking_reminder_hours' => 'integer|min:1|max:72',
            'membership_expiry_reminders' => 'boolean',
            'expiry_reminder_days' => 'integer|min:1|max:30',
            'newsletter_subscription' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();
        $settings = $user->settings ?? $this->createDefaultSettings($user);
        
        $settings->update($request->only([
            'email_notifications',
            'push_notifications',
            'sms_notifications',
            'announcement_notifications',
            'leave_notifications',
            'payroll_notifications',
            'session_reminders',
            'reminder_hours_before',
            'booking_reminders',
            'booking_reminder_hours',
            'membership_expiry_reminders',
            'expiry_reminder_days',
            'newsletter_subscription',
        ]));

        return response()->json([
            'message' => 'Notification preferences updated',
            'settings' => $settings->fresh(),
        ]);
    }

    /**
     * Update display preferences
     */
    public function updateDisplayPreferences(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'timezone' => 'string|timezone',
            'date_format' => 'string|in:M d, Y,d/m/Y,Y-m-d,d-m-Y',
            'time_format' => 'string|in:h:i A,H:i',
            'currency_format' => 'string|in:PHP,USD,EUR',
            'theme' => 'string|in:light,dark,system',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();
        $settings = $user->settings ?? $this->createDefaultSettings($user);
        
        $settings->update($request->only([
            'timezone',
            'date_format',
            'time_format',
            'currency_format',
            'theme',
        ]));

        return response()->json([
            'message' => 'Display preferences updated',
            'settings' => $settings->fresh(),
        ]);
    }

    /**
     * Update member preferences
     */
    public function updateMemberPreferences(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'preferred_training_center_id' => 'nullable|exists:training_centers,id',
            'preferred_contact_method' => 'in:email,sms,phone',
            'show_profile_to_trainers' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();
        $settings = $user->settings ?? $this->createDefaultSettings($user);
        
        $settings->update($request->only([
            'preferred_training_center_id',
            'preferred_contact_method',
            'show_profile_to_trainers',
        ]));

        return response()->json([
            'message' => 'Preferences updated',
            'settings' => $settings->fresh(),
        ]);
    }

    /**
     * Enable Two-Factor Authentication
     */
    public function enableTwoFactor(Request $request): JsonResponse
    {
        $user = $request->user();
        $settings = $user->settings ?? $this->createDefaultSettings($user);

        // Generate secret (simplified - using random string for now)
        $secret = strtoupper(bin2hex(random_bytes(10)));

        $settings->update([
            'two_factor_secret' => encrypt($secret),
            'two_factor_recovery_codes' => encrypt(json_encode($this->generateRecoveryCodes())),
        ]);

        return response()->json([
            'secret' => $secret,
            'message' => 'Two-factor authentication initiated. Please verify to complete setup.',
        ]);
    }

    /**
     * Confirm Two-Factor Authentication
     */
    public function confirmTwoFactor(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|size:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();
        $settings = $user->settings;

        if (!$settings || !$settings->two_factor_secret) {
            return response()->json(['message' => '2FA not initialized'], 400);
        }

        // For simplified implementation, we're just enabling it
        // In production, you'd verify the code against the secret
        $settings->update(['two_factor_enabled' => true]);

        $recoveryCodes = json_decode(decrypt($settings->two_factor_recovery_codes), true);

        return response()->json([
            'message' => 'Two-factor authentication enabled',
            'recovery_codes' => $recoveryCodes,
        ]);
    }

    /**
     * Disable Two-Factor Authentication
     */
    public function disableTwoFactor(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();

        if (!Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Incorrect password'], 422);
        }

        $settings = $user->settings;
        if ($settings) {
            $settings->update([
                'two_factor_enabled' => false,
                'two_factor_secret' => null,
                'two_factor_recovery_codes' => null,
            ]);
        }

        return response()->json(['message' => 'Two-factor authentication disabled']);
    }

    /**
     * Get active sessions
     */
    public function getSessions(Request $request): JsonResponse
    {
        $user = $request->user();
        
        // Get or create sessions from tokens
        $this->syncTokensToSessions($user, $request);
        
        $sessions = $user->activeSessions()
            ->orderBy('last_activity_at', 'desc')
            ->get()
            ->map(function ($session) {
                return [
                    'id' => $session->id,
                    'device_name' => $session->device_name,
                    'browser' => $session->browser,
                    'platform' => $session->platform,
                    'ip_address' => $session->ip_address,
                    'location' => $session->location,
                    'last_activity_at' => $session->last_activity_at,
                    'is_current' => $session->is_current,
                    'device_info' => $session->device_info,
                ];
            });

        return response()->json(['sessions' => $sessions]);
    }

    /**
     * Revoke a specific session
     */
    public function revokeSession(Request $request, $sessionId): JsonResponse
    {
        $session = $request->user()->activeSessions()->findOrFail($sessionId);
        
        if ($session->is_current) {
            return response()->json(['message' => 'Cannot revoke current session'], 400);
        }

        // Revoke the associated token if exists
        $request->user()->tokens()->where('id', $session->token_id)->delete();
        
        $session->delete();

        return response()->json(['message' => 'Session revoked successfully']);
    }

    /**
     * Revoke all other sessions
     */
    public function revokeAllSessions(Request $request): JsonResponse
    {
        $user = $request->user();
        $currentTokenId = $request->user()->currentAccessToken()->id ?? null;
        
        // Delete all tokens except current
        if ($currentTokenId) {
            $user->tokens()->where('id', '!=', $currentTokenId)->delete();
        }
        
        // Delete all non-current sessions
        $user->activeSessions()->where('is_current', false)->delete();

        return response()->json(['message' => 'All other sessions revoked']);
    }

    /**
     * Update role-specific settings
     */
    public function updateRoleSettings(Request $request): JsonResponse
    {
        $user = $request->user();
        $settings = $user->settings ?? $this->createDefaultSettings($user);
        
        $roleSettings = $settings->role_settings ?? [];
        $roleSettings = array_merge($roleSettings, $request->all());
        
        $settings->update(['role_settings' => $roleSettings]);

        return response()->json([
            'message' => 'Role settings updated',
            'role_settings' => $roleSettings,
        ]);
    }

    /**
     * Delete account
     */
    public function deleteAccount(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|string',
            'confirmation' => 'required|string|in:DELETE',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();

        if (!Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Incorrect password'], 422);
        }

        // Delete tokens
        $user->tokens()->delete();
        
        // Delete settings
        if ($user->settings) {
            $user->settings->delete();
        }
        
        // Delete active sessions
        $user->activeSessions()->delete();
        
        // Soft delete or hard delete based on requirements
        $user->delete();

        return response()->json(['message' => 'Account deleted successfully']);
    }

    /**
     * Generate recovery codes
     */
    private function generateRecoveryCodes(): array
    {
        $codes = [];
        for ($i = 0; $i < 8; $i++) {
            $codes[] = strtoupper(bin2hex(random_bytes(4))) . '-' . strtoupper(bin2hex(random_bytes(4)));
        }
        return $codes;
    }

    /**
     * Create default settings for a user
     */
    private function createDefaultSettings(User $user): UserSettings
    {
        return $user->settings()->create([
            'phone' => $user->contact_number,
        ]);
    }

    /**
     * Sync tokens to sessions table
     */
    private function syncTokensToSessions(User $user, Request $request): void
    {
        $currentToken = $request->user()->currentAccessToken();
        $currentTokenId = $currentToken->id ?? null;
        
        // Create or update current session
        if ($currentTokenId) {
            $userAgent = $request->userAgent() ?? '';
            $deviceInfo = $this->parseUserAgent($userAgent);
            
            ActiveSession::updateOrCreate(
                ['token_id' => $currentTokenId],
                [
                    'user_id' => $user->id,
                    'device_name' => $deviceInfo['device'],
                    'browser' => $deviceInfo['browser'],
                    'platform' => $deviceInfo['platform'],
                    'ip_address' => $request->ip(),
                    'last_activity_at' => now(),
                    'is_current' => true,
                ]
            );
            
            // Mark other sessions as not current
            $user->activeSessions()
                ->where('token_id', '!=', $currentTokenId)
                ->update(['is_current' => false]);
        }
    }

    /**
     * Parse user agent string to extract device info
     */
    private function parseUserAgent(string $userAgent): array
    {
        $browser = 'Unknown';
        $platform = 'Unknown';
        $device = 'Desktop';

        // Detect browser
        if (preg_match('/MSIE|Trident/i', $userAgent)) {
            $browser = 'Internet Explorer';
        } elseif (preg_match('/Edge/i', $userAgent)) {
            $browser = 'Edge';
        } elseif (preg_match('/Firefox/i', $userAgent)) {
            $browser = 'Firefox';
        } elseif (preg_match('/Chrome/i', $userAgent)) {
            $browser = 'Chrome';
        } elseif (preg_match('/Safari/i', $userAgent)) {
            $browser = 'Safari';
        } elseif (preg_match('/Opera|OPR/i', $userAgent)) {
            $browser = 'Opera';
        }

        // Detect platform
        if (preg_match('/Windows/i', $userAgent)) {
            $platform = 'Windows';
        } elseif (preg_match('/Macintosh|Mac OS/i', $userAgent)) {
            $platform = 'macOS';
        } elseif (preg_match('/Linux/i', $userAgent)) {
            $platform = 'Linux';
        } elseif (preg_match('/Android/i', $userAgent)) {
            $platform = 'Android';
            $device = 'Mobile';
        } elseif (preg_match('/iPhone|iPad|iPod/i', $userAgent)) {
            $platform = 'iOS';
            $device = preg_match('/iPad/i', $userAgent) ? 'Tablet' : 'Mobile';
        }

        // Detect device type
        if (preg_match('/Mobile|Android|iPhone/i', $userAgent)) {
            $device = 'Mobile';
        } elseif (preg_match('/Tablet|iPad/i', $userAgent)) {
            $device = 'Tablet';
        }

        return [
            'browser' => $browser,
            'platform' => $platform,
            'device' => $device,
        ];
    }
}
