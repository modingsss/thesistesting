<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Get all emails from hr_employees table
        $hrEmployeeEmails = DB::table('hr_employees')
            ->distinct()
            ->pluck('email');

        // Update users with those emails to have 'employee' role
        if ($hrEmployeeEmails->count() > 0) {
            DB::table('users')
                ->whereIn('email', $hrEmployeeEmails)
                ->update(['role' => 'employee']);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No rollback needed - this just sets the correct roles
    }
};
