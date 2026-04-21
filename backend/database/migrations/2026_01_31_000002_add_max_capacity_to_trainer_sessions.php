<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trainer_sessions', function (Blueprint $table) {
            if (!Schema::hasColumn('trainer_sessions', 'max_capacity')) {
                $table->unsignedInteger('max_capacity')->nullable()->after('end_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('trainer_sessions', function (Blueprint $table) {
            if (Schema::hasColumn('trainer_sessions', 'max_capacity')) {
                $table->dropColumn('max_capacity');
            }
        });
    }
};
