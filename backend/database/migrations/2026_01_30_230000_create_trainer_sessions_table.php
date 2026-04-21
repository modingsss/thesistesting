<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trainer_sessions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('training_center_id');
            $table->foreignId('trainer_id')->constrained('users')->onDelete('cascade');
            $table->enum('type', ['class', 'coaching']);
            $table->dateTime('start_at');
            $table->dateTime('end_at');
            $table->enum('status', ['scheduled', 'completed', 'cancelled'])->default('scheduled');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->index(['trainer_id', 'start_at']);
            $table->foreign('training_center_id')->references('id')->on('training_centers')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trainer_sessions');
    }
};
