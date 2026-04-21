<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\MembershipApplication;
use App\Models\TrainingCenter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class TrainingCenterController extends Controller
{
    public function visibilityStatus(Request $request)
    {
        $user = Auth::user();

        if ($user->role === 'owner') {
            $center = TrainingCenter::where('user_id', $user->id)->first();
        } else {
            $trainingCenterId = $user->training_center_id
                ?? $user->belongsToTrainingCenter?->id
                ?? $user->trainingCenter?->id;
            $center = $trainingCenterId ? TrainingCenter::find($trainingCenterId) : null;
        }

        if (!$center) {
            return response()->json(['error' => 'Training center not found'], 404);
        }

        $locationSet = $center->hasValidMemberLocation();
        $servicesSet = $center->hasActiveMemberServices();
        $feesSet = $center->hasActiveMembershipPricing();
        $adminApproved = $center->status === 'approved';

        return response()->json([
            'status' => $center->status,
            'location_set' => $locationSet,
            'services_set' => $servicesSet,
            'fees_set' => $feesSet,
            'admin_approved' => $adminApproved,
            'is_visible' => $adminApproved && $locationSet && $servicesSet && $feesSet,
        ]);
    }

    public function approved(Request $request)
    {
        $hasReviewsTable = Schema::hasTable('training_center_reviews');

        $query = TrainingCenter::with([
            'user',
            'offers' => function ($query) {
                $query->where('is_active', true)->orderBy('title');
            },
            'membershipFees' => function ($query) {
                $query->where('is_active', true)
                    ->whereNotNull('price')
                    ->where('price', '>', 0)
                    ->orderBy('duration_months')
                    ->orderBy('price');
            },
        ]);

        if ($hasReviewsTable) {
            $query->withCount(['reviews as reviews_count' => function ($query) {
                $query->where('is_visible', true);
            }])
                ->withAvg(['reviews as average_rating' => function ($query) {
                    $query->where('is_visible', true);
                }], 'rating');
        }

        $centers = $query
            ->visibleToMembers()
            ->orderBy('center_name')
            ->get()
            ->map(function (TrainingCenter $center) {
                $owner = $center->user;
                $ownerName = $owner
                    ? trim(($owner->first_name ?? '') . ' ' . ($owner->last_name ?? ''))
                    : '';
                if (!$ownerName && $owner) {
                    $ownerName = $owner->name ?? $owner->email ?? '';
                }

                return [
                    'id' => $center->id,
                    'center_name' => $center->center_name,
                    'contact_number' => $center->contact_number,
                    'email' => $center->email,
                    'city' => $center->city,
                    'barangay' => $center->barangay,
                    'floor_no' => $center->floor_no,
                    'landmark' => $center->landmark,
                    'zip_code' => $center->zip_code,
                    'lat' => $center->lat,
                    'lng' => $center->lng,
                    'full_address' => $center->full_address,
                    'owner' => [
                        'name' => $ownerName,
                        'email' => $owner->email ?? null,
                        'phone' => $owner->phone ?? null,
                    ],
                    'offers' => $center->offers,
                    'membership_fees' => $center->membershipFees,
                    'review_summary' => [
                        'count' => (int) ($center->reviews_count ?? 0),
                        'average_rating' => round((float) ($center->average_rating ?? 0), 2),
                    ],
                    'trainer_sessions_count' => $center->trainerSessions()->count(),
                    'visibility_requirements' => [
                        'location_set' => $center->hasValidMemberLocation(),
                        'services_set' => $center->hasActiveMemberServices(),
                        'membership_price_set' => $center->hasActiveMembershipPricing(),
                        'trainers_available' => $center->hasActiveTrainers(),
                        'is_visible_to_members' => $center->isVisibleToMembers(),
                    ],
                ];
            });

        return response()->json($centers);
    }

    public function showApproved(Request $request, $id)
    {
        $hasReviewsTable = Schema::hasTable('training_center_reviews');

        $relations = ['user', 'offers' => function ($query) {
            $query->where('is_active', true)->orderBy('title');
        }, 'membershipFees' => function ($query) {
            $query->where('is_active', true)
                ->whereNotNull('price')
                ->where('price', '>', 0)
                ->orderBy('duration_months')
                ->orderBy('price');
        }];

        if ($hasReviewsTable) {
            $relations['reviews'] = function ($query) {
                $query->where('is_visible', true)
                    ->with(['member:id,first_name,last_name'])
                    ->orderByDesc('submitted_at')
                    ->orderByDesc('created_at');
            };
        }

        $query = TrainingCenter::with($relations);

        if ($hasReviewsTable) {
            $query->withCount(['reviews as reviews_count' => function ($query) {
                $query->where('is_visible', true);
            }])
                ->withAvg(['reviews as average_rating' => function ($query) {
                    $query->where('is_visible', true);
                }], 'rating');
        }

        $center = $query
            ->visibleToMembers()
            ->where('id', $id)
            ->first();

        if (!$center) {
            return response()->json(['message' => 'Training center not found.'], 404);
        }

        $owner = $center->user;
        $ownerName = $owner
            ? trim(($owner->first_name ?? '') . ' ' . ($owner->last_name ?? ''))
            : '';
        if (!$ownerName && $owner) {
            $ownerName = $owner->name ?? $owner->email ?? '';
        }

        $member = $request->user();
        $latestApprovedMembership = null;
        if ($member && strtolower((string) $member->role) === 'member') {
            $latestApprovedMembership = MembershipApplication::query()
                ->with('membershipFee')
                ->where('user_id', $member->id)
                ->where('training_center_id', $center->id)
                ->where('status', 'approved')
                ->orderByDesc('approved_at')
                ->first();
        }

        $canLeaveReview = $latestApprovedMembership instanceof MembershipApplication
            ? $latestApprovedMembership->membershipIsActive()
            : false;
        $memberReview = null;
        if ($member && $hasReviewsTable) {
            $memberReview = $center->reviews()
                ->where('user_id', $member->id)
                ->first();
        }

        $reviews = $hasReviewsTable
            ? $center->reviews->map(function ($review) {
            $firstName = trim((string) ($review->member?->first_name ?? ''));
            $lastName = trim((string) ($review->member?->last_name ?? ''));
            $lastInitial = $lastName !== '' ? strtoupper(substr($lastName, 0, 1)) . '.' : '';
            $displayName = trim($firstName . ($lastInitial !== '' ? ' ' . $lastInitial : ''));

            return [
                'id' => $review->id,
                'rating' => (int) $review->rating,
                'review' => $review->review,
                'reviewer_name' => $displayName !== '' ? $displayName : 'Verified Member',
                'submitted_at' => $review->submitted_at ?? $review->created_at,
            ];
        })->values()
            : collect();

        if (!$hasReviewsTable) {
            $canLeaveReview = false;
        }

        return response()->json([
            'id' => $center->id,
            'center_name' => $center->center_name,
            'contact_number' => $center->contact_number,
            'email' => $center->email,
            'city' => $center->city,
            'barangay' => $center->barangay,
            'floor_no' => $center->floor_no,
            'landmark' => $center->landmark,
            'zip_code' => $center->zip_code,
            'lat' => $center->lat,
            'lng' => $center->lng,
            'full_address' => $center->full_address,
            'owner' => [
                'name' => $ownerName,
                'email' => $owner->email ?? null,
                'phone' => $owner->phone ?? null,
            ],
            'offers' => $center->offers,
            'membership_fees' => $center->membershipFees,
            'review_summary' => [
                'count' => (int) ($center->reviews_count ?? 0),
                'average_rating' => round((float) ($center->average_rating ?? 0), 2),
            ],
            'reviews' => $reviews,
            'can_leave_review' => $canLeaveReview,
            'member_review' => $memberReview ? [
                'id' => $memberReview->id,
                'rating' => (int) $memberReview->rating,
                'review' => $memberReview->review,
                'submitted_at' => $memberReview->submitted_at ?? $memberReview->created_at,
            ] : null,
            'visibility_requirements' => [
                'location_set' => $center->hasValidMemberLocation(),
                'services_set' => $center->hasActiveMemberServices(),
                'membership_price_set' => $center->hasActiveMembershipPricing(),
                'is_visible_to_members' => $center->isVisibleToMembers(),
            ],
        ]);
    }

    /**
     * Update training center location (lat/lng)
     */
    public function updateLocation(Request $request)
    {
        $user = $request->user();

        $canManageLocation = false;
        if (method_exists($user, 'hasPermissionTo')) {
            $canManageLocation = $user->hasPermissionTo('location_management_manage')
                || $user->hasPermissionTo('location_management_approve_reject')
                || $user->hasPermissionTo('location_management_full_access');
        }

        if ($user->role !== 'owner' && !$canManageLocation) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        if ($user->role === 'owner') {
            $center = TrainingCenter::where('user_id', $user->id)->first();
        } else {
            $trainingCenterId = $user->training_center_id
                ?? $user->belongsToTrainingCenter?->id
                ?? $user->trainingCenter?->id;

            $center = $trainingCenterId
                ? TrainingCenter::find($trainingCenterId)
                : null;
        }
        
        if (!$center) {
            return response()->json(['message' => 'Training center not found.'], 404);
        }

        $validated = $request->validate([
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
        ]);

        $center->update([
            'lat' => $validated['lat'],
            'lng' => $validated['lng'],
        ]);

        return response()->json([
            'message' => 'Location updated successfully.',
            'training_center' => [
                'id' => $center->id,
                'center_name' => $center->center_name,
                'lat' => $center->lat,
                'lng' => $center->lng,
            ],
        ]);
    }
}
