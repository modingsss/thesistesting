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
        Schema::create('user_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Profile Settings
            $table->string('profile_photo')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            
            // Notification Preferences
            $table->boolean('email_notifications')->default(true);
            $table->boolean('push_notifications')->default(true);
            $table->boolean('sms_notifications')->default(false);
            $table->boolean('announcement_notifications')->default(true);
            $table->boolean('leave_notifications')->default(true);
            $table->boolean('payroll_notifications')->default(true);
            $table->boolean('session_reminders')->default(true);
            $table->integer('reminder_hours_before')->default(24);
            
            // Member-specific Settings
            $table->boolean('booking_reminders')->default(true);
            $table->integer('booking_reminder_hours')->default(24);
            $table->boolean('membership_expiry_reminders')->default(true);
            $table->integer('expiry_reminder_days')->default(7);
            $table->boolean('newsletter_subscription')->default(true);
            $table->enum('preferred_contact_method', ['email', 'sms', 'phone'])->default('email');
            $table->boolean('show_profile_to_trainers')->default(true);
            $table->foreignId('preferred_training_center_id')->nullable()->constrained('training_centers')->nullOnDelete();
            
            // Security Settings
            $table->boolean('two_factor_enabled')->default(false);
            $table->string('two_factor_secret')->nullable();
            $table->text('two_factor_recovery_codes')->nullable();
            
            // Display Preferences
            $table->string('timezone')->default('Asia/Manila');
            $table->string('date_format')->default('M d, Y');
            $table->string('time_format')->default('h:i A');
            $table->string('currency_format')->default('PHP');
            $table->enum('theme', ['light', 'dark', 'system'])->default('light');
            
            // Role-Specific Settings (JSON for flexibility)
            $table->json('role_settings')->nullable();
            
            $table->timestamps();
            
            $table->unique('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_settings');
    }
};
