<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'role')) {
            DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('admin','owner','hr','employee','member','manager','frontdesk','finance','hr_manager') NOT NULL DEFAULT 'owner'");
        }

        if (!Schema::hasColumn('users', 'created_by_user_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreignId('created_by_user_id')
                    ->nullable()
                    ->after('training_center_id')
                    ->constrained('users')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'created_by_user_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropForeign(['created_by_user_id']);
                $table->dropColumn('created_by_user_id');
            });
        }

        if (Schema::hasColumn('users', 'role')) {
            DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('admin','owner','hr','employee','member','manager','frontdesk','finance') NOT NULL DEFAULT 'owner'");
        }
    }
};
