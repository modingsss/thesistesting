<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->dateTime('check_in')->nullable();  // Changed from time to dateTime for full timestamp
            $table->dateTime('check_out')->nullable();  // Changed from time to dateTime for full timestamp
            $table->enum('status', ['present', 'absent', 'late', 'half_day']);
            $table->decimal('hours_worked', 5, 2)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('marked_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            
            // Unique constraint: only one active (unchecked-out) attendance per user at a time
            // This allows night shift workers to have multiple attendances per calendar day
            $table->unique(['user_id', 'check_out'])->where('check_out', null);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};