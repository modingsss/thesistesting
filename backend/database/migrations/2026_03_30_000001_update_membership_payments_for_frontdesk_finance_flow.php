<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('membership_payments', function (Blueprint $table) {
            if (!Schema::hasColumn('membership_payments', 'member_proof_path')) {
                $table->string('member_proof_path')->nullable()->after('proof_path');
            }

            if (!Schema::hasColumn('membership_payments', 'channel')) {
                $table->string('channel', 50)->default('cash')->after('member_proof_path');
            }

            if (!Schema::hasColumn('membership_payments', 'frontdesk_received_by')) {
                $table->foreignId('frontdesk_received_by')->nullable()->after('payment_date')->constrained('users')->nullOnDelete();
            }

            if (!Schema::hasColumn('membership_payments', 'frontdesk_received_at')) {
                $table->timestamp('frontdesk_received_at')->nullable()->after('frontdesk_received_by');
            }

            if (!Schema::hasColumn('membership_payments', 'frontdesk_remitted_by')) {
                $table->foreignId('frontdesk_remitted_by')->nullable()->after('frontdesk_received_at')->constrained('users')->nullOnDelete();
            }

            if (!Schema::hasColumn('membership_payments', 'frontdesk_remitted_at')) {
                $table->timestamp('frontdesk_remitted_at')->nullable()->after('frontdesk_remitted_by');
            }

            if (!Schema::hasColumn('membership_payments', 'remittance_reference')) {
                $table->string('remittance_reference')->nullable()->after('frontdesk_remitted_at');
            }

            if (!Schema::hasColumn('membership_payments', 'remittance_notes')) {
                $table->text('remittance_notes')->nullable()->after('remittance_reference');
            }

            if (!Schema::hasColumn('membership_payments', 'finance_received_by')) {
                $table->foreignId('finance_received_by')->nullable()->after('remittance_notes')->constrained('users')->nullOnDelete();
            }

            if (!Schema::hasColumn('membership_payments', 'finance_received_at')) {
                $table->timestamp('finance_received_at')->nullable()->after('finance_received_by');
            }

            if (!Schema::hasColumn('membership_payments', 'finance_notes')) {
                $table->text('finance_notes')->nullable()->after('finance_received_at');
            }
        });

        DB::statement("ALTER TABLE membership_payments MODIFY proof_path VARCHAR(255) NULL");
        DB::statement("ALTER TABLE membership_payments MODIFY status ENUM('pending','approved','rejected','awaiting_frontdesk_payment','received_by_frontdesk','remitted_to_finance','received_by_finance') NOT NULL DEFAULT 'awaiting_frontdesk_payment'");

        DB::table('membership_payments')
            ->where('status', 'pending')
            ->update(['status' => 'awaiting_frontdesk_payment']);

        DB::table('membership_payments')
            ->where('status', 'approved')
            ->update(['status' => 'received_by_finance']);
    }

    public function down(): void
    {
        DB::table('membership_payments')
            ->whereIn('status', ['awaiting_frontdesk_payment', 'received_by_frontdesk', 'remitted_to_finance'])
            ->update(['status' => 'pending']);

        DB::table('membership_payments')
            ->where('status', 'received_by_finance')
            ->update(['status' => 'approved']);

        DB::statement("ALTER TABLE membership_payments MODIFY status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending'");

        Schema::table('membership_payments', function (Blueprint $table) {
            $dropForeignIfExists = function (string $name) use ($table): void {
                try {
                    $table->dropForeign($name);
                } catch (\Throwable $e) {
                    // no-op
                }
            };

            if (Schema::hasColumn('membership_payments', 'finance_received_by')) {
                $dropForeignIfExists('membership_payments_finance_received_by_foreign');
            }
            if (Schema::hasColumn('membership_payments', 'frontdesk_remitted_by')) {
                $dropForeignIfExists('membership_payments_frontdesk_remitted_by_foreign');
            }
            if (Schema::hasColumn('membership_payments', 'frontdesk_received_by')) {
                $dropForeignIfExists('membership_payments_frontdesk_received_by_foreign');
            }

            $columns = [
                'member_proof_path',
                'channel',
                'frontdesk_received_by',
                'frontdesk_received_at',
                'frontdesk_remitted_by',
                'frontdesk_remitted_at',
                'remittance_reference',
                'remittance_notes',
                'finance_received_by',
                'finance_received_at',
                'finance_notes',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('membership_payments', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        DB::statement("ALTER TABLE membership_payments MODIFY proof_path VARCHAR(255) NOT NULL");
    }
};
