<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hr_leave_conversions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('training_center_id');
            $table->foreignId('employee_id')->constrained('hr_employees')->onDelete('cascade');
            $table->string('leave_type', 50);        // vacation_leave, sick_leave, service_incentive_leave
            $table->decimal('days_requested', 6, 1);
            $table->decimal('daily_rate', 12, 2)->default(0);   // monthly_salary / 26
            $table->decimal('total_amount', 12, 2)->default(0); // daily_rate * days_requested
            $table->enum('status', ['pending', 'approved', 'rejected', 'cancelled'])->default('pending');
            $table->text('reason')->nullable();
            $table->text('decision_note')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable(); // FK to users
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->foreign('training_center_id')
                ->references('id')->on('training_centers')->onDelete('cascade');

            $table->foreign('approved_by')
                ->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_leave_conversions');
    }
};
