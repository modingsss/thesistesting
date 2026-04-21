<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "=== CHECKING EmployeeController::index() LOGIC ===\n\n";

// Simulate owner login
$ownerUser = User::find(5); // mohammedgkhan10@gmail.com
echo "Owner: " . $ownerUser->email . "\n";
echo "Owner Role: " . $ownerUser->role . "\n";
echo "Owner is Owner: " . ($ownerUser->isOwner() ? 'YES' : 'NO') . "\n\n";

// Simulate getTrainingCenterId logic
if ($ownerUser->isOwner()) {
    $trainingCenterId = $ownerUser->trainingCenter?->id;
    echo "Training Center ID (via relationship): " . ($trainingCenterId ?? 'NULL') . "\n\n";
} else {
    $trainingCenterId = $ownerUser->training_center_id;
    echo "Training Center ID (direct): " . ($trainingCenterId ?? 'NULL') . "\n\n";
}

if (!$trainingCenterId) {
    echo "ERROR: Training Center ID is NULL!\n";
    exit;
}

// Now query employees
$employees = User::where('training_center_id', $trainingCenterId)
    ->whereIn('role', ['employee', 'hr', 'hr_manager', 'manager', 'finance', 'frontdesk'])
    ->select('id', 'first_name', 'last_name', 'email', 'phone', 'position', 'department', 'salary', 'hire_date', 'status', 'training_center_id', 'created_at', 'role')
    ->orderBy('created_at', 'desc')
    ->get();

echo "=== EMPLOYEES FOUND: " . count($employees) . " ===\n\n";
foreach ($employees as $emp) {
    echo "[" . $emp->id . "] " . $emp->first_name . " " . $emp->last_name . " (" . $emp->role . ")\n";
}

echo "\n=== RAW QUERY ===\n";
echo User::where('training_center_id', $trainingCenterId)
    ->whereIn('role', ['employee', 'hr', 'hr_manager', 'manager', 'finance', 'frontdesk'])
    ->toSql() . "\n";
?>
