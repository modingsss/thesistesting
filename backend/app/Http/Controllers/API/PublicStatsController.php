<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\MembershipApplication;
use App\Models\TrainingCenter;
use App\Models\TrainerSession;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PublicStatsController extends Controller
{
    /**
     * Get public landing page statistics.
     * Cached for 10 minutes to avoid heavy queries on every page load.
     */
    public function index()
    {
        $stats = Cache::remember('public_landing_stats', 600, function () {
            $now = Carbon::now();

            // Active members (approved membership applications)
            $activeMembers = MembershipApplication::where('status', 'approved')->count();

            // New members this month
            $newMembersThisMonth = MembershipApplication::where('status', 'approved')
                ->where('approved_at', '>=', $now->copy()->startOfMonth())
                ->count();

            // Approved training centers
            $trainingCenters = TrainingCenter::where('status', 'approved')->count();

            // Weekly classes (sessions scheduled in the current week)
            $weekStart = $now->copy()->startOfWeek();
            $weekEnd = $now->copy()->endOfWeek();
            $weeklyClasses = TrainerSession::whereBetween('start_at', [$weekStart, $weekEnd])->count();

            // Retention rate: approved / (approved + rejected) — only among decided applications
            $totalDecided = MembershipApplication::whereIn('status', ['approved', 'rejected'])->count();
            $retentionRate = $totalDecided > 0
                ? round(($activeMembers / $totalDecided) * 100)
                : 0;

            // Weekly traffic by day (sessions per day of current week)
            $dailySessions = TrainerSession::whereBetween('start_at', [$weekStart, $weekEnd])
                ->select(DB::raw('DAYOFWEEK(start_at) as day_num'), DB::raw('COUNT(*) as total'))
                ->groupBy('day_num')
                ->pluck('total', 'day_num')
                ->toArray();

            // Map to Mon-Sun (MySQL DAYOFWEEK: 1=Sun,2=Mon,...,7=Sat)
            $dayMap = [2 => 'Mon', 3 => 'Tue', 4 => 'Wed', 5 => 'Thu', 6 => 'Fri', 7 => 'Sat', 1 => 'Sun'];
            $maxDaily = max(array_values($dailySessions) ?: [1]);
            $weeklyTraffic = [];
            foreach ($dayMap as $num => $label) {
                $count = $dailySessions[$num] ?? 0;
                $weeklyTraffic[] = [
                    'day' => $label,
                    'count' => $count,
                    'value' => $maxDaily > 0 ? round(($count / $maxDaily) * 100) : 0,
                ];
            }

            return [
                'activeMembers' => $activeMembers,
                'newMembersThisMonth' => $newMembersThisMonth,
                'trainingCenters' => $trainingCenters,
                'weeklyClasses' => $weeklyClasses,
                'retentionRate' => $retentionRate,
                'weeklyTraffic' => $weeklyTraffic,
            ];
        });

        return response()->json($stats);
    }
}
