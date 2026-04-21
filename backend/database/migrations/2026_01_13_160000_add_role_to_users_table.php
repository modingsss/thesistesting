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
        Schema::table('users', function (Blueprint $table) {
            // Add role column with default 'owner'
            $table->enum('role', ['admin', 'owner', 'hr', 'employee'])
                  ->default('owner')
                  ->after('is_admin');
            
            // Add training_center_id for HR and Employee users
            $table->unsignedBigInteger('training_center_id')->nullable()->after('role');
            $table->foreign('training_center_id')
                  ->references('id')
                  ->on('training_centers')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['training_center_id']);
            $table->dropColumn(['role', 'training_center_id']);
        });
    }
};