<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\HrEmployee;
use Illuminate\Http\Request;
use Carbon\Carbon;

class StaffSyncController extends Controller
{
    /**
     * =========================================
     * 🔄 SYNC STAFF TO HR EMPLOYEES TABLE
     * =========================================
     * This endpoint ensures all Finance, HR, Manager, and Frontdesk users
     * have corresponding HrEmployee records for attendance tracking
     */
    public function syncStaffToEmployees(Request $request)
    {
        if (!$request->user()->isOwner() && !$request->user()->canManageHR()) {
            return response()->json([
                'message' => 'Access denied. Only owners, HR, or managers can sync staff.',
            ], 403);
        }

        $trainingCenterId = $request->user()->isOwner()
            ? $request->user()->trainingCenter?->id
            : $request->user()->training_center_id;

        if (!$trainingCenterId) {
            return response()->json([
                'message' => 'Training center not found.',
            ], 400);
        }

        // Get all staff users for this training center (excludes owners, admins, and members)
        $staffUsers = User::where('training_center_id', $trainingCenterId)
            ->whereNotIn('role', ['owner', 'admin', 'member', 'member_applicant'])
            ->get();

        $synced = 0;
        $skipped = 0;

        foreach ($staffUsers as $staff) {
            // Check if HrEmployee record already exists
            $existing = HrEmployee::where('email', $staff->email)
                ->where('training_center_id', $trainingCenterId)
                ->first();

            if ($existing) {
                $skipped++;
                continue;
            }

            // Create HrEmployee record with proper hire date
            try {
                $hireDate = $staff->hire_date && $staff->hire_date !== '0000-00-00'
                    ? Carbon::parse($staff->hire_date)->toDateString() 
                    : Carbon::today()->toDateString();
            } catch (\Exception $e) {
                $hireDate = Carbon::today()->toDateString();
            }

            HrEmployee::create([
                'training_center_id' => $trainingCenterId,
                'email' => $staff->email,
                'name' => trim($staff->first_name . ' ' . ($staff->middle_name ? $staff->middle_name . ' ' : '') . $staff->last_name),
                'phone' => $staff->phone,
                'department' => $staff->department ?? ucfirst($staff->role),
                'position' => $staff->position ?? ucfirst($staff->role) . ' Staff',
                'salary' => $staff->salary ?? 0,
                'hire_date' => $hireDate,
                'status' => $staff->status ?? 'active',
            ]);

            $synced++;
        }

        return response()->json([
            'message' => 'Staff synchronization completed.',
            'synced' => $synced,
            'skipped' => $skipped,
            'total' => $staffUsers->count(),
        ], 200);
    }
}
