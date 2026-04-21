<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('membership_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('membership_applications', 'membership_fee_id')) {
                $table->foreignId('membership_fee_id')
                    ->nullable()
                    ->after('offer_id')
                    ->constrained('membership_fees')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('membership_applications', function (Blueprint $table) {
            if (Schema::hasColumn('membership_applications', 'membership_fee_id')) {
                $table->dropConstrainedForeignId('membership_fee_id');
            }
        });
    }
};
