<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('membership_payments', function (Blueprint $table) {
            if (!Schema::hasColumn('membership_payments', 'receipt_number')) {
                $table->string('receipt_number')->nullable()->after('finance_notes');
            }

            if (!Schema::hasColumn('membership_payments', 'paymongo_payment_reference')) {
                $table->string('paymongo_payment_reference')->nullable()->after('paymongo_checkout_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('membership_payments', function (Blueprint $table) {
            if (Schema::hasColumn('membership_payments', 'receipt_number')) {
                $table->dropColumn('receipt_number');
            }
            if (Schema::hasColumn('membership_payments', 'paymongo_payment_reference')) {
                $table->dropColumn('paymongo_payment_reference');
            }
        });
    }
};
