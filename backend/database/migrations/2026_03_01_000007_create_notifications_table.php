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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // recipient
            $table->unsignedBigInteger('training_center_id');
            $table->string('type'); // announcement, membership_application, payment, etc.
            $table->string('title');
            $table->text('message');
            $table->json('data')->nullable(); // additional data like announcement_id, etc.
            $table->boolean('is_read')->default(false);
            $table->timestamps();

            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');

            $table->foreign('training_center_id')
                  ->references('id')
                  ->on('training_centers')
                  ->onDelete('cascade');

            $table->index(['user_id', 'is_read']);
            $table->index('training_center_id');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
