<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add leave conversion pay column to hr_payroll
        Schema::table('hr_payroll', function (Blueprint $table) {
            $table->decimal('leave_conversion_pay', 12, 2)->default(0)->after('overtime_pay');
        });

        // Track which payroll record paid out a conversion
        Schema::table('hr_leave_conversions', function (Blueprint $table) {
            $table->unsignedBigInteger('paid_in_payroll_id')->nullable()->after('approved_at');
            $table->foreign('paid_in_payroll_id')
                ->references('id')->on('hr_payroll')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('hr_leave_conversions', function (Blueprint $table) {
            $table->dropForeign(['paid_in_payroll_id']);
            $table->dropColumn('paid_in_payroll_id');
        });

        Schema::table('hr_payroll', function (Blueprint $table) {
            $table->dropColumn('leave_conversion_pay');
        });
    }
};
