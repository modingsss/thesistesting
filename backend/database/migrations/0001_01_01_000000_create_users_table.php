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
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Owner name split into first, middle, last
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');

            // Email with unique constraint
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();

            // OTP for registration confirmation
            $table->string('otp_code')->nullable();
            $table->timestamp('otp_expires_at')->nullable();

            // Verification + role
            $table->boolean('is_verified')->default(0);
            $table->boolean('is_admin')->default(0);
            // OR use: $table->enum('role', ['admin','trainer','member'])->default('member');

            // Password
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });


        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
