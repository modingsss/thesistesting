<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\MembershipApplication;
use App\Models\TrainingCenter;
use App\Models\TrainingCenterReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class TrainingCenterReviewController extends Controller
{
    public function store(Request $request, int $trainingCenterId)
    {
        if (!Schema::hasTable('training_center_reviews')) {
            return response()->json([
                'message' => 'Reviews are not available yet. Please run database migrations.',
            ], 503);
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|min:5',
        ]);

        $user = $request->user();

        $trainingCenter = TrainingCenter::visibleToMembers()
            ->where('id', $trainingCenterId)
            ->first();

        if (!$trainingCenter) {
            return response()->json([
                'message' => 'Training center not found.',
            ], 404);
        }

        $latestApprovedMembership = MembershipApplication::query()
            ->with('membershipFee')
            ->where('user_id', $user->id)
            ->where('training_center_id', $trainingCenter->id)
            ->where('status', 'approved')
            ->orderByDesc('approved_at')
            ->first();

        if (!($latestApprovedMembership instanceof MembershipApplication) || !$latestApprovedMembership->membershipIsActive()) {
            return response()->json([
                'message' => 'Only members with an active approved membership can leave a review.',
            ], 403);
        }

        $review = TrainingCenterReview::updateOrCreate(
            [
                'training_center_id' => $trainingCenter->id,
                'user_id' => $user->id,
            ],
            [
                'membership_application_id' => $latestApprovedMembership->id,
                'rating' => (int) $request->input('rating'),
                'review' => trim((string) $request->input('review')),
                'is_visible' => true,
                'submitted_at' => now(),
            ]
        );

        return response()->json([
            'message' => 'Review submitted successfully.',
            'review' => $review,
        ], 201);
    }
}
