<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Hash;
use App\Models\User;

// Simulate login for the newly created staff account
$user = User::where('email', 'jose@gmail.com')->first();

echo "=== SIMULATING LOGIN FOR: " . $user->email . " ===\n\n";

echo "User Details:\n";
echo "- ID: " . $user->id . "\n";
echo "- is_admin: " . ($user->is_admin ? 'TRUE' : 'FALSE') . "\n";
echo "- is_verified: " . ($user->is_verified ? 'TRUE' : 'FALSE') . "\n";
echo "- password_changed_at: " . ($user->password_changed_at ?? 'NULL') . "\n";
echo "- isAdmin(): " . ($user->isAdmin() ? 'TRUE' : 'FALSE') . "\n\n";

// Check the login response logic
$isAdmin = $user->is_admin;
$passwordChangedAt = $user->password_changed_at;

$requiresPasswordChange = !$isAdmin && $passwordChangedAt === null;

echo "Login Response Logic:\n";
echo "- requires_password_change = !is_admin && password_changed_at === null\n";
echo "- requires_password_change = !" . ($isAdmin ? 'TRUE' : 'FALSE') . " && " . ($passwordChangedAt === null ? 'NULL' : $passwordChangedAt) . " === null\n";
echo "- requires_password_change = " . ($requiresPasswordChange ? 'TRUE' : 'FALSE') . "\n";
?>
