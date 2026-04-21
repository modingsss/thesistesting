<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "=== COMPREHENSIVE VERIFICATION ===\n\n";

// Test 1: Check staff account exists
echo "✓ TEST 1: Check staff account exists\n";
$user = User::where('email', 'jose@gmail.com')->first();
if (!$user) {
    echo "  ❌ FAILED: User not found\n";
    exit;
}
echo "  ✓ User found: " . $user->email . "\n\n";

// Test 2: Check password_changed_at is NULL
echo "✓ TEST 2: Check password_changed_at is NULL (for modal)\n";
if ($user->password_changed_at !== null) {
    echo "  ❌ FAILED: password_changed_at is " . $user->password_changed_at . "\n";
    exit;
}
echo "  ✓ password_changed_at is NULL (modal WILL show)\n\n";

// Test 3: Check assigned roles include finance
echo "✓ TEST 3: Check assigned roles include 'finance'\n";
$roles = $user->assigned_roles;
if (!in_array('finance', $roles)) {
    echo "  ❌ FAILED: Finance role not found. Roles: " . implode(', ', $roles) . "\n";
    exit;
}
echo "  ✓ Finance role found in assigned_roles: " . implode(', ', $roles) . "\n\n";

// Test 4: Simulate /user endpoint response
echo "✓ TEST 4: Simulate /user endpoint response\n";
$userJson = $user->toJson();
$decoded = json_decode($userJson, true);
if (!isset($decoded['assigned_roles'])) {
    echo "  ❌ FAILED: assigned_roles not in JSON response\n";
    echo "  Available keys: " . implode(', ', array_keys($decoded)) . "\n";
    exit;
}
echo "  ✓ JSON includes assigned_roles: " . implode(', ', $decoded['assigned_roles']) . "\n\n";

// Test 5: Check login request would return requires_password_change
echo "✓ TEST 5: Check login response would include requires_password_change\n";
$requiresChange = !$user->is_admin && $user->password_changed_at === null;
if (!$requiresChange) {
    echo "  ❌ FAILED: requires_password_change would be FALSE\n";
    exit;
}
echo "  ✓ requires_password_change = TRUE\n\n";

echo "=== ALL TESTS PASSED ===\n";
echo "\nTo complete the setup:\n";
echo "1. Refresh your browser completely (Ctrl+F5)\n";
echo "2. Clear browser localStorage if needed\n";
echo "3. Log in with: jose@gmail.com\n";
echo "4. You should see:\n";
echo "   - Password change modal on the dashboard\n";
echo "   - Finance button in the sidebar\n";
?>
