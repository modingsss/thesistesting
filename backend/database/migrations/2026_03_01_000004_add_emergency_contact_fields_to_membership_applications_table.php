<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('membership_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('membership_applications', 'emergency_contact_name')) {
                $table->string('emergency_contact_name')->nullable()->after('home_address');
            }

            if (!Schema::hasColumn('membership_applications', 'emergency_contact_number')) {
                $table->string('emergency_contact_number', 30)->nullable()->after('emergency_contact_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('membership_applications', function (Blueprint $table) {
            if (Schema::hasColumn('membership_applications', 'emergency_contact_number')) {
                $table->dropColumn('emergency_contact_number');
            }

            if (Schema::hasColumn('membership_applications', 'emergency_contact_name')) {
                $table->dropColumn('emergency_contact_name');
            }
        });
    }
};
