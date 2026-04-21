<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'role')) {
            DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('admin','owner','hr','hr_staff','employee','member','manager','frontdesk','finance','hr_manager') NOT NULL DEFAULT 'owner'");
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'role')) {
            DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('admin','owner','hr','employee','member','manager','frontdesk','finance','hr_manager') NOT NULL DEFAULT 'owner'");
        }
    }
};
