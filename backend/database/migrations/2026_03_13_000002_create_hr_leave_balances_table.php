<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hr_leave_balances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('training_center_id');
            $table->foreignId('employee_id')->constrained('hr_employees')->onDelete('cascade');
            $table->unsignedSmallInteger('year');
            $table->string('leave_type', 50);
            $table->decimal('entitled_days', 6, 1);
            $table->decimal('used_days', 6, 1)->default(0);
            $table->timestamps();

            $table->foreign('training_center_id')
                ->references('id')->on('training_centers')->onDelete('cascade');

            $table->unique(['employee_id', 'year', 'leave_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_leave_balances');
    }
};
