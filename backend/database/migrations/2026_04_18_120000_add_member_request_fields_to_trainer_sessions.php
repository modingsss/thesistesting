<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trainer_sessions', function (Blueprint $table) {
            if (!Schema::hasColumn('trainer_sessions', 'trainer_session_request_id')) {
                $table->unsignedBigInteger('trainer_session_request_id')->nullable()->after('created_by');
                $table->index('trainer_session_request_id');
            }

            if (!Schema::hasColumn('trainer_sessions', 'requested_member_id')) {
                $table->unsignedBigInteger('requested_member_id')->nullable()->after('trainer_session_request_id');
                $table->index('requested_member_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('trainer_sessions', function (Blueprint $table) {
            if (Schema::hasColumn('trainer_sessions', 'requested_member_id')) {
                $table->dropIndex(['requested_member_id']);
                $table->dropColumn('requested_member_id');
            }

            if (Schema::hasColumn('trainer_sessions', 'trainer_session_request_id')) {
                $table->dropIndex(['trainer_session_request_id']);
                $table->dropColumn('trainer_session_request_id');
            }
        });
    }
};
