<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\Announcement;
use App\Models\User;
use App\Models\Notification;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Get all existing announcements
        $announcements = Announcement::with('author')->get();

        foreach ($announcements as $announcement) {
            // Find all owners and managers in the same training center
            // Get staff/managers who belong to this training center
            $staffRecipients = User::where('training_center_id', $announcement->training_center_id)
                ->whereIn('role', ['manager', 'frontdesk', 'finance', 'hr'])
                ->where('id', '!=', $announcement->author_id)
                ->get();

            // Get owner who owns this training center
            $ownerRecipients = User::whereHas('trainingCenter', function($query) use ($announcement) {
                    $query->where('id', $announcement->training_center_id);
                })
                ->where('role', 'owner')
                ->where('id', '!=', $announcement->author_id)
                ->get();

            // Combine both collections
            $recipients = $staffRecipients->merge($ownerRecipients);

            foreach ($recipients as $recipient) {
                // Check if notification already exists
                $exists = Notification::where('user_id', $recipient->id)
                    ->where('type', 'announcement')
                    ->whereJsonContains('data->announcement_id', $announcement->id)
                    ->exists();

                if (!$exists) {
                    Notification::create([
                        'user_id' => $recipient->id,
                        'training_center_id' => $announcement->training_center_id,
                        'type' => 'announcement',
                        'title' => 'New Announcement',
                        'message' => ($announcement->author ? $announcement->author->full_name : 'Staff') . " posted: {$announcement->title}",
                        'data' => [
                            'announcement_id' => $announcement->id,
                            'author_id' => $announcement->author_id,
                            'author_name' => $announcement->author ? $announcement->author->full_name : 'Unknown',
                            'author_role' => $announcement->author?->role ?? 'staff',
                        ],
                        'is_read' => false,
                        'created_at' => $announcement->created_at,
                        'updated_at' => $announcement->created_at,
                    ]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove all announcement notifications that were backfilled
        // We can't easily distinguish backfilled ones from new ones,
        // so we'll just leave them in the down migration
    }
};
