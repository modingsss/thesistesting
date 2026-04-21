<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AnnouncementController extends Controller
{
    /**
    * List announcements created by the authenticated Human Resources manager
     */
    public function hrManagerAnnouncements(Request $request)
    {
        try {
            $user = Auth::user();

            if (!$user->isHRManager()) {
                return response()->json(['message' => 'Access denied.'], 403);
            }

            $trainingCenterId = $user->training_center_id ??
                               $user->training_center?->id ??
                               $user->belongs_to_training_center?->id;

            if (!$trainingCenterId) {
                return response()->json(['message' => 'No training center found'], 404);
            }

            $announcements = Announcement::where('training_center_id', $trainingCenterId)
                ->where('author_id', $user->id)
                ->with('author:id,first_name,last_name,email')
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json($announcements);
        } catch (\Exception $e) {
            Log::error('Error loading Human Resources manager announcements: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to load announcements'], 500);
        }
    }

    /**
    * Create announcement from Human Resources manager and notify only Human Resources staff
     */
    public function createHrManagerAnnouncement(Request $request)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'content' => 'required|string',
            ]);

            $user = Auth::user();

            if (!$user->isHRManager()) {
                return response()->json(['message' => 'Access denied.'], 403);
            }

            $trainingCenterId = $user->training_center_id ??
                               $user->training_center?->id ??
                               $user->belongs_to_training_center?->id;

            if (!$trainingCenterId) {
                return response()->json(['message' => 'No training center found'], 404);
            }

            // Keep these manager announcements out of generic center announcement feeds.
            $announcement = Announcement::create([
                'training_center_id' => $trainingCenterId,
                'author_id' => $user->id,
                'title' => $validated['title'],
                'content' => $validated['content'],
                'is_active' => false,
            ]);

            $hrRecipients = User::where('training_center_id', $trainingCenterId)
                ->where(function ($query) {
                    $query->where('role', 'hr')
                        ->orWhereHas('roles', function ($roleQuery) {
                            $roleQuery->where('name', 'hr');
                        });
                })
                ->get();

            foreach ($hrRecipients as $recipient) {
                Notification::create([
                    'user_id' => $recipient->id,
                    'training_center_id' => $trainingCenterId,
                    'type' => 'hr_manager_announcement',
                    'title' => 'Human Resources Manager Announcement',
                    'message' => "{$user->full_name}: {$validated['title']}",
                    'data' => [
                        'announcement_id' => $announcement->id,
                        'audience' => 'hr_only',
                        'author_id' => $user->id,
                        'author_name' => $user->full_name,
                        'author_role' => $user->role,
                        'content' => $validated['content'],
                    ],
                    'is_read' => false,
                ]);
            }

            return response()->json([
                'message' => 'Announcement sent to Human Resources staff only.',
                'announcement' => $announcement->load('author:id,first_name,last_name,email'),
                'recipients_count' => $hrRecipients->count(),
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['message' => 'Validation error', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Error creating Human Resources manager announcement: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to send announcement'], 500);
        }
    }

    /**
     * Get all announcements for the user's training center
     */
    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            
            $trainingCenterId = $user->training_center_id ?? 
                               $user->training_center?->id ?? 
                               $user->belongs_to_training_center?->id;

            if (!$trainingCenterId) {
                return response()->json(['message' => 'No training center found'], 404);
            }

            $announcements = Announcement::where('training_center_id', $trainingCenterId)
                ->where('is_active', true)
                ->with('author:id,first_name,last_name,email')
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json($announcements);
        } catch (\Exception $e) {
            Log::error('Error loading announcements: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to load announcements'], 500);
        }
    }

    /**
     * Create a new announcement
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'content' => 'required|string',
            ]);

            $user = Auth::user();
            
            $trainingCenterId = $user->training_center_id ?? 
                               $user->training_center?->id ?? 
                               $user->belongs_to_training_center?->id;

            if (!$trainingCenterId) {
                return response()->json(['message' => 'No training center found'], 404);
            }

            $announcement = Announcement::create([
                'training_center_id' => $trainingCenterId,
                'author_id' => $user->id,
                'title' => $validated['title'],
                'content' => $validated['content'],
                'is_active' => true,
            ]);

            // Create notifications for all owners and managers in this training center
            // Get staff/managers who belong to this training center
            $staffRecipients = User::where('training_center_id', $trainingCenterId)
                ->whereIn('role', ['manager', 'frontdesk', 'finance', 'hr'])
                ->where('id', '!=', $user->id)
                ->get();

            // Get owner who owns this training center
            $ownerRecipients = User::whereHas('trainingCenter', function($query) use ($trainingCenterId) {
                    $query->where('id', $trainingCenterId);
                })
                ->where('role', 'owner')
                ->where('id', '!=', $user->id)
                ->get();

            // Combine both collections
            $recipients = $staffRecipients->merge($ownerRecipients);

            foreach ($recipients as $recipient) {
                Notification::create([
                    'user_id' => $recipient->id,
                    'training_center_id' => $trainingCenterId,
                    'type' => 'announcement',
                    'title' => 'New Announcement',
                    'message' => "{$user->full_name} posted: {$validated['title']}",
                    'data' => [
                        'announcement_id' => $announcement->id,
                        'author_id' => $user->id,
                        'author_name' => $user->full_name,
                        'author_role' => $user->role,
                    ],
                    'is_read' => false,
                ]);
            }

            return response()->json([
                'message' => 'Announcement created successfully',
                'announcement' => $announcement->load('author:id,first_name,last_name,email')
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['message' => 'Validation error', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Error creating announcement: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to create announcement'], 500);
        }
    }

    /**
     * Update an existing announcement
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'title' => 'sometimes|required|string|max:255',
                'content' => 'sometimes|required|string',
                'is_active' => 'sometimes|boolean',
            ]);

            $user = Auth::user();
            
            $trainingCenterId = $user->training_center_id ?? 
                               $user->training_center?->id ?? 
                               $user->belongs_to_training_center?->id;

            $announcement = Announcement::where('id', $id)
                ->where('training_center_id', $trainingCenterId)
                ->firstOrFail();

            $announcement->update($validated);

            return response()->json([
                'message' => 'Announcement updated successfully',
                'announcement' => $announcement->load('author:id,first_name,last_name,email')
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Announcement not found'], 404);
        } catch (\Exception $e) {
            Log::error('Error updating announcement: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to update announcement'], 500);
        }
    }

    /**
     * Delete an announcement
     */
    public function destroy($id)
    {
        try {
            $user = Auth::user();
            
            $trainingCenterId = $user->training_center_id ?? 
                               $user->training_center?->id ?? 
                               $user->belongs_to_training_center?->id;

            $announcement = Announcement::where('id', $id)
                ->where('training_center_id', $trainingCenterId)
                ->firstOrFail();

            $announcement->delete();

            return response()->json(['message' => 'Announcement deleted successfully']);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Announcement not found'], 404);
        } catch (\Exception $e) {
            Log::error('Error deleting announcement: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to delete announcement'], 500);
        }
    }

    /**
     * Get recent announcements (for notifications)
     */
    public function recent(Request $request)
    {
        try {
            $user = Auth::user();
            
            $trainingCenterId = $user->training_center_id ?? 
                               $user->training_center?->id ?? 
                               $user->belongs_to_training_center?->id;

            if (!$trainingCenterId) {
                return response()->json([]);
            }

            $limit = $request->input('limit', 5);

            $announcements = Announcement::where('training_center_id', $trainingCenterId)
                ->where('is_active', true)
                ->with('author:id,first_name,last_name,email')
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get();

            return response()->json($announcements);
        } catch (\Exception $e) {
            Log::error('Error loading recent announcements: ' . $e->getMessage());
            return response()->json([], 500);
        }
    }
}
