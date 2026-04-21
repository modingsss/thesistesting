<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('training_center_documents', 'metadata')) {
            Schema::table('training_center_documents', function (Blueprint $table) {
                $table->json('metadata')->nullable()->after('file_path');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('training_center_documents', 'metadata')) {
            Schema::table('training_center_documents', function (Blueprint $table) {
                $table->dropColumn('metadata');
            });
        }
    }
};