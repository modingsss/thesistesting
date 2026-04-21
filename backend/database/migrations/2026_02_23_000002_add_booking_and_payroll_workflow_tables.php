<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trainer_sessions', function (Blueprint $table) {
            if (!Schema::hasColumn('trainer_sessions', 'session_fee')) {
                $table->decimal('session_fee', 12, 2)->default(0)->after('max_capacity');
            }
        });

        if (!Schema::hasTable('trainer_session_bookings')) {
            Schema::create('trainer_session_bookings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('session_id')->constrained('trainer_sessions')->onDelete('cascade');
                $table->foreignId('member_id')->constrained('users')->onDelete('cascade');
                $table->unsignedBigInteger('training_center_id');
                $table->decimal('amount_paid', 12, 2)->default(0);
                $table->enum('payment_status', ['paid', 'refunded'])->default('paid');
                $table->enum('status', ['booked', 'attended', 'cancelled', 'no_show'])->default('booked');
                $table->string('payment_reference')->nullable();
                $table->timestamp('booked_at')->nullable();
                $table->timestamp('attended_at')->nullable();
                $table->timestamps();

                $table->unique(['session_id', 'member_id']);
                $table->index(['training_center_id', 'status']);
                $table->foreign('training_center_id')->references('id')->on('training_centers')->onDelete('cascade');
            });
        }

        Schema::table('hr_payroll', function (Blueprint $table) {
            if (!Schema::hasColumn('hr_payroll', 'hr_approved_by')) {
                $table->foreignId('hr_approved_by')->nullable()->after('status')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('hr_payroll', 'hr_approved_at')) {
                $table->timestamp('hr_approved_at')->nullable()->after('hr_approved_by');
            }
            if (!Schema::hasColumn('hr_payroll', 'finance_approved_by')) {
                $table->foreignId('finance_approved_by')->nullable()->after('hr_approved_at')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('hr_payroll', 'finance_approved_at')) {
                $table->timestamp('finance_approved_at')->nullable()->after('finance_approved_by');
            }
            if (!Schema::hasColumn('hr_payroll', 'released_at')) {
                $table->timestamp('released_at')->nullable()->after('finance_approved_at');
            }
        });

        if (Schema::hasTable('hr_payroll')) {
            DB::statement("ALTER TABLE `hr_payroll` MODIFY COLUMN `status` ENUM('pending','paid','hr_approved','released') NOT NULL DEFAULT 'pending'");

            DB::table('hr_payroll')
                ->where('status', 'paid')
                ->update([
                    'status' => 'released',
                    'released_at' => DB::raw('COALESCE(released_at, updated_at)'),
                ]);

            DB::table('hr_payroll')
                ->whereNotIn('status', ['pending', 'hr_approved', 'released'])
                ->update([
                    'status' => 'pending',
                ]);

            DB::statement("ALTER TABLE `hr_payroll` MODIFY COLUMN `status` ENUM('pending','hr_approved','released') NOT NULL DEFAULT 'pending'");
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('hr_payroll')) {
            DB::statement("ALTER TABLE `hr_payroll` MODIFY COLUMN `status` ENUM('pending','paid') NOT NULL DEFAULT 'pending'");
        }

        Schema::table('hr_payroll', function (Blueprint $table) {
            if (Schema::hasColumn('hr_payroll', 'released_at')) {
                $table->dropColumn('released_at');
            }
            if (Schema::hasColumn('hr_payroll', 'finance_approved_at')) {
                $table->dropColumn('finance_approved_at');
            }
            if (Schema::hasColumn('hr_payroll', 'finance_approved_by')) {
                $table->dropConstrainedForeignId('finance_approved_by');
            }
            if (Schema::hasColumn('hr_payroll', 'hr_approved_at')) {
                $table->dropColumn('hr_approved_at');
            }
            if (Schema::hasColumn('hr_payroll', 'hr_approved_by')) {
                $table->dropConstrainedForeignId('hr_approved_by');
            }
        });

        Schema::dropIfExists('trainer_session_bookings');

        Schema::table('trainer_sessions', function (Blueprint $table) {
            if (Schema::hasColumn('trainer_sessions', 'session_fee')) {
                $table->dropColumn('session_fee');
            }
        });
    }
};
