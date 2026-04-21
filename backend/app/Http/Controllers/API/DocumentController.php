<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TrainingCenterDocument;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * -------------------------------------------------------
     * UPLOAD DOCUMENT (ALL TIERS)
     * -------------------------------------------------------
     */
    public function upload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:DTI,BUSINESS_PERMIT,BARANGAY_PERMIT,SEC_REGISTRATION,AFFILIATION_CERT,TESDA_CERT,DEPED_GAB_CERT,COACH_LICENSE,THANK_YOU_LETTER,VIDEO_TOUR,PHOTO_GALLERY,OWNER_ID,OWNER_SELFIE,PROOF_OF_ADDRESS',
            'file' => 'required|file|max:102400', // 100MB max for video
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $center = $request->user()->trainingCenter ?? $request->user()->belongsToTrainingCenter;

        if (!$center) {
            return response()->json([
                'message' => 'Training center not found.',
            ], 404);
        }

        // Validate file type based on document type
        $type = $request->type;
        $file = $request->file('file');

        if ($type === 'VIDEO_TOUR') {
            if (!in_array($file->getMimeType(), ['video/mp4', 'video/quicktime', 'video/x-msvideo'])) {
                return response()->json([
                    'message' => 'Video tour must be MP4, MOV, or AVI format.',
                ], 422);
            }
        } elseif ($type === 'PHOTO_GALLERY') {
            if (!str_starts_with((string) $file->getMimeType(), 'image/')) {
                return response()->json([
                    'message' => 'Photos must be an image file format.',
                ], 422);
            }
        } else {
            // All other documents: images or PDFs
            if (!str_starts_with((string) $file->getMimeType(), 'image/') && $file->getMimeType() !== 'application/pdf') {
                return response()->json([
                    'message' => 'File must be an image or PDF format.',
                ], 422);
            }
        }

        // Store file
        $path = $file->store("documents/{$center->id}", 'public');

        // Handle photo gallery differently (store multiple photos)
        if ($type === 'PHOTO_GALLERY') {
            $existingDoc = TrainingCenterDocument::where('training_center_id', $center->id)
                ->where('type', $type)
                ->first();

            if ($existingDoc) {
                $photos = $existingDoc->metadata['photos'] ?? [];

                if (count($photos) >= 10) {
                    return response()->json([
                        'message' => 'Photo gallery already has 10 photos. Remove one before uploading another.',
                    ], 422);
                }

                $photos[] = [
                    'path' => $path,
                    'timestamp' => now()->toIso8601String(),
                ];

                $existingDoc->update([
                    'file_path' => $path, // Last uploaded photo
                    'metadata' => [
                        'photos' => $photos,
                        'total_count' => count($photos),
                    ],
                ]);

                return response()->json([
                    'message' => 'Photo uploaded successfully.',
                    'path' => $path,
                    'total_photos' => count($photos),
                    'remaining' => max(0, 10 - count($photos)),
                ]);
            }

            // First photo
            TrainingCenterDocument::create([
                'training_center_id' => $center->id,
                'type' => $type,
                'file_path' => $path,
                'metadata' => [
                    'photos' => [
                        [
                            'path' => $path,
                            'timestamp' => now()->toIso8601String(),
                        ]
                    ],
                    'total_count' => 1,
                ],
            ]);

            return response()->json([
                'message' => 'Photo uploaded successfully.',
                'path' => $path,
                'total_photos' => 1,
                'remaining' => 9,
            ]);
        }

        // For all other document types, update or create
        TrainingCenterDocument::updateOrCreate(
            [
                'training_center_id' => $center->id,
                'type' => $type,
            ],
            [
                'file_path' => $path,
            ]
        );

        return response()->json([
            'message' => 'Document uploaded successfully.',
            'path' => $path,
        ]);
    }

    /**
     * -------------------------------------------------------
     * DELETE PHOTO FROM GALLERY
     * -------------------------------------------------------
     */
    public function deletePhoto(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'photo_path' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $center = $request->user()->trainingCenter ?? $request->user()->belongsToTrainingCenter;

        if (!$center) {
            return response()->json([
                'message' => 'Training center not found.',
            ], 404);
        }

        $photoGallery = TrainingCenterDocument::where('training_center_id', $center->id)
            ->where('type', 'PHOTO_GALLERY')
            ->first();

        if (!$photoGallery) {
            return response()->json([
                'message' => 'Photo gallery not found.',
            ], 404);
        }

        $photos = $photoGallery->metadata['photos'] ?? [];
        $updatedPhotos = array_filter($photos, function($photo) use ($request) {
            return $photo['path'] !== $request->photo_path;
        });

        // Delete file from storage
        Storage::disk('public')->delete($request->photo_path);

        // Update metadata
        $photoGallery->update([
            'metadata' => [
                'photos' => array_values($updatedPhotos),
                'total_count' => count($updatedPhotos),
            ],
        ]);

        return response()->json([
            'message' => 'Photo deleted successfully.',
            'total_photos' => count($updatedPhotos),
            'remaining' => max(0, 10 - count($updatedPhotos)),
        ]);
    }

    /**
     * -------------------------------------------------------
     * SUBMIT DOCUMENTS FOR REVIEW
     * -------------------------------------------------------
     */
    public function submit(Request $request)
    {
        $center = $request->user()->trainingCenter ?? $request->user()->belongsToTrainingCenter;

        if (!$center) {
            return response()->json([
                'message' => 'Training center not found.',
            ], 404);
        }

        // Block if already approved
        if ($center->status === 'approved') {
            return response()->json([
                'message' => 'Your account is already approved.',
            ], 409);
        }

        // Determine tier based on uploaded documents
        $tier = $center->determineTier();

        if (!$tier) {
            return response()->json([
                'message' => 'Please upload the required documents for at least one verification tier.',
            ], 422);
        }

        // Additional validation for Tier 2 (Physical Proof)
        if ($tier === 'TIER_2') {
            // Check photo gallery has exactly 10 photos
            $photoGallery = $center->documents()->where('type', 'PHOTO_GALLERY')->first();
            if (!$photoGallery || ($photoGallery->metadata['total_count'] ?? 0) !== 10) {
                return response()->json([
                    'message' => 'Please upload exactly 10 photos for the photo gallery.',
                ], 422);
            }
        }

        // ✅ FIX: Delete documents from OTHER tiers to prevent mixing
        $tier1Docs = ['DTI', 'BUSINESS_PERMIT', 'BARANGAY_PERMIT', 'SEC_REGISTRATION'];
        $tier2Docs = ['VIDEO_TOUR', 'PHOTO_GALLERY', 'OWNER_ID', 'OWNER_SELFIE', 'PROOF_OF_ADDRESS'];

        if ($tier === 'TIER_1') {
            // Keep only Tier 1 docs, delete Tier 2
            $docsToDelete = $center->documents()->whereIn('type', $tier2Docs)->get();
            foreach ($docsToDelete as $doc) {
                // Delete files from storage
                if ($doc->type === 'PHOTO_GALLERY' && isset($doc->metadata['photos'])) {
                    foreach ($doc->metadata['photos'] as $photo) {
                        Storage::disk('public')->delete($photo['path']);
                    }
                } else {
                    Storage::disk('public')->delete($doc->file_path);
                }
            }
            $center->documents()->whereIn('type', $tier2Docs)->delete();
        } elseif ($tier === 'TIER_2') {
            // Keep only Tier 2 docs, delete Tier 1
            $docsToDelete = $center->documents()->whereIn('type', $tier1Docs)->get();
            foreach ($docsToDelete as $doc) {
                if ($doc->type === 'PHOTO_GALLERY' && isset($doc->metadata['photos'])) {
                    foreach ($doc->metadata['photos'] as $photo) {
                        Storage::disk('public')->delete($photo['path']);
                    }
                } else {
                    Storage::disk('public')->delete($doc->file_path);
                }
            }
            $center->documents()->whereIn('type', $tier1Docs)->delete();
        }

        // Update training center
        $center->update([
            'status' => 'pending',
            'rejection_reason' => null,
            'verification_tier' => $tier,
            'badge_type' => $center->assignBadge(),
            'has_official_permit' => $tier === 'TIER_1',
        ]);

        return response()->json([
            'message' => 'Documents submitted successfully for review.',
            'tier' => $tier,
        ]);
    }

    /**
     * -------------------------------------------------------
     * GET UPLOADED DOCUMENTS
     * -------------------------------------------------------
     */
    public function getDocuments(Request $request)
    {
        $center = $request->user()->trainingCenter ?? $request->user()->belongsToTrainingCenter;

        if (!$center) {
            return response()->json([
                'message' => 'Training center not found.',
            ], 404);
        }

        $documents = $center->documents;

        return response()->json([
            'documents' => $documents,
            'tier' => $center->verification_tier,
            'badge' => $center->badge_type,
        ]);
    }
}