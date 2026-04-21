<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trainer_session_bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('trainer_session_bookings', 'check_in_at')) {
                $table->timestamp('check_in_at')->nullable()->after('booked_at');
            }

            if (!Schema::hasColumn('trainer_session_bookings', 'check_out_at')) {
                $table->timestamp('check_out_at')->nullable()->after('check_in_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('trainer_session_bookings', function (Blueprint $table) {
            if (Schema::hasColumn('trainer_session_bookings', 'check_out_at')) {
                $table->dropColumn('check_out_at');
            }

            if (Schema::hasColumn('trainer_session_bookings', 'check_in_at')) {
                $table->dropColumn('check_in_at');
            }
        });
    }
};
