<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trainer_session_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('training_center_id')->constrained('training_centers')->cascadeOnDelete();
            $table->foreignId('trainer_id')->constrained('users')->cascadeOnDelete();
            $table->enum('request_type', ['class', 'sparring']);
            $table->enum('sparring_with', ['trainer', 'member'])->nullable();
            $table->foreignId('sparring_partner_member_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('preferred_date')->nullable();
            $table->time('preferred_start_time')->nullable();
            $table->time('preferred_end_time')->nullable();
            $table->text('goals')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('decision_note')->nullable();
            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();

            $table->index(['trainer_id', 'status']);
            $table->index(['member_id', 'status']);
            $table->index(['training_center_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trainer_session_requests');
    }
};
