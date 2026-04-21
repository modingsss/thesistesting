<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('trainer_sessions')) {
            DB::statement("ALTER TABLE `trainer_sessions` MODIFY COLUMN `status` ENUM('scheduled','ongoing','completed','cancelled') NOT NULL DEFAULT 'scheduled'");
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('trainer_sessions')) {
            DB::statement("ALTER TABLE `trainer_sessions` MODIFY COLUMN `status` ENUM('scheduled','completed','cancelled') NOT NULL DEFAULT 'scheduled'");
        }
    }
};
