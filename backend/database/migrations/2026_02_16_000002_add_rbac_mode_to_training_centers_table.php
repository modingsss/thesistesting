<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('training_centers', function (Blueprint $table) {
            if (!Schema::hasColumn('training_centers', 'rbac_mode')) {
                $table->enum('rbac_mode', ['owner_only', 'hr', 'manager'])
                    ->default('owner_only')
                    ->after('badge_type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('training_centers', function (Blueprint $table) {
            if (Schema::hasColumn('training_centers', 'rbac_mode')) {
                $table->dropColumn('rbac_mode');
            }
        });
    }
};
