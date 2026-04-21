<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\TrainingCenter;
use App\Models\User;
use App\Models\Activity;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    private function serializeDocuments($documents): array
    {
        return collect($documents)->map(function ($doc) {
            return [
                'id' => $doc->id,
                'type' => $doc->type,
                'file_path' => $doc->file_path,
                'metadata' => $doc->metadata,
                'created_at' => $doc->created_at,
                'updated_at' => $doc->updated_at,
            ];
        })->values()->all();
    }

    private function buildRejectedMemberHistory()
    {
        $activities = Activity::query()
            ->where('activity_type', 'member_rejected')
            ->where('subject_type', 'User')
            ->orderBy('created_at', 'desc')
            ->get();

        $members = User::query()
            ->where('role', 'member')
            ->whereIn('id', $activities->pluck('subject_id')->filter()->unique())
            ->get([
                'id',
                'first_name',
                'middle_name',
                'last_name',
                'email',
                'contact_number',
                'date_of_birth',
                'valid_id_path',
                'status',
                'rejection_reason',
                'created_at',
            ])
            ->keyBy('id');

        return $activities->map(function ($activity) use ($members) {
            $member = $members->get($activity->subject_id);
            $snapshot = is_array($activity->data) ? $activity->data : [];

            if (!$member && empty($snapshot)) {
                return null;
            }

            return [
                'id' => $member?->id ?? $activity->subject_id,
                'history_id' => $activity->id,
                'is_history' => true,
                'first_name' => $member?->first_name ?? ($snapshot['first_name'] ?? ''),
                'middle_name' => $member?->middle_name ?? ($snapshot['middle_name'] ?? ''),
                'last_name' => $member?->last_name ?? ($snapshot['last_name'] ?? ''),
                'email' => $member?->email ?? ($snapshot['email'] ?? ''),
                'contact_number' => $member?->contact_number ?? ($snapshot['contact_number'] ?? ''),
                'date_of_birth' => $member?->date_of_birth ?? ($snapshot['date_of_birth'] ?? null),
                'valid_id_path' => $snapshot['valid_id_path'] ?? $member?->valid_id_path,
                'status' => $member?->status ?? 'rejected',
                'current_status' => $member?->status ?? 'rejected',
                'rejection_reason' => $snapshot['rejection_reason'] ?? $member?->rejection_reason,
                'created_at' => $activity->created_at,
                'rejected_at' => $activity->created_at,
            ];
        })->filter()->values();
    }

    private function buildRejectedCenterHistory()
    {
        $activities = Activity::query()
            ->where('activity_type', 'training_center_rejected')
            ->where('subject_type', 'TrainingCenter')
            ->orderBy('created_at', 'desc')
            ->get();

        $centers = TrainingCenter::with(['user', 'documents'])
            ->whereIn('id', $activities->pluck('subject_id')->filter()->unique())
            ->whereHas('user', function ($q) {
                $q->where('is_admin', false);
            })
            ->get()
            ->keyBy('id');

        return $activities->map(function ($activity) use ($centers) {
            $center = $centers->get($activity->subject_id);
            $snapshot = is_array($activity->data) ? $activity->data : [];

            if (!$center && empty($snapshot)) {
                return null;
            }

            $owner = $center?->user;

            return [
                'id' => $center?->id ?? $activity->subject_id,
                'history_id' => $activity->id,
                'is_history' => true,
                'center_name' => $center?->center_name ?? ($snapshot['center_name'] ?? 'Unknown Training Center'),
                'verification_tier' => $snapshot['verification_tier'] ?? $center?->verification_tier,
                'badge_type' => $center?->badge_type,
                'status' => $center?->status ?? 'rejected',
                'current_status' => $center?->status ?? 'rejected',
                'rejection_reason' => $snapshot['rejection_reason'] ?? $center?->rejection_reason,
                'updated_at' => $activity->created_at,
                'rejected_at' => $activity->created_at,
                'user' => [
                    'id' => $owner?->id ?? ($snapshot['owner_id'] ?? null),
                    'name' => $owner?->name ?? ($snapshot['owner_name'] ?? 'Unknown Owner'),
                ],
                'documents' => $snapshot['documents'] ?? $this->serializeDocuments($center?->documents ?? []),
            ];
        })->filter()->values();
    }

    /**
     * -------------------------------------------------------
     * MEMBER VERIFICATION LISTS
     * -------------------------------------------------------
     */
    public function pendingMembers()
    {
        return User::with('memberDocuments')
            ->where('role', 'member')
            ->where('is_verified', true)
            ->whereIn('status', ['unverified', 'pending'])
            ->orderBy('created_at', 'desc')
            ->get([
                'id',
                'first_name',
                'middle_name',
                'last_name',
                'email',
                'contact_number',
                'date_of_birth',
                'valid_id_path',
                'status',
                'rejection_reason',
                'created_at',
            ]);
    }

    public function approvedMembers()
    {
        return User::with('memberDocuments')
            ->where('role', 'member')
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->get([
                'id',
                'first_name',
                'middle_name',
                'last_name',
                'email',
                'contact_number',
                'date_of_birth',
                'valid_id_path',
                'status',
                'rejection_reason',
                'created_at',
            ]);
    }

    public function rejectedMembers()
    {
        return $this->buildRejectedMemberHistory();
    }

    public function approveMember($id)
    {
        $member = User::where('role', 'member')->findOrFail($id);

        if ($member->status === 'approved') {
            return response()->json([
                'message' => 'Member is already approved.'
            ], 409);
        }

        $member->update([
            'status' => 'approved',
            'rejection_reason' => null,
        ]);

        // 🔥 Log activity for admin dashboard
        Activity::log(
            'member_verified',
            "Member \"{$member->full_name}\" approval confirmed",
            auth()->id(),
            'User',
            $member->id,
            ['member_email' => $member->email]
        );

        return response()->json([
            'message' => 'Member approved successfully.'
        ]);
    }

    public function rejectMember(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|min:5',
        ]);

        $member = User::where('role', 'member')->findOrFail($id);

        $member->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        // 🔥 Log activity for admin dashboard
        Activity::log(
            'member_rejected',
            "Member \"{$member->full_name}\" rejected - {$request->rejection_reason}",
            auth()->id(),
            'User',
            $member->id,
            [
                'rejection_reason' => $request->rejection_reason,
                'first_name' => $member->first_name,
                'middle_name' => $member->middle_name,
                'last_name' => $member->last_name,
                'email' => $member->email,
                'contact_number' => $member->contact_number,
                'date_of_birth' => $member->date_of_birth,
                'valid_id_path' => $member->valid_id_path,
            ]
        );

        return response()->json([
            'message' => 'Member rejected successfully.'
        ]);
    }

    /**
     * -------------------------------------------------------
     * PENDING TRAINING CENTERS (needs action)
     * -------------------------------------------------------
     */
    public function pendingCenters()
    {
        return TrainingCenter::with([
            'user',
            'documents',
        ])
        ->where('status', 'pending')
        ->whereHas('user', function ($q) {
            $q->where('is_admin', false);
        })
        ->orderByRaw("FIELD(verification_tier, 'TIER_1', 'TIER_2')") // Tier 1 first
        ->get();
    }

    /**
     * -------------------------------------------------------
     * APPROVED TRAINING CENTERS (active gyms)
     * -------------------------------------------------------
     */
    public function approvedCenters()
    {
        return TrainingCenter::with([
            'user',
            'documents',
        ])
        ->where('status', 'approved')
        ->whereHas('user', function ($q) {
            $q->where('is_admin', false);
        })
        ->orderByRaw("FIELD(verification_tier, 'TIER_1', 'TIER_2')") // Tier 1 first
        ->get();
    }

    /**
     * -------------------------------------------------------
     * REJECTED TRAINING CENTERS (history / reference)
     * -------------------------------------------------------
     */
    public function rejectedCenters()
    {
        return $this->buildRejectedCenterHistory();
    }

    /**
     * -------------------------------------------------------
     * APPROVE TRAINING CENTER (with tier logic)
     * -------------------------------------------------------
     */
    public function approve($id)
    {
        $center = TrainingCenter::with('user')->findOrFail($id);

        // Safety check
        if ($center->user->is_admin) {
            return response()->json([
                'message' => 'Cannot approve an admin account.'
            ], 403);
        }

        if ($center->status === 'approved') {
            return response()->json([
                'message' => 'Training center is already approved.'
            ], 409);
        }

        // Assign badge based on tier
        $badge = $center->assignBadge();

        $center->update([
            'status' => 'approved',
            'rejection_reason' => null,
            'badge_type' => $badge,
        ]);

        // 🔥 Log activity for admin dashboard
        Activity::log(
            'training_center_approved',
            "Training Center \"{$center->center_name}\" approved - {$center->verification_tier}",
            auth()->id(),
            'TrainingCenter',
            $center->id,
            ['badge' => $badge, 'tier' => $center->verification_tier]
        );

        return response()->json([
            'message' => 'Training center approved successfully.',
            'tier' => $center->verification_tier,
            'badge' => $badge,
        ]);
    }

    /**
     * -------------------------------------------------------
     * REJECT TRAINING CENTER (CLEAR OLD DOCUMENTS)
     * -------------------------------------------------------
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|min:5',
        ]);

        $center = TrainingCenter::with('user', 'documents')->findOrFail($id);

        // Safety check
        if ($center->user->is_admin) {
            return response()->json([
                'message' => 'Cannot reject an admin account.'
            ], 403);
        }

        // Documents are KEPT on rejection so the owner can review what was submitted
        // and replace only the documents that need to be corrected.
        $center->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'badge_type' => null, // Remove badge on rejection
            // KEEP verification_tier so user knows which tier was rejected
        ]);

        // 🔥 Log activity for admin dashboard
        Activity::log(
            'training_center_rejected',
            "Training Center \"{$center->center_name}\" rejected - {$request->rejection_reason}",
            auth()->id(),
            'TrainingCenter',
            $center->id,
            [
                'rejection_reason' => $request->rejection_reason,
                'center_name' => $center->center_name,
                'verification_tier' => $center->verification_tier,
                'owner_id' => $center->user?->id,
                'owner_name' => $center->user?->name,
                'documents' => $this->serializeDocuments($center->documents),
            ]
        );

        return response()->json([
            'message' => 'Training center rejected. The owner can review and resubmit their documents.'
        ]);
    }
}