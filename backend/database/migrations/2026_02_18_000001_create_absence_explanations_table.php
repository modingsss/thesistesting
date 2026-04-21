<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('absence_explanations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('attendance_id'); // reference to hr_attendance
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('training_center_id');
            $table->date('absence_date');
            $table->text('reason');
            $table->string('attachment_path')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->unsignedBigInteger('reviewed_by')->nullable(); // owner/manager who reviewed
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();
            $table->timestamps();

            $table->foreign('attendance_id')
                  ->references('id')
                  ->on('hr_attendance')
                  ->onDelete('cascade');

            $table->foreign('employee_id')
                  ->references('id')
                  ->on('hr_employees')
                  ->onDelete('cascade');

            $table->foreign('training_center_id')
                  ->references('id')
                  ->on('training_centers')
                  ->onDelete('cascade');

            $table->foreign('reviewed_by')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');

            $table->index(['employee_id', 'absence_date']);
            $table->index(['training_center_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absence_explanations');
    }
};
