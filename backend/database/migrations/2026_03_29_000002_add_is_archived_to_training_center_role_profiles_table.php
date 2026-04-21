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
        Schema::table('training_center_role_profiles', function (Blueprint $table) {
            $table->boolean('is_archived')->default(false)->after('spatie_role_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('training_center_role_profiles', function (Blueprint $table) {
            $table->dropColumn('is_archived');
        });
    }
};
