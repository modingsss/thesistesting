<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

// Simulate the endpoint - get all employees for training center 2
$trainingCenterId = 2;

$employees = User::where('training_center_id', $trainingCenterId)
    ->whereIn('role', ['employee', 'hr', 'hr_manager', 'manager', 'finance', 'frontdesk'])
    ->select('id', 'first_name', 'last_name', 'email', 'phone', 'position', 'department', 'salary', 'hire_date', 'status', 'training_center_id', 'created_at', 'role')
    ->orderBy('created_at', 'desc')
    ->get()
    ->map(function ($user) {
        return [
            'id' => $user->id,
            'name' => $user->first_name . ' ' . $user->last_name,
            'first_name' => $user->first_name,
            'last_name' => $user->last_name,
            'email' => $user->email,
            'phone' => $user->phone,
            'position' => $user->position,
            'department' => $user->department,
            'salary' => $user->salary,
            'hire_date' => $user->hire_date,
            'status' => $user->status,
            'training_center_id' => $user->training_center_id,
            'role' => $user->role,
            'created_at' => $user->created_at,
        ];
    });

echo "=== API RESPONSE FOR /hr/employees (TC 2) ===\n\n";
echo "Total Employees: " . count($employees) . "\n\n";

foreach ($employees as $emp) {
    echo "ID: " . $emp['id'] . "\n";
    echo "Name: " . $emp['name'] . "\n";
    echo "Email: " . $emp['email'] . "\n";
    echo "Role: " . $emp['role'] . "\n";
    echo "---\n\n";
}

echo "\n=== JSON Response ===\n";
echo json_encode(['employees' => $employees], JSON_PRETTY_PRINT);
?>
