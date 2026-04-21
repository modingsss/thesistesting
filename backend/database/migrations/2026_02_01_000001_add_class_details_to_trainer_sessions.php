<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trainer_sessions', function (Blueprint $table) {
            if (!Schema::hasColumn('trainer_sessions', 'class_name')) {
                $table->string('class_name')->nullable()->after('type');
            }
            if (!Schema::hasColumn('trainer_sessions', 'class_level')) {
                $table->enum('class_level', ['beginner', 'intermediate', 'advanced'])->nullable()->after('class_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('trainer_sessions', function (Blueprint $table) {
            if (Schema::hasColumn('trainer_sessions', 'class_level')) {
                $table->dropColumn('class_level');
            }
            if (Schema::hasColumn('trainer_sessions', 'class_name')) {
                $table->dropColumn('class_name');
            }
        });
    }
};
