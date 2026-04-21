<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ActivityController;
use App\Http\Controllers\API\AdminController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\DocumentController;
use App\Http\Controllers\API\EmployeeAttendanceController;
use App\Http\Controllers\API\AbsenceExplanationController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\LeaveRequestController;
use App\Http\Controllers\Api\LeaveConversionController;
use App\Http\Controllers\API\LeaveBalanceController;
use App\Http\Controllers\Api\PayrollController;
use App\Http\Controllers\API\TrainerSessionController;
use App\Http\Controllers\API\MemberController;
use App\Http\Controllers\API\ContactController;
use App\Http\Controllers\API\HolidayController;
use App\Http\Controllers\API\TrainingCenterController;
use App\Http\Controllers\API\TrainingCenterOfferController;
use App\Http\Controllers\API\TrainingCenterReviewController;
use App\Http\Controllers\API\MembershipApplicationController;
use App\Http\Controllers\API\MembershipPaymentController;
use App\Http\Controllers\API\PayMongoWebhookController;
use App\Http\Controllers\API\StaffSyncController;
use App\Http\Controllers\API\MemberTrainerSessionController;
use App\Http\Controllers\API\TrainerSessionRequestController;
use App\Http\Controllers\API\RolePermissionController;
use App\Http\Controllers\API\UserManagementController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\MembershipFeeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Api\SettingsController;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/dashboard/statistics', [DashboardController::class, 'getStatistics']);
});

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/verify-otp', [AuthController::class, 'verifyOTP']);
Route::post('/resend-otp', [AuthController::class, 'resendOTP']);
Route::post('/check-email', [AuthController::class, 'checkEmail']);
Route::prefix('member')->group(function () {
    Route::post('/register', [MemberController::class, 'register']);
    Route::post('/verify-otp', [MemberController::class, 'verifyOTP']);
    Route::post('/resend-otp', [MemberController::class, 'resendOTP']);
});
Route::post('/login', [AuthController::class, 'login']);
Route::post('/contact', [ContactController::class, 'send']);
Route::get('/public/stats', [\App\Http\Controllers\API\PublicStatsController::class, 'index']);
Route::post('/public/subscribe', [\App\Http\Controllers\API\SubscriberController::class, 'store']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/verify-reset-code', [AuthController::class, 'verifyResetCode']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);
Route::post('/webhooks/paymongo/checkout-completed', [PayMongoWebhookController::class, 'handleCheckoutSessionCompleted']);

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    /*
    |----------------------------------------------------------------------
    | AUTH
    |----------------------------------------------------------------------
    */
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/change-password-first-login', [UserManagementController::class, 'changePasswordOnFirstLogin']);

    /*
    |----------------------------------------------------------------------
    | CURRENT USER INFO
    |----------------------------------------------------------------------
    */
    Route::get('/user', function (Request $request) {
        $user = $request->user();

        if ($user->isAdmin()) {
            return $user;
        }

        if ($user->isOwner()) {
            $user->loadMissing('trainingCenter');
            if ($user->trainingCenter) {
                $user->trainingCenter->load('documents');
            }
        } else {
            $user->loadMissing('belongsToTrainingCenter');
        }

        $user->loadMissing('roles', 'permissions');
        $user->setAttribute('assigned_roles', $user->getRoleNames()->values()->toArray());
        $user->setAttribute('permission_names', $user->getAllPermissions()->pluck('name')->values()->toArray());

        $trainingCenterId = $user->training_center_id
            ?? $user->trainingCenter?->id
            ?? $user->belongsToTrainingCenter?->id;

        $customRoleProfile = null;
        if ($trainingCenterId) {
            $assignedRoleNames = array_map(
                fn ($roleName) => strtolower((string) $roleName),
                $user->getRoleNames()->values()->toArray()
            );
            $primaryRole = strtolower((string) ($user->role ?? ''));
            $primaryRole = preg_replace('/[\s-]+/', '_', trim($primaryRole));

            if ($primaryRole !== '' || count($assignedRoleNames) > 0) {
                $customRoleProfile = \App\Models\TrainingCenterRoleProfile::where('training_center_id', $trainingCenterId)
                    ->where('is_archived', false)
                    ->where(function ($query) use ($assignedRoleNames, $primaryRole) {
                        if (count($assignedRoleNames) > 0) {
                            $query->whereIn('spatie_role_name', $assignedRoleNames);
                        }

                        if ($primaryRole !== '') {
                            if (count($assignedRoleNames) > 0) {
                                $query->orWhere('role_key', $primaryRole);
                            } else {
                                $query->where('role_key', $primaryRole);
                            }
                        }
                    })
                    ->orderBy('role_name')
                    ->first();
            }
        }

        if ($customRoleProfile) {
            $user->setAttribute('custom_role_profile', [
                'id' => $customRoleProfile->id,
                'role_name' => $customRoleProfile->role_name,
                'role_key' => $customRoleProfile->role_key,
                'spatie_role_name' => $customRoleProfile->spatie_role_name,
            ]);
        }

        // Expose profile photo and specialization from settings
        $user->loadMissing('settings');
        if ($user->settings) {
            $photo = $user->settings->profile_photo;
            $user->setAttribute('profile_photo', $photo
                ? (str_starts_with($photo, 'http') ? $photo : rtrim($request->getSchemeAndHttpHost(), '/') . \Illuminate\Support\Facades\Storage::url($photo))
                : null);
            $user->setAttribute('specialization', $user->settings->specialization);
        }

        return $user;
    });

    Route::get('/dashboard/custom-role', [DashboardController::class, 'getCustomRoleDashboard']);

    /*
    |----------------------------------------------------------------------
    | MEMBER ROUTES
    |----------------------------------------------------------------------
    */
    Route::middleware('role:member')->prefix('member')->group(function () {
        Route::post('/upload-id', [MemberController::class, 'uploadId']);
        Route::post('/submit-verification', [MemberController::class, 'submitVerification']);
        Route::get('/preferences', [MemberController::class, 'getPreferences']);
        Route::put('/preferences', [MemberController::class, 'updatePreferences']);
        Route::get('/training-centers', [TrainingCenterController::class, 'approved']);
        Route::get('/training-centers/{id}', [TrainingCenterController::class, 'showApproved']);
        Route::post('/training-centers/{id}/reviews', [TrainingCenterReviewController::class, 'store']);
        Route::get('/memberships', [MembershipApplicationController::class, 'memberIndex']);
        Route::post('/memberships', [MembershipApplicationController::class, 'store']);
        Route::post('/memberships/{id}/submit-payment', [MembershipApplicationController::class, 'submitPayment']);
        Route::delete('/memberships/{id}/cancel-payment', [MembershipApplicationController::class, 'cancelPendingPayment']);
        Route::post('/memberships/{id}/create-paymongo-checkout', [MembershipApplicationController::class, 'createPayMongoCheckout']);
        Route::post('/memberships/{id}/confirm-paymongo-payment', [MembershipApplicationController::class, 'confirmPayMongoPayment']);
        Route::get('/trainer-sessions', [MemberTrainerSessionController::class, 'index']);
        Route::post('/trainer-sessions/{id}/book', [MemberTrainerSessionController::class, 'book']);
        Route::get('/trainer-session-bookings', [MemberTrainerSessionController::class, 'myBookings']);
        Route::get('/attendance', [MemberTrainerSessionController::class, 'myAttendance']);
        Route::post('/attendance/{id}/check-in', [MemberTrainerSessionController::class, 'checkInBooking']);
        Route::post('/attendance/{id}/check-out', [MemberTrainerSessionController::class, 'checkOutBooking']);
        Route::get('/trainer-request-options/trainers', [TrainerSessionRequestController::class, 'memberTrainerOptions']);
        Route::get('/trainer-requests', [TrainerSessionRequestController::class, 'memberIndex']);
        Route::post('/trainer-requests', [TrainerSessionRequestController::class, 'memberStore']);
    });

    /*
    |----------------------------------------------------------------------
    | OWNER ROUTES
    |----------------------------------------------------------------------
    */
    Route::middleware('role:owner')->group(function () {
        Route::post('/training-center/rbac-mode', [AuthController::class, 'updateRbacMode']);
        Route::post('/rbac/saved-roles', [UserManagementController::class, 'saveTrainingCenterRoleProfile']);
        
        // 🔥 NEW: User Management with Permissions
        Route::post('/users/create-with-permissions', [UserManagementController::class, 'createUserWithPermissions']);
        Route::get('/users/list-with-permissions', [UserManagementController::class, 'getUsersWithPermissions']);
        Route::get('/users/{id}/with-permissions', [UserManagementController::class, 'getUserWithPermissions']);
        Route::patch('/users/{id}/update-permissions', [UserManagementController::class, 'updateUserPermissions']);
        Route::get('/roles/{role}/available-permissions', [UserManagementController::class, 'getAvailablePermissionsForRole']);
    });

    Route::middleware('permission:location_management_manage,location_management_approve_reject,location_management_full_access')->group(function () {
        Route::post('/training-center/update-location', [TrainingCenterController::class, 'updateLocation']);
    });

    Route::get('/rbac/saved-roles', [UserManagementController::class, 'listTrainingCenterRoleProfiles']);
    Route::post('/rbac/saved-roles/{id}/archive', [UserManagementController::class, 'archiveTrainingCenterRoleProfile']);
    Route::post('/rbac/create-account', [UserManagementController::class, 'createAccountFromSavedRole']);

    Route::middleware('permission:staff_accounts_view,staff_accounts_manage,staff_accounts_approve_reject,staff_accounts_full_access,employees_manage,employees_approve_reject,employees_full_access')->group(function () {
        Route::get('/users/department-permission-matrix', [UserManagementController::class, 'getDepartmentPermissionMatrix']);
        Route::post('/hr/create-account', [UserManagementController::class, 'createAccountFromSavedRole']);
        Route::get('/hr-manager/hr-staff', [AuthController::class, 'listManagedHrStaff']);
        Route::get('/hr-manager/overview', [AuthController::class, 'hrManagerOverview']);
        Route::patch('/hr-manager/hr-staff/{id}/status', [AuthController::class, 'updateHrStaffStatus']);
        Route::get('/hr-manager/announcements', [AnnouncementController::class, 'hrManagerAnnouncements']);
        Route::post('/hr-manager/announcements', [AnnouncementController::class, 'createHrManagerAnnouncement']);
    });

    Route::middleware('permission:staff_accounts_manage,staff_accounts_approve_reject,staff_accounts_full_access,employees_manage,employees_approve_reject,employees_full_access')->group(function () {
        Route::post('/staff/create-with-roles', [UserManagementController::class, 'createWithRoles']);
    });

    /*
    |----------------------------------------------------------------------
    | HR ROUTES
    |----------------------------------------------------------------------
    */
    Route::middleware('permission:staff_accounts_manage,staff_accounts_approve_reject,staff_accounts_full_access,employees_manage,employees_approve_reject,employees_full_access')->group(function () {
        Route::post('/employee/create-account', [UserManagementController::class, 'createAccountFromSavedRole']);
    });

    Route::middleware('permission:staff_accounts_manage,staff_accounts_approve_reject,staff_accounts_full_access')->group(function () {
        Route::post('/frontdesk/create-account', [UserManagementController::class, 'createAccountFromSavedRole']);
        Route::post('/finance/create-account', [UserManagementController::class, 'createAccountFromSavedRole']);
        Route::post('/staff/sync-employees', [StaffSyncController::class, 'syncStaffToEmployees']);
    });

    /*
    |----------------------------------------------------------------------
    | ROLES & PERMISSIONS MANAGEMENT
    |----------------------------------------------------------------------
    */
    Route::middleware('auth:sanctum')->prefix('roles-permissions')->group(function () {
        Route::get('/all-roles', [RolePermissionController::class, 'getAllRoles']);
        Route::get('/all-permissions', [RolePermissionController::class, 'getAllPermissions']);
        Route::get('/role/{roleId}', [RolePermissionController::class, 'getRole']);
        Route::get('/role/{roleId}/permissions', [RolePermissionController::class, 'getRolePermissions']);
        Route::get('/role/{roleName}/available-permissions', [RolePermissionController::class, 'getAvailablePermissionsForRole']);
        Route::get('/users/{userId}/permissions', [RolePermissionController::class, 'getUserPermissions']);
        Route::post('/users/{userId}/assign-role', [RolePermissionController::class, 'assignRoleToUser']);
        Route::post('/users/{userId}/sync-permissions', [RolePermissionController::class, 'syncUserPermissions']);
        Route::post('/users/{userId}/grant-permission', [RolePermissionController::class, 'grantPermissionToUser']);
        Route::post('/users/{userId}/revoke-permission', [RolePermissionController::class, 'revokePermissionFromUser']);
    });

    /*
    |----------------------------------------------------------------------
    | TRAINING CENTER OFFERS
    |----------------------------------------------------------------------
    */
    Route::middleware('role:owner,hr,hr_manager,manager')->group(function () {
        Route::get('/training-center/offers', [TrainingCenterOfferController::class, 'index']);
        Route::post('/training-center/offers', [TrainingCenterOfferController::class, 'store']);
        Route::put('/training-center/offers/{id}', [TrainingCenterOfferController::class, 'update']);
        Route::delete('/training-center/offers/{id}', [TrainingCenterOfferController::class, 'destroy']);
    });

    /*
    |----------------------------------------------------------------------
    | MEMBERSHIP APPLICATIONS (STAFF)
    |----------------------------------------------------------------------
    */
    Route::middleware('permission:frontdesk_view,frontdesk_manage,frontdesk_approve_reject,frontdesk_full_access,frontdesk_memberships_view,frontdesk_memberships_manage,frontdesk_memberships_approve_reject,frontdesk_memberships_full_access,finance_view,finance_manage,finance_approve_reject,finance_full_access,finance_accounting_view,finance_accounting_manage,finance_accounting_approve_reject,finance_receivables_view,finance_receivables_manage,finance_receivables_approve_reject')->group(function () {
        Route::get('/memberships', [MembershipApplicationController::class, 'index']);
        Route::get('/memberships/registered', [MembershipApplicationController::class, 'registeredMembers']);
    });

    Route::middleware('permission:frontdesk_approve_reject,frontdesk_full_access,frontdesk_memberships_approve_reject,frontdesk_memberships_full_access')->prefix('frontdesk')->group(function () {
        Route::post('/memberships/{id}/approve', [MembershipApplicationController::class, 'frontdeskApprove']);
        Route::post('/memberships/{id}/reject', [MembershipApplicationController::class, 'frontdeskReject']);
    });

    Route::middleware('permission:frontdesk_manage,frontdesk_approve_reject,frontdesk_full_access,frontdesk_memberships_manage,frontdesk_memberships_approve_reject,frontdesk_memberships_full_access')->prefix('frontdesk')->group(function () {
        Route::post('/payments/{id}/receive', [MembershipPaymentController::class, 'receiveByFrontdesk']);
        Route::post('/payments/{id}/remit', [MembershipPaymentController::class, 'remitToFinance']);
    });

    Route::prefix('finance')->group(function () {
        Route::middleware('permission:finance_view,finance_manage,finance_approve_reject,finance_full_access,finance_accounting_view,finance_accounting_manage,finance_accounting_approve_reject,finance_receivables_view,finance_receivables_manage,finance_receivables_approve_reject')->get('/payments', [MembershipPaymentController::class, 'index']);
        Route::middleware('permission:finance_manage,finance_approve_reject,finance_full_access,finance_receivables_manage,finance_receivables_approve_reject')->post('/payments/{id}/receive', [MembershipPaymentController::class, 'approve']);
        Route::middleware('permission:finance_approve_reject,finance_full_access,finance_receivables_approve_reject')->post('/payments/{id}/approve', [MembershipPaymentController::class, 'approve']);
        Route::middleware('permission:finance_approve_reject,finance_full_access,finance_receivables_approve_reject')->post('/payments/{id}/reject', [MembershipPaymentController::class, 'reject']);
    });

    /*
    |----------------------------------------------------------------------
    | DOCUMENT ROUTES
    |----------------------------------------------------------------------
    */
    Route::middleware('role:owner,manager')->group(function () {
        Route::post('/documents/upload', [DocumentController::class, 'upload']);
        Route::post('/documents/submit', [DocumentController::class, 'submit']);
        Route::get('/documents', [DocumentController::class, 'getDocuments']);
        Route::post('/documents/delete-photo', [DocumentController::class, 'deletePhoto']);
        Route::post('/documents/clear-all', [DocumentController::class, 'clearAllDocuments']);
    });

    /*
    |----------------------------------------------------------------------
    | HR MANAGEMENT ROUTES
    |----------------------------------------------------------------------
    */
    Route::prefix('hr')->group(function () {

        Route::middleware('permission:employees_view,employees_manage,employees_approve_reject,employees_full_access')->group(function () {
            Route::get('employees', [EmployeeController::class, 'index']);
            Route::get('employees/{id}', [EmployeeController::class, 'show']);
        });

        Route::middleware('permission:employees_manage,employees_approve_reject,employees_full_access')->group(function () {
            Route::post('employees', [EmployeeController::class, 'store']);
            Route::put('employees/{id}', [EmployeeController::class, 'update']);
            Route::delete('employees/{id}', [EmployeeController::class, 'destroy']);
        });

        Route::middleware('permission:attendance_view,attendance_manage,attendance_approve_reject,attendance_full_access')->group(function () {
            Route::get('attendance', [AttendanceController::class, 'index']);
        });

        Route::middleware('permission:attendance_manage,attendance_approve_reject,attendance_full_access')->group(function () {
            Route::post('attendance', [AttendanceController::class, 'store']);
        });

        Route::middleware('permission:attendance_manage,attendance_approve_reject,attendance_full_access')->group(function () {
            Route::delete('attendance/{id}', [AttendanceController::class, 'destroy']);
        });

        Route::middleware('permission:leave_management_view,leave_management_manage,leave_management_approve_reject,leave_management_full_access')->group(function () {
            Route::get('leave-requests', [LeaveRequestController::class, 'index']);
        });

        // Self-service: accessible by all authenticated staff (no permission gate)
        Route::get('leave-balances', [LeaveBalanceController::class, 'index']);
        Route::get('leave-requests/my', [LeaveRequestController::class, 'myRequests']);
        Route::post('leave-requests', [LeaveRequestController::class, 'store']);
        Route::post('leave-requests/{id}/cancel', [LeaveRequestController::class, 'cancel']);

        Route::middleware('permission:leave_management_manage,leave_management_approve_reject,leave_management_full_access')->group(function () {
            Route::put('leave-requests/{id}', [LeaveRequestController::class, 'update']);
        });

        // Leave Conversions (monetisation of unused leave)
        Route::middleware('permission:leave_management_view,leave_management_manage,leave_management_approve_reject,leave_management_full_access')->group(function () {
            Route::get('leave-conversions', [LeaveConversionController::class, 'index']);
        });
        Route::middleware('permission:leave_management_approve_reject,leave_management_full_access')->group(function () {
            Route::post('leave-conversions/{id}/approve', [LeaveConversionController::class, 'approve']);
            Route::post('leave-conversions/{id}/reject', [LeaveConversionController::class, 'reject']);
        });
        // Self-service (no permission gate)
        Route::get('leave-conversions/my', [LeaveConversionController::class, 'myRequests']);
        Route::post('leave-conversions', [LeaveConversionController::class, 'store']);
        Route::post('leave-conversions/{id}/cancel', [LeaveConversionController::class, 'cancel']);

        Route::middleware('permission:payroll_view,payroll_manage,payroll_approve_reject,payroll_full_access,finance_view,finance_manage,finance_approve_reject,finance_full_access,finance_payables_view,finance_payables_manage,finance_payables_approve_reject')->group(function () {
            Route::get('payroll', [PayrollController::class, 'index']);
        });

        Route::middleware('permission:payroll_manage,payroll_approve_reject,payroll_full_access,finance_manage,finance_approve_reject,finance_full_access,finance_payroll_manage,finance_payroll_approve_reject,finance_payroll_full_access')->group(function () {
            Route::post('payroll', [PayrollController::class, 'store']);
            Route::get('payroll/periods', [PayrollController::class, 'periods']);
            Route::post('payroll/compute', [PayrollController::class, 'compute']);
            Route::put('payroll/{id}', [PayrollController::class, 'update']);
        });

        Route::middleware('permission:payroll_approve_reject,payroll_full_access,finance_approve_reject,finance_full_access,finance_payroll_approve_reject,finance_payroll_full_access')->group(function () {
            Route::post('payroll/approve', [PayrollController::class, 'approve']);
        });

        Route::middleware('permission:payroll_view,payroll_manage,payroll_approve_reject,payroll_full_access,finance_payroll_view,finance_payroll_manage,finance_payroll_approve_reject,finance_payroll_full_access')->group(function () {
            Route::get('overtime-requests', [EmployeeAttendanceController::class, 'getOvertimeRequests']);
        });

        Route::middleware('permission:payroll_approve_reject,payroll_full_access,finance_payroll_approve_reject,finance_payroll_full_access')->group(function () {
            Route::post('overtime-requests/{id}/approve', [EmployeeAttendanceController::class, 'approveOvertime']);
            Route::post('overtime-requests/{id}/reject', [EmployeeAttendanceController::class, 'rejectOvertime']);
        });
    });

    Route::prefix('trainer-sessions')->group(function () {
        Route::middleware('permission:training_sessions_view,training_sessions_manage,training_sessions_approve_reject,training_sessions_full_access')->group(function () {
            Route::get('/', [TrainerSessionController::class, 'index']);
            Route::get('/requests', [TrainerSessionRequestController::class, 'index']);
            Route::get('/requests/{id}/member-options', [TrainerSessionRequestController::class, 'memberOptions']);
        });

        Route::middleware('permission:training_sessions_manage,training_sessions_approve_reject,training_sessions_full_access')->group(function () {
            Route::post('/', [TrainerSessionController::class, 'store']);
        });

        Route::middleware('permission:training_sessions_approve_reject,training_sessions_full_access')->group(function () {
            Route::post('/requests/{id}/approve', [TrainerSessionRequestController::class, 'approve']);
            Route::post('/requests/{id}/reject', [TrainerSessionRequestController::class, 'reject']);
        });

        Route::middleware('permission:training_sessions_manage,training_sessions_approve_reject,training_sessions_full_access')->group(function () {
            Route::post('/self', [TrainerSessionController::class, 'storeSelf']);
        });

        Route::middleware('permission:training_sessions_manage,training_sessions_approve_reject,training_sessions_full_access')->group(function () {
            Route::post('{id}/check-in', [TrainerSessionController::class, 'checkIn']);
            Route::post('{id}/check-out', [TrainerSessionController::class, 'checkOut']);
            Route::put('{id}/details', [TrainerSessionController::class, 'updateDetails']);
            Route::post('{id}/cancel', [TrainerSessionController::class, 'cancel']);
        });
    });

    /*
    |----------------------------------------------------------------------
    | EMPLOYEE ATTENDANCE ROUTES
    |----------------------------------------------------------------------
    */
    Route::get('/attendance/today', [EmployeeAttendanceController::class, 'getTodayAttendance']);
    Route::get('/attendance/my-records', [EmployeeAttendanceController::class, 'getMyAttendance']);
    Route::post('/attendance/check-in', [EmployeeAttendanceController::class, 'checkIn']);
    Route::post('/attendance/check-out', [EmployeeAttendanceController::class, 'checkOut']);

    /*
    |----------------------------------------------------------------------
    | ABSENCE EXPLANATION ROUTES
    |----------------------------------------------------------------------
    */
    Route::middleware('permission:attendance_view,attendance_manage,attendance_approve_reject,attendance_full_access')->group(function () {
        Route::get('/absence-explanations/pending', [AbsenceExplanationController::class, 'pendingAbsences']);
        Route::get('/absence-explanations/my', [AbsenceExplanationController::class, 'myExplanations']);
        Route::post('/absence-explanations', [AbsenceExplanationController::class, 'store']);
    });

    Route::middleware('permission:leave_management_manage,leave_management_approve_reject,leave_management_full_access')->group(function () {
        Route::get('/absence-explanations', [AbsenceExplanationController::class, 'index']);
        Route::get('/absence-explanations/all-absences', [AbsenceExplanationController::class, 'allAbsences']);
        Route::post('/absence-explanations/{id}/review', [AbsenceExplanationController::class, 'review']);
    });

    Route::middleware('permission:attendance_view,attendance_manage,attendance_approve_reject,attendance_full_access')->group(function () {
        Route::get('/attendance/training-center', [EmployeeAttendanceController::class, 'getTrainingCenterAttendance']);
        // Payroll-specific endpoints
        Route::get('/attendance/payroll/records', [EmployeeAttendanceController::class, 'getPayrollAttendance']);
        Route::get('/attendance/payroll/summary', [EmployeeAttendanceController::class, 'getPayrollSummary']);
    });

    Route::middleware('permission:calendar_holidays_view,calendar_holidays_manage,calendar_holidays_approve_reject,calendar_holidays_full_access')->group(function () {
        Route::get('/holidays', [HolidayController::class, 'index']);
    });

    Route::middleware('permission:calendar_holidays_manage,calendar_holidays_approve_reject,calendar_holidays_full_access')->group(function () {
        Route::post('/holidays', [HolidayController::class, 'store']);
        Route::delete('/holidays/{id}', [HolidayController::class, 'destroy']);
    });

    /*
    |----------------------------------------------------------------------
    | ANNOUNCEMENTS ROUTES
    |----------------------------------------------------------------------
    */
    Route::get('/announcements', [AnnouncementController::class, 'index']);
    Route::get('/announcements/recent', [AnnouncementController::class, 'recent']);

    Route::middleware('permission:frontdesk_manage,frontdesk_approve_reject,frontdesk_full_access,frontdesk_announcements_manage,frontdesk_announcements_approve_reject,frontdesk_announcements_full_access,dashboard_reports_manage,dashboard_reports_approve_reject,dashboard_reports_full_access')->group(function () {
        Route::post('/announcements', [AnnouncementController::class, 'store']);
        Route::put('/announcements/{id}', [AnnouncementController::class, 'update']);
        Route::delete('/announcements/{id}', [AnnouncementController::class, 'destroy']);
    });

    /*
    |----------------------------------------------------------------------
    | NOTIFICATIONS ROUTES
    |----------------------------------------------------------------------
    */
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::post('/notifications/{id}/mark-read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead']);
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy']);
    Route::delete('/notifications/clear-read', [NotificationController::class, 'clearRead']);

    /*
    |----------------------------------------------------------------------
    | USER SETTINGS ROUTES
    |----------------------------------------------------------------------
    */
    Route::prefix('settings')->group(function () {
        // All authenticated users can access settings
        Route::get('/', [SettingsController::class, 'index']);
        
        // Profile
        Route::put('/profile', [SettingsController::class, 'updateProfile']);
        Route::post('/profile/photo', [SettingsController::class, 'updateProfilePhoto']);
        Route::delete('/profile/photo', [SettingsController::class, 'removeProfilePhoto']);
        Route::put('/specialization', [SettingsController::class, 'updateSpecialization']);
        
        // Security
        Route::put('/password', [SettingsController::class, 'changePassword']);
        Route::post('/two-factor/enable', [SettingsController::class, 'enableTwoFactor']);
        Route::post('/two-factor/confirm', [SettingsController::class, 'confirmTwoFactor']);
        Route::post('/two-factor/disable', [SettingsController::class, 'disableTwoFactor']);
        
        // Sessions
        Route::get('/sessions', [SettingsController::class, 'getSessions']);
        Route::delete('/sessions/{sessionId}', [SettingsController::class, 'revokeSession']);
        Route::delete('/sessions', [SettingsController::class, 'revokeAllSessions']);
        
        // Preferences
        Route::put('/notifications', [SettingsController::class, 'updateNotifications']);
        Route::put('/display', [SettingsController::class, 'updateDisplayPreferences']);
        Route::put('/member-preferences', [SettingsController::class, 'updateMemberPreferences']);
        Route::put('/role-settings', [SettingsController::class, 'updateRoleSettings']);
        
        // Danger Zone
        Route::delete('/account', [SettingsController::class, 'deleteAccount']);
    });

    /*
    |----------------------------------------------------------------------
    | MEMBERSHIP FEES ROUTES
    |----------------------------------------------------------------------
    */
    Route::middleware('permission:frontdesk_view,frontdesk_manage,frontdesk_approve_reject,frontdesk_full_access,frontdesk_memberships_view,frontdesk_memberships_manage,frontdesk_memberships_approve_reject,frontdesk_memberships_full_access,finance_view,finance_manage,finance_approve_reject,finance_full_access,finance_accounting_view,finance_accounting_manage,finance_accounting_approve_reject,finance_receivables_view,finance_receivables_manage,finance_receivables_approve_reject')->group(function () {
        Route::get('/membership-fees', [MembershipFeeController::class, 'index']);
    });

    Route::middleware('permission:frontdesk_manage,frontdesk_approve_reject,frontdesk_full_access,frontdesk_memberships_manage,frontdesk_memberships_approve_reject,frontdesk_memberships_full_access,finance_manage,finance_approve_reject,finance_full_access,finance_accounting_manage,finance_accounting_approve_reject,finance_receivables_manage,finance_receivables_approve_reject')->group(function () {
        Route::post('/membership-fees', [MembershipFeeController::class, 'store']);
        Route::put('/membership-fees/{id}', [MembershipFeeController::class, 'update']);
        Route::delete('/membership-fees/{id}', [MembershipFeeController::class, 'destroy']);
    });

    Route::get('/hr/payroll/approval-queue', [PayrollController::class, 'approvalQueue']);

    Route::middleware('permission:finance_manage,finance_approve_reject,finance_full_access,finance_payroll_manage,finance_payroll_approve_reject')->group(function () {
        Route::post('/hr/payroll/finance-review', [PayrollController::class, 'financeReview']);
        Route::post('/hr/payroll/release', [PayrollController::class, 'release']);
        Route::post('/hr/payroll/release-all', [PayrollController::class, 'releaseAll']);
    });

    Route::middleware('role:owner')->group(function () {
        Route::post('/hr/payroll/owner-review', [PayrollController::class, 'ownerReview']);
    });

    Route::get('/hr/payroll/my-released', [PayrollController::class, 'myReleased']);

    /*
    |----------------------------------------------------------------------
    | ADMIN ROUTES
    |----------------------------------------------------------------------
    */
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/pending-training-centers', [AdminController::class, 'pendingCenters']);
        Route::get('/approved-training-centers', [AdminController::class, 'approvedCenters']);
        Route::get('/rejected-training-centers', [AdminController::class, 'rejectedCenters']);
        Route::post('/approve/{id}', [AdminController::class, 'approve']);
        Route::post('/reject/{id}', [AdminController::class, 'reject']);

        Route::get('/pending-members', [AdminController::class, 'pendingMembers']);
        Route::get('/approved-members', [AdminController::class, 'approvedMembers']);
        Route::get('/rejected-members', [AdminController::class, 'rejectedMembers']);
        Route::post('/members/{id}/approve', [AdminController::class, 'approveMember']);
        Route::post('/members/{id}/reject', [AdminController::class, 'rejectMember']);
        
        // 🔥 NEW: Activity/Recent Activity Routes
        Route::get('/activities/recent', [ActivityController::class, 'getRecentActivities']);
        Route::get('/activities/count', [ActivityController::class, 'getActivityCount']);
    });
});
