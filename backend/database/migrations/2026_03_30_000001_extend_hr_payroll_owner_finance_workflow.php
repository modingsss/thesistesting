<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('hr_payroll')) {
            return;
        }

        Schema::table('hr_payroll', function (Blueprint $table) {
            if (!Schema::hasColumn('hr_payroll', 'owner_approved_by')) {
                $table->foreignId('owner_approved_by')->nullable()->after('finance_approved_at')->constrained('users')->nullOnDelete();
            }

            if (!Schema::hasColumn('hr_payroll', 'owner_approved_at')) {
                $table->timestamp('owner_approved_at')->nullable()->after('owner_approved_by');
            }
        });

        DB::statement("ALTER TABLE `hr_payroll` MODIFY COLUMN `status` ENUM('pending','hr_approved','finance_approved','finance_rejected','owner_rejected','released') NOT NULL DEFAULT 'pending'");

        DB::table('hr_payroll')
            ->where('status', 'released')
            ->update([
                'owner_approved_at' => DB::raw('COALESCE(owner_approved_at, released_at, finance_approved_at, updated_at)'),
            ]);

        DB::table('hr_payroll')
            ->whereNotIn('status', ['pending', 'hr_approved', 'finance_approved', 'finance_rejected', 'owner_rejected', 'released'])
            ->update([
                'status' => 'pending',
            ]);
    }

    public function down(): void
    {
        if (!Schema::hasTable('hr_payroll')) {
            return;
        }

        DB::statement("ALTER TABLE `hr_payroll` MODIFY COLUMN `status` ENUM('pending','hr_approved','released') NOT NULL DEFAULT 'pending'");

        Schema::table('hr_payroll', function (Blueprint $table) {
            if (Schema::hasColumn('hr_payroll', 'owner_approved_at')) {
                $table->dropColumn('owner_approved_at');
            }

            if (Schema::hasColumn('hr_payroll', 'owner_approved_by')) {
                $table->dropConstrainedForeignId('owner_approved_by');
            }
        });
    }
};