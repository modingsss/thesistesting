<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trainer_session_attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('trainer_sessions')->onDelete('cascade');
            $table->foreignId('trainer_id')->constrained('users')->onDelete('cascade');
            $table->dateTime('check_in')->nullable();
            $table->dateTime('check_out')->nullable();
            $table->decimal('minutes_worked', 8, 2)->nullable();
            $table->timestamps();

            $table->unique(['session_id', 'trainer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trainer_session_attendance');
    }
};
