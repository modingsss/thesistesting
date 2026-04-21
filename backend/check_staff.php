<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

// Get all users with staff roles
$users = \App\Models\User::where('training_center_id', '!=', null)
    ->whereIn('role', ['employee', 'hr', 'hr_manager', 'manager', 'finance', 'frontdesk'])
    ->select('id', 'first_name', 'last_name', 'email', 'role', 'training_center_id', 'created_at')
    ->orderBy('created_at', 'desc')
    ->get();

echo "=== STAFF ACCOUNTS IN DATABASE ===\n\n";

if ($users->isEmpty()) {
    echo "❌ No staff accounts found\n";
} else {
    foreach ($users as $user) {
        echo "ID: " . $user->id . "\n";
        echo "Name: " . $user->first_name . " " . $user->last_name . "\n";
        echo "Email: " . $user->email . "\n";
        echo "Role: " . $user->role . "\n";
        echo "Training Center ID: " . $user->training_center_id . "\n";
        echo "Created: " . $user->created_at . "\n";
        echo "---\n\n";
    }
}

echo "\n=== TOTAL USERS ===\n";
$totalUsers = \App\Models\User::count();
echo "Total users in database: " . $totalUsers . "\n";

echo "\n=== ALL USERS ===\n";
$allUsers = \App\Models\User::select('id', 'first_name', 'last_name', 'email', 'role', 'training_center_id', 'created_at')->get();
foreach ($allUsers as $user) {
    echo $user->id . " | " . $user->first_name . " " . $user->last_name . " | " . $user->email . " | Role: " . $user->role . " | TC: " . ($user->training_center_id ?? 'NULL') . "\n";
}
?>
