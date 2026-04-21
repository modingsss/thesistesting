<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update the enum to include new Tier 1 document types
        DB::statement("ALTER TABLE training_center_documents MODIFY COLUMN type ENUM(
            'DTI',
            'BUSINESS_PERMIT',
            'BARANGAY_PERMIT',
            'SEC_REGISTRATION',
            'AFFILIATION_CERT',
            'TESDA_CERT',
            'DEPED_GAB_CERT',
            'COACH_LICENSE',
            'THANK_YOU_LETTER',
            'VIDEO_TOUR',
            'PHOTO_GALLERY',
            'OWNER_ID',
            'OWNER_SELFIE',
            'PROOF_OF_ADDRESS'
        ) NOT NULL");
    }

    public function down(): void
    {
        // Revert back to original enum
        DB::statement("ALTER TABLE training_center_documents MODIFY COLUMN type ENUM(
            'DTI',
            'BUSINESS_PERMIT',
            'AFFILIATION_CERT',
            'TESDA_CERT',
            'DEPED_GAB_CERT',
            'COACH_LICENSE',
            'THANK_YOU_LETTER',
            'VIDEO_TOUR',
            'PHOTO_GALLERY',
            'OWNER_ID',
            'OWNER_SELFIE',
            'PROOF_OF_ADDRESS'
        ) NOT NULL");
    }
};