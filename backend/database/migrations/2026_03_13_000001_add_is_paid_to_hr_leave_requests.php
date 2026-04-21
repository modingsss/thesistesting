<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hr_leave_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('hr_leave_requests', 'is_paid')) {
                $table->boolean('is_paid')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('hr_leave_requests', function (Blueprint $table) {
            if (Schema::hasColumn('hr_leave_requests', 'is_paid')) {
                $table->dropColumn('is_paid');
            }
        });
    }
};
