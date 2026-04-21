<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_statutory_rates', function (Blueprint $table) {
            $table->id();
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->boolean('is_active')->default(true);

            $table->decimal('sss_employee_rate', 6, 4)->default(0.0500);
            $table->decimal('sss_msc_step', 10, 2)->default(500);
            $table->decimal('sss_msc_floor', 10, 2)->default(5000);
            $table->decimal('sss_msc_ceiling', 10, 2)->default(35000);

            $table->decimal('philhealth_total_rate', 6, 4)->default(0.0500);
            $table->decimal('philhealth_employee_share_rate', 6, 4)->default(0.0250);
            $table->decimal('philhealth_salary_floor', 10, 2)->default(10000);
            $table->decimal('philhealth_salary_ceiling', 10, 2)->default(100000);

            $table->decimal('pagibig_employee_rate_low', 6, 4)->default(0.0100);
            $table->decimal('pagibig_employee_rate_high', 6, 4)->default(0.0200);
            $table->decimal('pagibig_salary_threshold', 10, 2)->default(1500);
            $table->decimal('pagibig_salary_cap', 10, 2)->default(5000);

            $table->json('train_tax_brackets');
            $table->string('notes')->nullable();
            $table->timestamps();

            $table->index(['is_active', 'effective_from', 'effective_to'], 'payroll_rates_effectivity_idx');
        });

        DB::table('payroll_statutory_rates')->insert([
            'effective_from' => '2025-01-01',
            'effective_to' => null,
            'is_active' => true,
            'sss_employee_rate' => 0.0500,
            'sss_msc_step' => 500,
            'sss_msc_floor' => 5000,
            'sss_msc_ceiling' => 35000,
            'philhealth_total_rate' => 0.0500,
            'philhealth_employee_share_rate' => 0.0250,
            'philhealth_salary_floor' => 10000,
            'philhealth_salary_ceiling' => 100000,
            'pagibig_employee_rate_low' => 0.0100,
            'pagibig_employee_rate_high' => 0.0200,
            'pagibig_salary_threshold' => 1500,
            'pagibig_salary_cap' => 5000,
            'train_tax_brackets' => json_encode([
                ['min' => 0, 'max' => 250000, 'base' => 0, 'rate' => 0],
                ['min' => 250000, 'max' => 400000, 'base' => 0, 'rate' => 0.15],
                ['min' => 400000, 'max' => 800000, 'base' => 22500, 'rate' => 0.20],
                ['min' => 800000, 'max' => 2000000, 'base' => 102500, 'rate' => 0.25],
                ['min' => 2000000, 'max' => 8000000, 'base' => 402500, 'rate' => 0.30],
                ['min' => 8000000, 'max' => null, 'base' => 2202500, 'rate' => 0.35],
            ]),
            'notes' => 'Default PH statutory rates (effective 2025-01-01).',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_statutory_rates');
    }
};
