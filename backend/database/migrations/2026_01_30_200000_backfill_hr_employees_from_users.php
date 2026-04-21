<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('hr_employees')) {
            return;
        }

        $now = now();

        $hrUsers = DB::table('users')
            ->where('role', 'hr')
            ->whereNotNull('training_center_id')
            ->whereNotIn('email', function ($query) {
                $query->select('email')->from('hr_employees');
            })
            ->get([
                'training_center_id',
                'first_name',
                'last_name',
                'email',
                'phone',
                'department',
                'position',
                'salary',
                'hire_date',
                'status',
            ]);

        if ($hrUsers->isEmpty()) {
            return;
        }

        $rows = $hrUsers->map(function ($user) use ($now) {
            $name = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));

            return [
                'training_center_id' => $user->training_center_id,
                'name' => $name !== '' ? $name : $user->email,
                'email' => $user->email,
                'phone' => $user->phone,
                'department' => $user->department,
                'position' => $user->position,
                'salary' => $user->salary ?? 0,
                'hire_date' => $user->hire_date,
                'status' => $user->status ?? 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        })->all();

        DB::table('hr_employees')->insert($rows);
    }

    public function down(): void
    {
        // No rollback needed.
    }
};
