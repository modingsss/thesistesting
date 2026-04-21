<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trainer_session_attendance', function (Blueprint $table) {
            if (!Schema::hasColumn('trainer_session_attendance', 'training_center_id')) {
                $table->unsignedBigInteger('training_center_id')->nullable()->after('trainer_id');
            }
            if (!Schema::hasColumn('trainer_session_attendance', 'trainer_name')) {
                $table->string('trainer_name')->nullable()->after('training_center_id');
            }
        });

        if (Schema::hasColumn('trainer_session_attendance', 'training_center_id')) {
            DB::statement('UPDATE trainer_session_attendance a JOIN trainer_sessions s ON s.id = a.session_id SET a.training_center_id = s.training_center_id');
        }
        if (Schema::hasColumn('trainer_session_attendance', 'trainer_name')) {
            DB::statement('UPDATE trainer_session_attendance a JOIN users u ON u.id = a.trainer_id SET a.trainer_name = TRIM(CONCAT(COALESCE(u.first_name, ""), " ", COALESCE(u.last_name, "")))');
        }
    }

    public function down(): void
    {
        Schema::table('trainer_session_attendance', function (Blueprint $table) {
            if (Schema::hasColumn('trainer_session_attendance', 'training_center_id')) {
                $table->dropColumn('training_center_id');
            }
            if (Schema::hasColumn('trainer_session_attendance', 'trainer_name')) {
                $table->dropColumn('trainer_name');
            }
        });
    }
};
