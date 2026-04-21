<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hr_payroll', function (Blueprint $table) {
            if (!Schema::hasColumn('hr_payroll', 'gross_pay')) {
                $table->decimal('gross_pay', 12, 2)->nullable()->after('basic_salary');
            }

            if (!Schema::hasColumn('hr_payroll', 'overtime_pay')) {
                $table->decimal('overtime_pay', 12, 2)->nullable()->after('gross_pay');
            }

            if (!Schema::hasColumn('hr_payroll', 'late_undertime_deduction')) {
                $table->decimal('late_undertime_deduction', 12, 2)->nullable()->after('overtime_pay');
            }

            if (!Schema::hasColumn('hr_payroll', 'sss')) {
                $table->decimal('sss', 12, 2)->nullable()->after('late_undertime_deduction');
            }

            if (!Schema::hasColumn('hr_payroll', 'philhealth')) {
                $table->decimal('philhealth', 12, 2)->nullable()->after('sss');
            }

            if (!Schema::hasColumn('hr_payroll', 'pagibig')) {
                $table->decimal('pagibig', 12, 2)->nullable()->after('philhealth');
            }

            if (!Schema::hasColumn('hr_payroll', 'withholding_tax')) {
                $table->decimal('withholding_tax', 12, 2)->nullable()->after('pagibig');
            }

            if (!Schema::hasColumn('hr_payroll', 'statutory_total')) {
                $table->decimal('statutory_total', 12, 2)->nullable()->after('withholding_tax');
            }
        });
    }

    public function down(): void
    {
        Schema::table('hr_payroll', function (Blueprint $table) {
            $columns = [
                'gross_pay',
                'overtime_pay',
                'late_undertime_deduction',
                'sss',
                'philhealth',
                'pagibig',
                'withholding_tax',
                'statutory_total',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('hr_payroll', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
