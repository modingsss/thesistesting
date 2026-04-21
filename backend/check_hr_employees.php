<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\HrEmployee;
use App\Models\User;

echo "=== HR EMPLOYEES TABLE ===\n\n";
$hrEmployees = HrEmployee::where('training_center_id', 2)->get();
echo "Total HrEmployee records for TC 2: " . count($hrEmployees) . "\n\n";

foreach ($hrEmployees as $emp) {
    echo "ID: " . $emp->id . "\n";
    echo "Name: " . $emp->name . "\n";
    echo "Email: " . $emp->email . "\n";
    echo "Training Center ID: " . $emp->training_center_id . "\n";
    echo "---\n\n";
}

echo "\n=== STAFF USERS TABLE (for comparison) ===\n";
$staffUsers = User::where('training_center_id', 2)
    ->whereIn('role', ['employee', 'hr', 'hr_manager', 'manager', 'finance', 'frontdesk'])
    ->get();
echo "Total User records for TC 2: " . count($staffUsers) . "\n\n";

foreach ($staffUsers as $user) {
    echo "ID: " . $user->id . "\n";
    echo "Name: " . $user->first_name . " " . $user->last_name . "\n";
    echo "Email: " . $user->email . "\n";
    echo "Role: " . $user->role . "\n";
    
    // Check if has HrEmployee record
    $hrEmp = HrEmployee::where('email', $user->email)
        ->where('training_center_id', 2)
        ->first();
    echo "Has HrEmployee: " . ($hrEmp ? "YES (ID: " . $hrEmp->id . ")" : "NO") . "\n";
    echo "---\n\n";
}
?>
