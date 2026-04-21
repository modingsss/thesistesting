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
        Schema::create('training_center_role_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_center_id')->constrained('training_centers')->cascadeOnDelete();
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('role_name');
            $table->string('role_key');
            $table->string('spatie_role_name');
            $table->timestamps();

            $table->unique(['training_center_id', 'role_key'], 'training_center_role_profiles_unique_key');
            $table->unique('spatie_role_name', 'training_center_role_profiles_unique_spatie');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training_center_role_profiles');
    }
};
