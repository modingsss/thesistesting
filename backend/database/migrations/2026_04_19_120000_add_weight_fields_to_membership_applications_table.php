<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('membership_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('membership_applications', 'weight_kg')) {
                $table->decimal('weight_kg', 5, 2)->nullable()->after('home_address');
            }

            if (!Schema::hasColumn('membership_applications', 'combat_sport')) {
                $table->string('combat_sport', 50)->nullable()->after('weight_kg');
            }

            if (!Schema::hasColumn('membership_applications', 'weight_division_name')) {
                $table->string('weight_division_name', 120)->nullable()->after('combat_sport');
            }

            if (!Schema::hasColumn('membership_applications', 'weight_division_code')) {
                $table->string('weight_division_code', 120)->nullable()->after('weight_division_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('membership_applications', function (Blueprint $table) {
            if (Schema::hasColumn('membership_applications', 'weight_division_code')) {
                $table->dropColumn('weight_division_code');
            }

            if (Schema::hasColumn('membership_applications', 'weight_division_name')) {
                $table->dropColumn('weight_division_name');
            }

            if (Schema::hasColumn('membership_applications', 'combat_sport')) {
                $table->dropColumn('combat_sport');
            }

            if (Schema::hasColumn('membership_applications', 'weight_kg')) {
                $table->dropColumn('weight_kg');
            }
        });
    }
};
