<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MembershipApplication;
use App\Models\HrAttendance;
use App\Models\HrEmployee;
use App\Models\Notification;
use App\Models\TrainingCenter;
use App\Models\TrainingCenterRoleProfile;
use App\Models\TrainerSessionAttendance;
use App\Models\TrainerSessionBooking;
use App\Models\TrainerSession;
use App\Models\MembershipPayment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function getCustomRoleDashboard(Request $request)
    {
        try {
            $user = Auth::user();
            $user->loadMissing('trainingCenter', 'belongsToTrainingCenter', 'roles', 'permissions');
            $permissionNames = $user->getAllPermissions()->pluck('name')->values()->toArray();

            $roleProfile = $this->resolveCustomRoleProfile($user);
            $roleProfileMeta = null;

            if ($roleProfile) {
                $roleProfileMeta = [
                    'id' => $roleProfile->id,
                    'role_name' => $roleProfile->role_name,
                    'role_key' => $roleProfile->role_key,
                    'spatie_role_name' => $roleProfile->spatie_role_name,
                ];
            } elseif ($this->isInternallyCreatedStaff($user)) {
                $roleProfileMeta = $this->buildPermissionBasedRoleProfileMeta($user, $permissionNames);
            } else {
                return response()->json([
                    'message' => 'No custom role dashboard is configured for this account.',
                ], 404);
            }

            $trainingCenterId = $this->resolveTrainingCenterId($user);
            $trainingCenterName = $user->trainingCenter?->center_name
                ?? $user->trainingCenter?->name
                ?? $user->belongsToTrainingCenter?->center_name
                ?? $user->belongsToTrainingCenter?->name
                ?? 'Training Center';

            // Use direct user permissions for dynamic RBAC dashboards so saved checkbox selections
            // control visible/usable modules without inheriting unrelated role-wide permissions.

            $this->seedStarterNotificationsIfEmpty(
                $user,
                $roleProfileMeta,
                $permissionNames,
                $trainingCenterId,
                $trainingCenterName
            );

            $this->seedCheckoutReminderNotifications($user, $trainingCenterId);

            $notifications = Notification::where('user_id', $user->id)
                ->orderByDesc('created_at')
                ->limit(8)
                ->get()
                ->map(function (Notification $notification) {
                    return [
                        'id' => $notification->id,
                        'type' => $notification->type,
                        'title' => $notification->title,
                        'message' => $notification->message,
                        'data' => $notification->data,
                        'is_read' => (bool) $notification->is_read,
                        'created_at' => $notification->created_at,
                    ];
                })
                ->values();

            $unreadCount = Notification::where('user_id', $user->id)
                ->where('is_read', false)
                ->count();

            $accessModules = $this->buildAccessModules($permissionNames);
            $focusAreas = $this->buildFocusAreas($roleProfileMeta['role_name'], $permissionNames);

            return response()->json([
                'role_profile' => $roleProfileMeta,
                'training_center' => [
                    'id' => $trainingCenterId,
                    'name' => $trainingCenterName,
                ],
                'stats' => [
                    [
                        'key' => 'unread_notifications',
                        'label' => 'Unread Alerts',
                        'value' => $unreadCount,
                    ],
                    [
                        'key' => 'notifications',
                        'label' => 'Recent Notifications',
                        'value' => $notifications->count(),
                    ],
                    [
                        'key' => 'access_modules',
                        'label' => 'Access Areas',
                        'value' => count($accessModules),
                    ],
                    [
                        'key' => 'permissions',
                        'label' => 'Granted Permissions',
                        'value' => count($permissionNames),
                    ],
                ],
                'focus_areas' => $focusAreas,
                'access_modules' => $accessModules,
                'notifications' => $notifications,
                'permission_names' => $permissionNames,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to load custom role dashboard.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get all dashboard statistics
     */
    public function getStatistics(Request $request)
    {
        try {
            $user = Auth::user();
            
            // Load relationships if not already loaded
            if ($user->role === 'owner' && !$user->relationLoaded('trainingCenter')) {
                $user->load('trainingCenter');
            }
            if (!$user->relationLoaded('belongsToTrainingCenter')) {
                $user->load('belongsToTrainingCenter');
            }
            
            // Get training center ID
            $trainingCenterId = $user->training_center_id ?? 
                               $user->trainingCenter?->id ?? 
                               $user->belongsToTrainingCenter?->id;

            if (!$trainingCenterId) {
                return response()->json([
                    'totalMembers' => 0,
                    'totalMembersChange' => 0,
                    'activeToday' => 0,
                    'activeTodayChange' => 0,
                    'classesThisWeek' => 0,
                    'classesThisWeekChange' => 0,
                    'monthlyRevenue' => 0,
                    'monthlyRevenueChange' => 0,
                ]);
            }

            // Get current month and last month dates
            $currentMonthStart = Carbon::now()->startOfMonth();
            $currentMonthEnd = Carbon::now()->endOfMonth();
            $lastMonthStart = Carbon::now()->subMonth()->startOfMonth();
            $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth();

            // Get current week and last week dates
            $currentWeekStart = Carbon::now()->startOfWeek();
            $currentWeekEnd = Carbon::now()->endOfWeek();
            $lastWeekStart = Carbon::now()->subWeek()->startOfWeek();
            $lastWeekEnd = Carbon::now()->subWeek()->endOfWeek();

            // 1. TOTAL MEMBERS (Approved membership applications)
            $totalMembers = MembershipApplication::where('training_center_id', $trainingCenterId)
                ->where('status', 'approved')
                ->count();

            $totalMembersLastMonth = MembershipApplication::where('training_center_id', $trainingCenterId)
                ->where('status', 'approved')
                ->where('created_at', '<=', $lastMonthEnd)
                ->count();

            $totalMembersChange = $totalMembersLastMonth > 0 
                ? round((($totalMembers - $totalMembersLastMonth) / $totalMembersLastMonth) * 100, 1)
                : ($totalMembers > 0 ? 100 : 0);

            // 2. ACTIVE TODAY (New membership applications today)
            // Since there's no member attendance tracking yet, we'll count new members today
            $activeToday = MembershipApplication::where('training_center_id', $trainingCenterId)
                ->where('status', 'approved')
                ->whereDate('created_at', Carbon::today())
                ->count();

            // New members yesterday
            $activeYesterday = MembershipApplication::where('training_center_id', $trainingCenterId)
                ->where('status', 'approved')
                ->whereDate('created_at', Carbon::yesterday())
                ->count();

            $activeTodayChange = $activeYesterday > 0 
                ? round((($activeToday - $activeYesterday) / $activeYesterday) * 100, 1)
                : ($activeToday > 0 ? 100 : 0);

            // 3. CLASSES THIS WEEK
            $sessionsThisWeekQuery = TrainerSession::where('training_center_id', $trainingCenterId)
                ->whereBetween('start_at', [$currentWeekStart, $currentWeekEnd])
                ->with('trainer:id,first_name,last_name');

            $sessionsThisWeekList = $sessionsThisWeekQuery->get()->map(fn ($s) => [
                'id'           => $s->id,
                'class_name'   => $s->class_name,
                'status'       => $s->status,
                'start_at'     => $s->start_at,
                'end_at'       => $s->end_at,
                'max_capacity' => $s->max_capacity,
                'trainer_name' => $s->trainer
                    ? trim(($s->trainer->first_name ?? '') . ' ' . ($s->trainer->last_name ?? ''))
                    : null,
            ])->values()->toArray();

            $classesThisWeek = count($sessionsThisWeekList);

            $classesLastWeek = TrainerSession::where('training_center_id', $trainingCenterId)
                ->whereBetween('start_at', [$lastWeekStart, $lastWeekEnd])
                ->count();

            $classesThisWeekChange = $classesLastWeek > 0 
                ? round((($classesThisWeek - $classesLastWeek) / $classesLastWeek) * 100, 1)
                : ($classesThisWeek > 0 ? 100 : 0);

            // 4. MONTHLY REVENUE (Current month from paid membership payments)
            $paidStatuses = ['remitted_to_finance', 'received_by_finance', 'approved'];

            $monthlyRevenue = MembershipPayment::whereHas('application', function ($query) use ($trainingCenterId) {
                    $query->where('training_center_id', $trainingCenterId);
                })
                ->whereIn('status', $paidStatuses)
                ->where(function ($query) use ($currentMonthStart, $currentMonthEnd) {
                    $query->whereBetween('payment_date', [$currentMonthStart, $currentMonthEnd])
                        ->orWhere(function ($fallbackQuery) use ($currentMonthStart, $currentMonthEnd) {
                            $fallbackQuery->whereNull('payment_date')
                                ->whereBetween('created_at', [$currentMonthStart, $currentMonthEnd]);
                        });
                })
                ->sum('amount');

            $monthlyRevenueLastMonth = MembershipPayment::whereHas('application', function ($query) use ($trainingCenterId) {
                    $query->where('training_center_id', $trainingCenterId);
                })
                ->whereIn('status', $paidStatuses)
                ->where(function ($query) use ($lastMonthStart, $lastMonthEnd) {
                    $query->whereBetween('payment_date', [$lastMonthStart, $lastMonthEnd])
                        ->orWhere(function ($fallbackQuery) use ($lastMonthStart, $lastMonthEnd) {
                            $fallbackQuery->whereNull('payment_date')
                                ->whereBetween('created_at', [$lastMonthStart, $lastMonthEnd]);
                        });
                })
                ->sum('amount');

            $monthlyRevenueChange = $monthlyRevenueLastMonth > 0 
                ? round((($monthlyRevenue - $monthlyRevenueLastMonth) / $monthlyRevenueLastMonth) * 100, 1)
                : ($monthlyRevenue > 0 ? 100 : 0);

            // 5. WEEKLY ATTENDANCE DATA (Last 7 days) - member attendance check-ins
            $weeklyAttendance = [];
            $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
            
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                $dayName = $days[$date->dayOfWeek === 0 ? 6 : $date->dayOfWeek - 1]; // Adjust for Monday start
                
                $count = TrainerSessionBooking::where('training_center_id', $trainingCenterId)
                    ->whereNotNull('check_in_at')
                    ->whereDate('check_in_at', $date)
                    ->whereHas('member', function ($query) {
                        $query->where('role', 'member');
                    })
                    ->distinct('member_id')
                    ->count('member_id');
                
                $weeklyAttendance[] = [
                    'day' => $dayName,
                    'count' => $count
                ];
            }

            // 6. MONTHLY REVENUE TREND (Last 6 months)
            $revenueMonthly = [];
            for ($i = 5; $i >= 0; $i--) {
                $monthStart = Carbon::now()->subMonths($i)->startOfMonth();
                $monthEnd = Carbon::now()->subMonths($i)->endOfMonth();
                $monthName = $monthStart->format('M');
                
                $amount = MembershipPayment::whereHas('application', function ($query) use ($trainingCenterId) {
                        $query->where('training_center_id', $trainingCenterId);
                    })
                    ->whereIn('status', $paidStatuses)
                    ->where(function ($query) use ($monthStart, $monthEnd) {
                        $query->whereBetween('payment_date', [$monthStart, $monthEnd])
                            ->orWhere(function ($fallbackQuery) use ($monthStart, $monthEnd) {
                                $fallbackQuery->whereNull('payment_date')
                                    ->whereBetween('created_at', [$monthStart, $monthEnd]);
                            });
                    })
                    ->sum('amount');
                
                $revenueMonthly[] = [
                    'month' => $monthName,
                    'amount' => (float) $amount
                ];
            }

            // 7. MEMBERS BY MEMBERSHIP FEE TIER
            $membersByFee = DB::table('membership_applications')
                ->join('membership_fees', 'membership_applications.membership_fee_id', '=', 'membership_fees.id')
                ->where('membership_applications.training_center_id', $trainingCenterId)
                ->where('membership_applications.status', 'approved')
                ->whereNotNull('membership_applications.membership_fee_id')
                ->select('membership_fees.membership_type', DB::raw('count(*) as total'))
                ->groupBy('membership_fees.membership_type')
                ->get()
                ->map(fn($item) => ['label' => $item->membership_type, 'count' => (int) $item->total])
                ->values()
                ->toArray();

            // Return all data
            return response()->json([
                'totalMembers' => $totalMembers,
                'totalMembersChange' => $totalMembersChange,
                'activeToday' => $activeToday,
                'activeTodayChange' => $activeTodayChange,
                'classesThisWeek' => $classesThisWeek,
                'classesThisWeekChange' => $classesThisWeekChange,
                'sessionsThisWeek' => $sessionsThisWeekList,
                'monthlyRevenue' => (float) $monthlyRevenue,
                'monthlyRevenueChange' => $monthlyRevenueChange,
                'weeklyAttendance' => $weeklyAttendance,
                'revenueMonthly' => $revenueMonthly,
                'membersByFee' => $membersByFee,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to fetch dashboard statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function resolveTrainingCenterId($user): ?int
    {
        return $user->training_center_id
            ?? $user->trainingCenter?->id
            ?? $user->belongsToTrainingCenter?->id
            ?? null;
    }

    private function resolveCustomRoleProfile($user): ?TrainingCenterRoleProfile
    {
        $trainingCenterId = $this->resolveTrainingCenterId($user);
        if (!$trainingCenterId) {
            return null;
        }

        $assignedRoleNames = method_exists($user, 'getRoleNames')
            ? $user->getRoleNames()->map(fn ($roleName) => strtolower((string) $roleName))->toArray()
            : [];

        if (count($assignedRoleNames) === 0) {
            return null;
        }

        return TrainingCenterRoleProfile::where('training_center_id', $trainingCenterId)
            ->where(function ($query) use ($assignedRoleNames) {
                $query->whereIn('spatie_role_name', $assignedRoleNames);
            })
            ->orderBy('role_name')
            ->first();
    }

    private function buildPermissionBasedRoleProfileMeta($user, array $permissionNames): array
    {
        $assignedRoleNames = method_exists($user, 'getRoleNames')
            ? $user->getRoleNames()
                ->map(fn ($roleName) => strtolower(trim((string) $roleName)))
                ->filter(fn ($roleName) => $roleName !== '' && !in_array($roleName, ['admin', 'owner', 'member'], true))
                ->values()
                ->toArray()
            : [];

        if (count($assignedRoleNames) > 0) {
            $roleKey = preg_replace('/[\s-]+/', '_', $assignedRoleNames[0]);

            return [
                'id' => null,
                'role_name' => $this->formatRoleName($roleKey),
                'role_key' => $roleKey,
                'spatie_role_name' => $assignedRoleNames[0],
            ];
        }

        $moduleScores = [];
        foreach ($permissionNames as $permissionName) {
            $normalized = strtolower(trim((string) $permissionName));
            if (!preg_match('/^(.*)_(view|manage|approve_reject|full_access)$/', $normalized, $matches)) {
                continue;
            }

            $moduleKey = $matches[1];
            $moduleScores[$moduleKey] = ($moduleScores[$moduleKey] ?? 0) + 1;
        }

        if (count($moduleScores) > 0) {
            arsort($moduleScores);
            $moduleKey = (string) array_key_first($moduleScores);

            return [
                'id' => null,
                'role_name' => $this->formatRoleName($moduleKey),
                'role_key' => $moduleKey,
                'spatie_role_name' => null,
            ];
        }

        return [
            'id' => null,
            'role_name' => 'Staff',
            'role_key' => 'staff',
            'spatie_role_name' => null,
        ];
    }

    private function buildAccessModules(array $permissionNames): array
    {
        $modules = [];

        foreach ($permissionNames as $permissionName) {
            $normalized = strtolower((string) $permissionName);
            if (!preg_match('/^(.*)_(view|manage|approve_reject|full_access)$/', $normalized, $matches)) {
                continue;
            }

            $moduleKey = $matches[1];
            $action = $matches[2];

            if (!isset($modules[$moduleKey])) {
                $modules[$moduleKey] = [
                    'key' => $moduleKey,
                    'label' => $this->formatModuleLabel($moduleKey),
                    'actions' => [],
                    'permission_count' => 0,
                ];
            }

            $modules[$moduleKey]['actions'][$action] = true;
            $modules[$moduleKey]['permission_count']++;
        }

        $payload = array_values(array_map(function (array $module) {
            return [
                'key' => $module['key'],
                'label' => $module['label'],
                'permission_count' => $module['permission_count'],
                'actions' => array_keys(array_filter($module['actions'])),
            ];
        }, $modules));

        usort($payload, fn ($left, $right) => strcmp($left['label'], $right['label']));

        return $payload;
    }

    private function buildFocusAreas(string $roleName, array $permissionNames): array
    {
        $normalizedRole = strtolower($roleName);
        $focusAreas = [];

        if (preg_match('/janitor|clean|housekeep|maintenance/', $normalizedRole)) {
            $focusAreas[] = [
                'title' => 'Cleaning Checklist',
                'description' => 'Track opening, mid-day, and closing cleaning priorities across the facility.',
            ];
            $focusAreas[] = [
                'title' => 'Supply Monitoring',
                'description' => 'Watch restroom, mat, and sanitizing supply levels before they run low.',
            ];
            $focusAreas[] = [
                'title' => 'Facility Readiness',
                'description' => 'Keep training floors, lockers, and shared areas ready for the next class block.',
            ];
        } elseif (preg_match('/security|guard/', $normalizedRole)) {
            $focusAreas[] = [
                'title' => 'Opening and Closing Checks',
                'description' => 'Monitor entry points, equipment areas, and daily lockup reminders.',
            ];
            $focusAreas[] = [
                'title' => 'Incident Awareness',
                'description' => 'Review unusual activity, incident notes, and follow-up alerts from the center.',
            ];
        } elseif (preg_match('/frontdesk|reception|receptionist/', $normalizedRole)) {
            $focusAreas[] = [
                'title' => 'Member Queue',
                'description' => 'Handle walk-ins, membership concerns, and front desk requests quickly throughout the day.',
            ];
            $focusAreas[] = [
                'title' => 'Payment Follow-up',
                'description' => 'Track pending membership payments and make sure receipts or remittances move to the next step.',
            ];
            $focusAreas[] = [
                'title' => 'Announcements Desk',
                'description' => 'Keep member-facing updates clear so schedule changes and notices are seen immediately.',
            ];
        } elseif (preg_match('/finance|cashier|account/', $normalizedRole)) {
            $focusAreas[] = [
                'title' => 'Collections Review',
                'description' => 'Monitor remittances, confirm received payments, and clear pending finance items on time.',
            ];
            $focusAreas[] = [
                'title' => 'Payroll Control',
                'description' => 'Review payroll approval queues carefully before forwarding or releasing any payment decisions.',
            ];
            $focusAreas[] = [
                'title' => 'Fee Accuracy',
                'description' => 'Keep membership fee schedules accurate so front desk and member pricing stay aligned.',
            ];
        } elseif (preg_match('/hr|human resource|staff accounts|recruit/', $normalizedRole)) {
            $focusAreas[] = [
                'title' => 'Staff Coordination',
                'description' => 'Review staff records, new account needs, and role assignments that support daily operations.',
            ];
            $focusAreas[] = [
                'title' => 'Leave Workflow',
                'description' => 'Keep leave requests moving by checking balances, decision notes, and approval timing.',
            ];
            $focusAreas[] = [
                'title' => 'Payroll Readiness',
                'description' => 'Make sure payroll inputs and approval steps are complete before they move downstream.',
            ];
        } elseif (preg_match('/manager|supervisor/', $normalizedRole)) {
            $focusAreas[] = [
                'title' => 'Operations Overview',
                'description' => 'Watch cross-team priorities and resolve blockers that affect front desk, staff, or finance flow.',
            ];
            $focusAreas[] = [
                'title' => 'Staff Access Review',
                'description' => 'Keep role assignments and permission coverage aligned with the work each account actually needs.',
            ];
            $focusAreas[] = [
                'title' => 'Center Setup',
                'description' => 'Make sure the center profile, services offered, pricing, and location stay complete and accurate.',
            ];
        } elseif (preg_match('/coach|trainer/', $normalizedRole)) {
            $focusAreas[] = [
                'title' => 'Session Preparation',
                'description' => 'Review the next classes, equipment setup, and attendance expectations.',
            ];
            $focusAreas[] = [
                'title' => 'Member Readiness',
                'description' => 'Track participant notes and stay ready for schedule changes or late arrivals.',
            ];
            $focusAreas[] = [
                'title' => 'Training Requests',
                'description' => 'Respond to class and sparring requests quickly so members can lock in their schedules.',
            ];
        }

        foreach ($this->buildAccessModules($permissionNames) as $module) {
            if (count($focusAreas) >= 4) {
                break;
            }

            if (in_array($module['key'], ['attendance', 'calendar_holidays'], true)) {
                continue;
            }

            $focusAreas[] = [
                'title' => $module['label'],
                'description' => 'Keep this work area current based on the access assigned to your role and daily responsibilities.',
            ];
        }

        if (count($focusAreas) === 0) {
            $focusAreas[] = [
                'title' => 'Daily Priorities',
                'description' => 'Check your notifications and work queue for role-specific assignments from the training center.',
            ];
        }

        return array_slice($focusAreas, 0, 4);
    }

    private function seedStarterNotificationsIfEmpty($user, array $roleProfile, array $permissionNames, ?int $trainingCenterId, string $trainingCenterName): void
    {
        $existingCount = Notification::where('user_id', $user->id)->count();
        if ($existingCount > 0) {
            return;
        }

        $roleName = (string) ($roleProfile['role_name'] ?? 'Staff');
        $normalizedRole = strtolower($roleName);
        $templates = [
            [
                'title' => 'Welcome to your dashboard',
                'message' => sprintf('Your %s dashboard for %s is ready. Review your priorities before starting work.', $roleName, $trainingCenterName),
            ],
        ];

        if (preg_match('/janitor|clean|housekeep|maintenance/', $normalizedRole)) {
            $templates[] = [
                'title' => 'Opening cleaning round',
                'message' => 'Check mats, restrooms, lobby surfaces, and trash points before the first training block starts.',
            ];
            $templates[] = [
                'title' => 'Restock supplies',
                'message' => 'Review sanitizer, tissue, soap, and floor-cleaning materials for the day.',
            ];
        } elseif (preg_match('/security|guard/', $normalizedRole)) {
            $templates[] = [
                'title' => 'Security sweep',
                'message' => 'Inspect entry points, storage areas, and after-hours access notes assigned to your shift.',
            ];
            $templates[] = [
                'title' => 'Incident watch',
                'message' => 'Stay alert for facility incidents and escalate unusual activity through the proper channel.',
            ];
        } elseif (preg_match('/coach|trainer/', $normalizedRole)) {
            $templates[] = [
                'title' => 'Class preparation',
                'message' => 'Review equipment setup, roster expectations, and class readiness for your assigned sessions.',
            ];
            $templates[] = [
                'title' => 'Attendance follow-up',
                'message' => 'Monitor attendance updates and member readiness notes before the next session.',
            ];
        } else {
            $primaryModule = $this->buildAccessModules($permissionNames)[0]['label'] ?? 'assigned areas';
            $templates[] = [
                'title' => 'Check assigned work areas',
                'message' => sprintf('Review notifications and current tasks for %s so you can start the day with the right priorities.', $primaryModule),
            ];
            $templates[] = [
                'title' => 'Stay updated',
                'message' => 'New reminders and task alerts from the training center will appear here automatically.',
            ];
        }

        foreach ($templates as $template) {
            Notification::create([
                'user_id' => $user->id,
                'training_center_id' => $trainingCenterId,
                'type' => 'custom_role_dashboard',
                'title' => $template['title'],
                'message' => $template['message'],
                'data' => [
                    'role_name' => $roleName,
                    'role_key' => (string) ($roleProfile['role_key'] ?? 'employee'),
                ],
                'is_read' => false,
            ]);
        }
    }

    private function seedCheckoutReminderNotifications($user, ?int $trainingCenterId): void
    {
        if (!$trainingCenterId || empty($user?->id)) {
            return;
        }

        $now = Carbon::now('Asia/Manila');

        $hrEmployee = HrEmployee::query()
            ->whereRaw('LOWER(email) = ?', [strtolower(trim((string) $user->email))])
            ->where('training_center_id', $trainingCenterId)
            ->orderBy('id')
            ->first();

        if ($hrEmployee) {
            $activeAttendance = HrAttendance::query()
                ->where('employee_id', $hrEmployee->id)
                ->whereNull('check_out')
                ->orderBy('date', 'desc')
                ->orderBy('check_in', 'desc')
                ->first();

            if ($activeAttendance) {
                $attendanceDate = Carbon::parse($activeAttendance->date, 'Asia/Manila');
                $shiftReminderDueAt = $attendanceDate->copy()->setTime(16, 0, 0);

                if ($now->greaterThanOrEqualTo($shiftReminderDueAt)) {
                    $attendanceMessage = sprintf(
                        'You forgot to check out for your %s day shift (8:00 AM - 4:00 PM). Please check out now.',
                        $attendanceDate->format('F j, Y')
                    );

                    $attendanceReminderExists = Notification::query()
                        ->where('user_id', $user->id)
                        ->where('type', 'attendance_checkout_reminder')
                        ->where('is_read', false)
                        ->where('message', $attendanceMessage)
                        ->exists();

                    if (!$attendanceReminderExists) {
                        Notification::create([
                            'user_id' => $user->id,
                            'training_center_id' => $trainingCenterId,
                            'type' => 'attendance_checkout_reminder',
                            'title' => 'Checkout reminder',
                            'message' => $attendanceMessage,
                            'data' => [
                                'attendance_id' => $activeAttendance->id,
                                'attendance_date' => $attendanceDate->toDateString(),
                                'shift_start' => '08:00:00',
                                'shift_end' => '16:00:00',
                            ],
                            'is_read' => false,
                        ]);
                    }
                }
            }
        }

        $openSessionAttendances = TrainerSessionAttendance::query()
            ->with(['session'])
            ->where('trainer_id', $user->id)
            ->whereNull('check_out')
            ->whereNotNull('check_in')
            ->orderByDesc('id')
            ->limit(25)
            ->get();

        foreach ($openSessionAttendances as $sessionAttendance) {
            $session = $sessionAttendance->session;
            if (!$session) {
                continue;
            }

            if ((int) ($session->training_center_id ?? 0) !== (int) $trainingCenterId) {
                continue;
            }

            $sessionEnd = Carbon::parse($session->end_at, 'Asia/Manila');
            $sessionReminderDueAt = $sessionEnd->copy()->addMinutes(10);

            if ($now->lessThan($sessionReminderDueAt)) {
                continue;
            }

            $sessionLabel = $session->class_name
                ?: $session->title
                ?: $session->name
                ?: 'training session';

            $sessionMessage = sprintf(
                'You have not checked out from "%s" (%s) yet. Please check out now.',
                $sessionLabel,
                $sessionEnd->format('F j, Y g:i A')
            );

            $sessionReminderExists = Notification::query()
                ->where('user_id', $user->id)
                ->where('type', 'session_checkout_reminder')
                ->where('is_read', false)
                ->where('message', $sessionMessage)
                ->exists();

            if ($sessionReminderExists) {
                continue;
            }

            Notification::create([
                'user_id' => $user->id,
                'training_center_id' => $trainingCenterId,
                'type' => 'session_checkout_reminder',
                'title' => 'Session checkout reminder',
                'message' => $sessionMessage,
                'data' => [
                    'session_id' => $session->id,
                    'session_attendance_id' => $sessionAttendance->id,
                    'session_end_at' => $sessionEnd->toIso8601String(),
                    'reminder_due_at' => $sessionReminderDueAt->toIso8601String(),
                ],
                'is_read' => false,
            ]);
        }
    }

    private function isInternallyCreatedStaff($user): bool
    {
        $createdBy = (int) ($user->created_by_user_id ?? 0);
        if ($createdBy <= 0) {
            return false;
        }

        $assignedRoleNames = method_exists($user, 'getRoleNames')
            ? $user->getRoleNames()->map(fn ($roleName) => strtolower(trim((string) $roleName)))->toArray()
            : [];

        if (count($assignedRoleNames) === 0) {
            return true;
        }

        return !count(array_intersect($assignedRoleNames, ['admin', 'owner', 'member']));
    }

    private function formatRoleName(string $role): string
    {
        $value = trim((string) $role);
        if ($value === '') {
            return 'Staff';
        }

        return ucwords(str_replace('_', ' ', $value));
    }

    private function formatModuleLabel(string $moduleKey): string
    {
        return ucwords(str_replace('_', ' ', $moduleKey));
    }
}