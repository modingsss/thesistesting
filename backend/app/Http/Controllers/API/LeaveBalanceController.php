<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\HrEmployee;
use App\Models\HrLeaveBalance;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LeaveBalanceController extends Controller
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
            $user             = $request->user();
            $trainingCenterId = $this->getTrainingCenterId($request);

            if (!$trainingCenterId) {
                return response()->json([], 200);
            }

            $year = (int) $request->get('year', now()->year);

            // HR / manager / owner requesting a SPECIFIC employee's balances
            if (($user->isHR() || $user->isManager() || $user->isOwner()) && $request->has('employee_id')) {
                $hrEmployee = HrEmployee::where('id', $request->get('employee_id'))
                    ->where('training_center_id', $trainingCenterId)
                    ->first();

                if (!$hrEmployee) {
                    return response()->json([], 200);
                }

                return response()->json(
                    $this->buildForEmployee($hrEmployee, $trainingCenterId, $year)
                );
            }

            // HR / manager / owner requesting ALL employees (must pass ?all=1 explicitly)
            if (($user->isHR() || $user->isManager() || $user->isOwner()) && $request->get('all') === '1') {
                return $this->allBalances($trainingCenterId, $year);
            }

            // All other cases: return the authenticated user's own balances
            $hrEmployee = HrEmployee::where('email', $user->email)
                ->where('training_center_id', $trainingCenterId)
                ->first();

            // Auto-create HrEmployee if it doesn't exist
            if (!$hrEmployee) {
                try {
                    $name = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) ?: ($user->name ?? 'Staff');
                    $hrEmployee = HrEmployee::create([
                        'training_center_id' => $trainingCenterId,
                        'email' => $user->email,
                        'name' => $name,
                        'status' => 'active',
                    ]);
                } catch (\Exception $e) {
                    // If auto-create fails, return empty balances
                    return response()->json([], 200);
                }
            }

            return response()->json(
                $this->buildForEmployee($hrEmployee, $trainingCenterId, $year)
            );
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    private function buildForEmployee(HrEmployee $employee, int $trainingCenterId, int $year): array
    {
        $sex = $this->resolveEmployeeSex($employee, $trainingCenterId);
        $balances = [];
        foreach (HrLeaveBalance::allTypesForSex($sex) as $type) {
            $balance = HrLeaveBalance::findOrCreateForYear($employee->id, $trainingCenterId, $type, $year);
            $balances[] = [
                'leave_type'         => $type,
                'label'              => HrLeaveBalance::getLabel($type),
                'entitled_days'      => (float) $balance->entitled_days,
                'used_days'          => (float) $balance->used_days,
                'remaining_days'     => (float) $balance->remaining_days,
                'is_paid_by_default' => $balance->remaining_days > 0,
            ];
        }
        return $balances;
    }

    private function resolveEmployeeSex(HrEmployee $employee, int $trainingCenterId): ?string
    {
        $user = User::where('training_center_id', $trainingCenterId)
            ->where('email', $employee->email)
            ->first();

        return $user?->sex ? strtolower((string) $user->sex) : null;
    }

    private function allBalances(int $trainingCenterId, int $year): JsonResponse
    {
        /** @var \Illuminate\Database\Eloquent\Collection<int, HrEmployee> $employees */
        $employees = HrEmployee::where('training_center_id', $trainingCenterId)
            ->where('status', 'active')
            ->get();

        $result = [];
        foreach ($employees as $employee) {
            /** @var HrEmployee $employee */
            $result[$employee->id] = $this->buildForEmployee($employee, $trainingCenterId, $year);
        }

        return response()->json($result);
    }
}
