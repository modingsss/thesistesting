<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    /**
     * Get recent activities (for admin dashboard)
     */
    public function getRecentActivities(Request $request)
    {
        $limit = $request->query('limit', 10);
        
        $activities = Activity::orderBy('created_at', 'desc')
            ->with('user')
            ->limit($limit)
            ->get()
            ->map(function ($activity) {
                return [
                    'id' => $activity->id,
                    'type' => $activity->activity_type,
                    'description' => $activity->description,
                    'user_name' => $activity->user ? $activity->user->full_name : 'System',
                    'subject_type' => $activity->subject_type,
                    'subject_id' => $activity->subject_id,
                    'created_at' => $activity->created_at,
                    'time_ago' => $this->timeAgo($activity->created_at),
                    'icon_color' => $this->getActivityColor($activity->activity_type),
                ];
            });

        return response()->json($activities);
    }

    /**
     * Get activity count
     */
    public function getActivityCount(Request $request)
    {
        $since = $request->query('since'); // ISO 8601 datetime string
        
        $query = Activity::query();
        
        if ($since) {
            $query->where('created_at', '>', $since);
        }

        return response()->json([
            'count' => $query->count(),
        ]);
    }

    /**
     * Get time ago string (e.g., "2 hours ago")
     */
    private function timeAgo($date)
    {
        $now = now();
        $diff = abs($now->diffInSeconds($date));

        if ($diff < 60) {
            return 'just now';
        }
        if ($diff < 3600) {
            $mins = floor($diff / 60);
            return $mins . ' minute' . ($mins > 1 ? 's' : '') . ' ago';
        }
        if ($diff < 86400) {
            $hours = floor($diff / 3600);
            return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
        }
        if ($diff < 604800) {
            $days = floor($diff / 86400);
            return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
        }

        return $date->format('M d, Y');
    }

    /**
     * Get activity color based on type
     */
    private function getActivityColor($type)
    {
        $colors = [
            'training_center_registered' => 'red',
            'training_center_approved' => 'green',
            'training_center_rejected' => 'red',
            'member_registered' => 'blue',
            'member_verified' => 'green',
            'member_rejected' => 'red',
            'staff_account_created' => 'purple',
            'user_login' => 'blue',
            'user_logout' => 'gray',
        ];

        return $colors[$type] ?? 'gray';
    }
}
