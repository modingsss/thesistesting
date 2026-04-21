<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('membership_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('training_center_id')->constrained()->onDelete('cascade');
            $table->foreignId('offer_id')->nullable()->constrained('training_center_offers')->nullOnDelete();

            $table->enum('status', ['draft', 'pending_payment', 'pending_approval', 'approved', 'rejected'])
                ->default('pending_payment');
            $table->text('rejection_reason')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();

            $table->unsignedInteger('risk_score')->default(0);
            $table->enum('risk_level', ['low', 'moderate', 'high'])->default('low');

            $table->string('home_address');
            $table->string('emergency_contact_relationship');

            $table->string('training_program')->nullable();
            $table->string('training_level')->nullable();
            $table->boolean('has_experience')->default(false);
            $table->unsignedInteger('years_experience')->nullable();
            $table->string('preferred_schedule')->nullable();
            $table->text('fitness_goals')->nullable();

            $table->string('medical_clearance_path')->nullable();
            $table->json('questionnaire')->nullable();
            $table->json('waivers')->nullable();
            $table->string('signature_name')->nullable();
            $table->date('signed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('membership_applications');
    }
};
