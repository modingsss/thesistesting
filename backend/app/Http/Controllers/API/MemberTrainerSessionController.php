<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\MembershipApplication;
use App\Models\TrainerSession;
use App\Models\TrainerSessionBooking;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MemberTrainerSessionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $member = $request->user();
        $now = Carbon::now();

        $approvedApplications = MembershipApplication::query()
            ->with('membershipFee')
            ->where('user_id', $member->id)
            ->where('status', 'approved')
            ->get();

        $activeApprovedCenterIds = $approvedApplications
            ->filter(fn (MembershipApplication $application) => $application->membershipIsActive())
            ->pluck('training_center_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $approvedCenterIds = $approvedApplications
            ->pluck('training_center_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $registeredCenterIds = MembershipApplication::query()
            ->where('user_id', $member->id)
            ->whereIn('status', ['pending_payment', 'pending_approval', 'approved'])
            ->get()
            ->pluck('training_center_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $eligibleCenterIds = $activeApprovedCenterIds;
        if ($eligibleCenterIds->isEmpty()) {
            $eligibleCenterIds = $approvedCenterIds;
        }
        if ($eligibleCenterIds->isEmpty()) {
            $eligibleCenterIds = $registeredCenterIds;
        }

        $bookedSessionIds = TrainerSessionBooking::query()
            ->where('member_id', $member->id)
            ->where('payment_status', 'paid')
            ->whereIn('status', ['booked', 'attended'])
            ->pluck('session_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $query = TrainerSession::query()
            ->where('status', 'scheduled')
            ->where('end_at', '>', $now)
            ->where(function ($visible) use ($eligibleCenterIds, $member, $bookedSessionIds) {
                if ($eligibleCenterIds->isNotEmpty()) {
                    $visible->orWhereIn('training_center_id', $eligibleCenterIds);
                }

                $visible->orWhere('requested_member_id', $member->id);

                if ($bookedSessionIds->isNotEmpty()) {
                    $visible->orWhereIn('id', $bookedSessionIds);
                }
            })
            ->where(function ($scoped) use ($member, $bookedSessionIds) {
                $scoped->whereNull('requested_member_id')
                    ->orWhere('requested_member_id', $member->id);

                if ($bookedSessionIds->isNotEmpty()) {
                    $scoped->orWhereIn('id', $bookedSessionIds);
                }
            })
            ->with(['trainer.settings:user_id,profile_photo,specialization'])
            ->withCount(['activePaidBookings as booked_count'])
            ->orderBy('start_at', 'asc');

        if ($request->filled('training_center_id')) {
            $query->where('training_center_id', (int) $request->input('training_center_id'));
        }

        $assetBase = rtrim($request->getSchemeAndHttpHost(), '/');

        $sessions = $query->get()->map(function (TrainerSession $session) use ($assetBase) {
            $maxCapacity = (int) ($session->max_capacity ?? 0);
            $bookedCount = (int) ($session->booked_count ?? 0);
            $canBook = $session->start_at ? $session->start_at->isFuture() : false;

            return [
                'id' => $session->id,
                'training_center_id' => $session->training_center_id,
                'trainer_id' => $session->trainer_id,
                'trainer_name' => trim(($session->trainer?->first_name ?? '') . ' ' . ($session->trainer?->last_name ?? '')) ?: ($session->trainer?->name ?? 'Trainer'),
                'trainer_specialization' => $session->trainer?->settings?->specialization,
                'trainer_photo_url' => (function ($photo) {
                    if (!$photo) return null;
                    return str_starts_with($photo, 'http') ? $photo : null;
                })($session->trainer?->settings?->profile_photo) ?? (($session->trainer?->settings?->profile_photo)
                    ? ($assetBase . Storage::url($session->trainer?->settings?->profile_photo))
                    : null),
                'type' => $session->type,
                'class_name' => $session->class_name,
                'class_level' => $session->class_level,
                'start_at' => $session->start_at,
                'end_at' => $session->end_at,
                'session_fee' => (float) ($session->session_fee ?? 0),
                'max_capacity' => $maxCapacity,
                'booked_count' => $bookedCount,
                'slots_left' => max(0, $maxCapacity - $bookedCount),
                'is_full' => $maxCapacity > 0 ? $bookedCount >= $maxCapacity : false,
                'can_book' => $canBook,
            ];
        });

        return response()->json($sessions);
    }

    public function book(Request $request, int $sessionId): JsonResponse
    {
        $member = $request->user();
        $now = Carbon::now();

        $validated = $request->validate([
            'payment_reference' => 'nullable|string|max:255',
        ]);

        $session = TrainerSession::withCount(['activePaidBookings as booked_count'])
            ->where('id', $sessionId)
            ->where('status', 'scheduled')
            ->where('start_at', '>', $now)
            ->first();

        if (!$session) {
            return response()->json(['message' => 'Session is not available for booking.'], 404);
        }

        $hasApprovedMembership = MembershipApplication::query()
            ->with('membershipFee')
            ->where('user_id', $member->id)
            ->where('training_center_id', $session->training_center_id)
            ->where('status', 'approved')
            ->get()
            ->contains(fn (MembershipApplication $application) => $application->membershipIsActive());

        if (!$hasApprovedMembership) {
            return response()->json(['message' => 'You need an active (non-expired) membership in this training center to book this session.'], 403);
        }

        if (!empty($session->requested_member_id) && (int) $session->requested_member_id !== (int) $member->id) {
            return response()->json(['message' => 'This session is reserved for another member.'], 403);
        }

        $existingBooking = TrainerSessionBooking::query()
            ->where('session_id', $session->id)
            ->where('member_id', $member->id)
            ->whereIn('status', ['booked', 'attended'])
            ->first();

        if ($existingBooking) {
            return response()->json(['message' => 'You already booked this session.'], 409);
        }

        $bookedCount = (int) ($session->booked_count ?? 0);
        $maxCapacity = (int) ($session->max_capacity ?? 0);

        if ($maxCapacity > 0 && $bookedCount >= $maxCapacity) {
            return response()->json(['message' => 'This session is already full.'], 409);
        }

        $booking = TrainerSessionBooking::create([
            'session_id' => $session->id,
            'member_id' => $member->id,
            'training_center_id' => $session->training_center_id,
            'amount_paid' => (float) ($session->session_fee ?? 0),
            'payment_status' => 'paid',
            'status' => 'booked',
            'payment_reference' => $validated['payment_reference'] ?? null,
            'booked_at' => Carbon::now(),
        ]);

        return response()->json([
            'message' => 'Session booked and paid in full successfully.',
            'booking' => $booking,
        ], 201);
    }

    public function myBookings(Request $request): JsonResponse
    {
        $member = $request->user();

        $bookings = TrainerSessionBooking::query()
            ->where('member_id', $member->id)
            ->with(['session.trainer'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function (TrainerSessionBooking $booking) {
                $session = $booking->session;

                return [
                    'id' => $booking->id,
                    'status' => $booking->status,
                    'payment_status' => $booking->payment_status,
                    'amount_paid' => (float) $booking->amount_paid,
                    'booked_at' => $booking->booked_at,
                    'check_in_at' => $booking->check_in_at,
                    'check_out_at' => $booking->check_out_at,
                    'attended_at' => $booking->attended_at,
                    'session' => $session ? [
                        'id' => $session->id,
                        'training_center_id' => $session->training_center_id,
                        'class_name' => $session->class_name,
                        'class_level' => $session->class_level,
                        'type' => $session->type,
                        'start_at' => $session->start_at,
                        'end_at' => $session->end_at,
                        'trainer_name' => trim(($session->trainer?->first_name ?? '') . ' ' . ($session->trainer?->last_name ?? '')) ?: ($session->trainer?->name ?? 'Trainer'),
                    ] : null,
                ];
            });

        return response()->json($bookings);
    }

    public function myAttendance(Request $request): JsonResponse
    {
        $member = $request->user();

        $bookings = TrainerSessionBooking::query()
            ->where('member_id', $member->id)
            ->where('payment_status', 'paid')
            ->whereIn('status', ['booked', 'attended'])
            ->with(['session.trainer'])
            ->orderByDesc('booked_at')
            ->orderByDesc('created_at')
            ->get()
            ->map(function (TrainerSessionBooking $booking) {
                $session = $booking->session;

                return [
                    'id' => $booking->id,
                    'status' => $booking->status,
                    'payment_status' => $booking->payment_status,
                    'amount_paid' => (float) $booking->amount_paid,
                    'booked_at' => $booking->booked_at,
                    'check_in_at' => $booking->check_in_at,
                    'check_out_at' => $booking->check_out_at,
                    'attended_at' => $booking->attended_at,
                    'session' => $session ? [
                        'id' => $session->id,
                        'training_center_id' => $session->training_center_id,
                        'class_name' => $session->class_name,
                        'class_level' => $session->class_level,
                        'type' => $session->type,
                        'status' => $session->status,
                        'start_at' => $session->start_at,
                        'end_at' => $session->end_at,
                        'trainer_name' => trim(($session->trainer?->first_name ?? '') . ' ' . ($session->trainer?->last_name ?? '')) ?: ($session->trainer?->name ?? 'Trainer'),
                    ] : null,
                ];
            })
            ->values();

        return response()->json($bookings);
    }

    public function checkInBooking(Request $request, int $bookingId): JsonResponse
    {
        $member = $request->user();
        $now = Carbon::now('Asia/Manila');

        $booking = TrainerSessionBooking::query()
            ->where('id', $bookingId)
            ->where('member_id', $member->id)
            ->where('payment_status', 'paid')
            ->with('session')
            ->first();

        if (!$booking || !$booking->session) {
            return response()->json(['message' => 'Booking not found.'], 404);
        }

        if (in_array($booking->status, ['cancelled', 'no_show'], true)) {
            return response()->json(['message' => 'This booking can no longer be checked in.'], 422);
        }

        if ($booking->check_in_at) {
            return response()->json(['message' => 'You are already checked in for this booking.'], 409);
        }

        $sessionStart = Carbon::parse($booking->session->start_at, 'Asia/Manila');
        $sessionEnd = Carbon::parse($booking->session->end_at, 'Asia/Manila');

        if ($now->greaterThan($sessionEnd)) {
            return response()->json(['message' => 'Session already ended. You can no longer check in.'], 422);
        }

        $checkInWindowStart = $sessionStart->copy()->subMinutes(30);
        if ($now->lessThan($checkInWindowStart)) {
            return response()->json(['message' => 'Check-in will open 30 minutes before the session starts.'], 422);
        }

        $booking->update([
            'check_in_at' => $now,
            'status' => 'booked',
        ]);

        return response()->json([
            'message' => 'Checked in successfully.',
            'booking' => $booking->fresh(['session.trainer']),
        ]);
    }

    public function checkOutBooking(Request $request, int $bookingId): JsonResponse
    {
        $member = $request->user();
        $now = Carbon::now('Asia/Manila');

        $booking = TrainerSessionBooking::query()
            ->where('id', $bookingId)
            ->where('member_id', $member->id)
            ->where('payment_status', 'paid')
            ->with('session')
            ->first();

        if (!$booking || !$booking->session) {
            return response()->json(['message' => 'Booking not found.'], 404);
        }

        if (!$booking->check_in_at) {
            return response()->json(['message' => 'Please check in first.'], 422);
        }

        if ($booking->check_out_at) {
            return response()->json(['message' => 'You are already checked out for this booking.'], 409);
        }

        $checkInAt = Carbon::parse($booking->check_in_at, 'Asia/Manila');
        if ($now->lessThan($checkInAt)) {
            return response()->json(['message' => 'Check-out time cannot be earlier than check-in time.'], 422);
        }

        DB::transaction(function () use ($booking, $now) {
            $booking->update([
                'check_out_at' => $now,
                'attended_at' => $now,
                'status' => 'attended',
            ]);
        });

        return response()->json([
            'message' => 'Checked out successfully.',
            'booking' => $booking->fresh(['session.trainer']),
        ]);
    }
}
