<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\HrEmployee;
use Carbon\Carbon;

echo "=== SYNCING STAFF TO HR EMPLOYEES TABLE ===\n\n";

// Get all staff for training center 2
$staffUsers = User::where('training_center_id', 2)
    ->whereIn('role', ['employee', 'hr', 'hr_manager', 'manager', 'finance', 'frontdesk'])
    ->get();

$synced = 0;
$skipped = 0;

foreach ($staffUsers as $user) {
    // Check if HrEmployee record already exists
    $existing = HrEmployee::where('email', $user->email)
        ->where('training_center_id', 2)
        ->first();
    
    if ($existing) {
        echo "✓ SKIP: " . $user->first_name . " " . $user->last_name . " (already exists)\n";
        $skipped++;
    } else {
        // Create HrEmployee record
        HrEmployee::create([
            'training_center_id' => 2,
            'name' => trim($user->first_name . ' ' . $user->last_name),
            'email' => $user->email,
            'phone' => $user->phone ?? '',
            'department' => $user->department ?? 'General',
            'position' => $user->position ?? 'Staff',
            'salary' => $user->salary ?? 0,
            'hire_date' => Carbon::today()->toDateString(),
            'status' => $user->status ?? 'active',
        ]);
        echo "✓ SYNCED: " . $user->first_name . " " . $user->last_name . " (" . $user->role . ")\n";
        $synced++;
    }
}

echo "\n=== SYNC COMPLETE ===\n";
echo "Synced: " . $synced . "\n";
echo "Skipped: " . $skipped . "\n";

echo "\n=== FINAL HR EMPLOYEES COUNT ===\n";
$total = HrEmployee::where('training_center_id', 2)->count();
echo "Total HrEmployee records for TC 2: " . $total . "\n";
?>
