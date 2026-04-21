<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('training_centers', function (Blueprint $table) {
            $table->id();
            
            // Link to owner (user)
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');
            
            $table->string('center_name');
            
            // Business Location fields
            $table->string('city');
            $table->string('barangay');
            $table->string('floor_no')->nullable();
            $table->string('landmark')->nullable();
            $table->string('zip_code');
            
            // Contact info
            $table->string('contact_number')->nullable();
            $table->string('email')->nullable();
            
            // Approval workflow
            $table->enum('status', ['pending', 'approved', 'rejected'])
                ->default('pending');
            $table->text('rejection_reason')->nullable();
            
            // Verification tier and badge
            $table->enum('verification_tier', ['TIER_1', 'TIER_2'])->nullable();
            $table->enum('badge_type', ['VERIFIED_BUSINESS', 'LEGIT_GYM', 'PENDING_REVIEW'])->nullable();
            $table->boolean('has_official_permit')->default(false);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_centers');
    }
};