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
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('activity_type'); // 'training_center_registered', 'member_verified', 'training_center_approved', etc.
            $table->string('description'); // Detailed description of the activity
            $table->unsignedBigInteger('user_id')->nullable(); // User who triggered the activity
            $table->string('subject_type')->nullable(); // 'TrainingCenter', 'User', 'Member', etc.
            $table->unsignedBigInteger('subject_id')->nullable(); // ID of the subject
            $table->json('data')->nullable(); // Additional metadata
            $table->timestamps();
            
            $table->index('activity_type');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
