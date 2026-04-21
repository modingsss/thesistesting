<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
    * This migration removes the legacy Tier 2 and renames Tier 3 to Tier 2.
    * Only Tier 1 (Official Business Documents) and Tier 2 (Physical Proof) remain.
     */
    public function up(): void
    {
        // Step 0: Rename existing Tier 3 to Tier 2 before enum change
        DB::table('training_centers')
            ->where('verification_tier', 'TIER_3')
            ->update(['verification_tier' => 'TIER_2']);

        // Step 1: Update training_centers table - Keep only TIER_1 and TIER_2
        DB::statement("ALTER TABLE training_centers MODIFY COLUMN verification_tier ENUM('TIER_1', 'TIER_2') NULL");
        DB::statement("ALTER TABLE training_centers MODIFY COLUMN badge_type ENUM('VERIFIED_BUSINESS', 'LEGIT_GYM', 'PENDING_REVIEW') NULL");
        
        // Note: We keep LEGIT_GYM badge for approved Tier 2 (Physical Proof) users

        // Step 2: Update training_center_documents table - Remove Tier 2 document types
        DB::statement("ALTER TABLE training_center_documents MODIFY COLUMN type ENUM(
            'DTI',
            'BUSINESS_PERMIT',
            'BARANGAY_PERMIT',
            'SEC_REGISTRATION',
            'VIDEO_TOUR',
            'PHOTO_GALLERY',
            'OWNER_ID',
            'OWNER_SELFIE',
            'PROOF_OF_ADDRESS'
        ) NOT NULL");

        // Step 3: Delete all Tier 2 documents from the database
        $tier2DocumentTypes = [
            'AFFILIATION_CERT',
            'TESDA_CERT',
            'DEPED_GAB_CERT',
            'COACH_LICENSE',
            'THANK_YOU_LETTER'
        ];

        // Get all Tier 2 documents that need to be deleted
        $tier2Documents = DB::table('training_center_documents')
            ->whereIn('type', $tier2DocumentTypes)
            ->get();

        // Delete physical files from storage
        foreach ($tier2Documents as $doc) {
            // Delete the file from storage
            if ($doc->file_path && \Storage::disk('public')->exists($doc->file_path)) {
                \Storage::disk('public')->delete($doc->file_path);
            }
        }

        // Keep track of legacy Tier 2 centers (those that had old Tier 2 docs)
        $legacyTier2CenterIds = $tier2Documents->pluck('training_center_id')->unique();

        // Delete legacy Tier 2 document records from database
        DB::table('training_center_documents')
            ->whereIn('type', $tier2DocumentTypes)
            ->delete();

        // Step 4: Handle legacy Tier 2 training centers
        // Reset them to 'rejected' status so they must re-verify with Tier 1 or Tier 2
        DB::table('training_centers')
            ->whereIn('id', $legacyTier2CenterIds)
            ->update([
                'status' => 'rejected',
                'rejection_reason' => 'Legacy Tier 2 verification has been discontinued. Please re-verify using Tier 1 (Official Business Documents) or Tier 2 (Physical Proof).',
                'verification_tier' => null,
                'badge_type' => null,
                'has_official_permit' => false,
            ]);
    }

    /**
     * Reverse the migrations.
     * 
     * WARNING: This down() method cannot fully restore Tier 2 data
     * as the documents have been deleted. This is for schema rollback only.
     */
    public function down(): void
    {
        // Restore TIER_3 to verification_tier enum
        DB::statement("ALTER TABLE training_centers MODIFY COLUMN verification_tier ENUM('TIER_1', 'TIER_2', 'TIER_3') NULL");
        
        // Restore Tier 2 document types to enum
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

        // Note: Cannot restore deleted documents and training center data
    }
};