<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'sex')) {
            Schema::table('users', function (Blueprint $table) {
                $table->enum('sex', ['male', 'female', 'other'])->nullable()->after('last_name');
                $table->date('date_of_birth')->nullable()->after('sex');
                $table->string('contact_number')->nullable()->after('date_of_birth');
                $table->string('emergency_contact_name')->nullable()->after('contact_number');
                $table->string('emergency_contact_number')->nullable()->after('emergency_contact_name');
                $table->string('valid_id_path')->nullable()->after('emergency_contact_number');
                $table->string('rejection_reason')->nullable()->after('valid_id_path');
            });
        }

        if (Schema::hasColumn('users', 'role')) {
            DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('admin','owner','hr','employee','member') NOT NULL DEFAULT 'owner'");
        }

        if (Schema::hasColumn('users', 'status')) {
            DB::statement("ALTER TABLE `users` MODIFY COLUMN `status` ENUM('active','inactive','unverified','pending','approved','rejected') NOT NULL DEFAULT 'active'");
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'sex')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn([
                    'sex',
                    'date_of_birth',
                    'contact_number',
                    'emergency_contact_name',
                    'emergency_contact_number',
                    'valid_id_path',
                    'rejection_reason',
                ]);
            });
        }

        if (Schema::hasColumn('users', 'role')) {
            DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('admin','owner','hr','employee') NOT NULL DEFAULT 'owner'");
        }

        if (Schema::hasColumn('users', 'status')) {
            DB::statement("ALTER TABLE `users` MODIFY COLUMN `status` ENUM('active','inactive') NOT NULL DEFAULT 'active'");
        }
    }
};
