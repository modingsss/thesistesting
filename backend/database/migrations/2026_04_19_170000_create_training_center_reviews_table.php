<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_center_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_center_id')->constrained('training_centers')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('membership_application_id')->nullable()->constrained('membership_applications')->nullOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('review');
            $table->boolean('is_visible')->default(true);
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->unique(['training_center_id', 'user_id']);
            $table->index(['training_center_id', 'is_visible']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_center_reviews');
    }
};
