<?php
/**
 * DEBUG SCRIPT: Check Staff Account Permissions
 * Run: php debug_staff_permissions.php
 */

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\DB;

echo "=== STAFF ACCOUNT PERMISSIONS DEBUG ===\n\n";

// Find all non-owner staff accounts
$staffAccounts = User::where('role', '!=', 'owner')
    ->where('is_admin', false)
    ->orderBy('created_at', 'desc')
    ->limit(10)
    ->get();

if ($staffAccounts->isEmpty()) {
    echo "❌ No staff accounts found.\n";
    exit;
}

echo "✓ Found " . $staffAccounts->count() . " staff accounts:\n\n";

foreach ($staffAccounts as $staff) {
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "Name: {$staff->first_name} {$staff->last_name}\n";
    echo "Email: {$staff->email}\n";
    echo "Role: {$staff->role}\n";
    echo "Training Center ID: {$staff->training_center_id}\n";
    echo "Status: {$staff->status}\n";
    
    // Get permissions
    $permissions = $staff->permissions()->pluck('name')->toArray();
    echo "\nPermissions (" . count($permissions) . "):\n";
    
    if (empty($permissions)) {
        echo "  ⚠️  NO PERMISSIONS ASSIGNED\n";
    } else {
        foreach ($permissions as $perm) {
            echo "  ✓ {$perm}\n";
        }
    }
    
    // Check for employees permissions
    $hasEmployeesView = in_array('employees_view', $permissions);
    $hasEmployeesManage = in_array('employees_manage', $permissions);
    $hasEmployeesApprove = in_array('employees_approve_reject', $permissions);
    
    echo "\nEmployees Access:\n";
    echo "  View:  " . ($hasEmployeesView ? "✓ YES" : "❌ NO") . "\n";
    echo "  Manage: " . ($hasEmployeesManage ? "✓ YES" : "❌ NO") . "\n";
    echo "  Approve: " . ($hasEmployeesApprove ? "✓ YES" : "❌ NO") . "\n";
    
    if (!$hasEmployeesView) {
        echo "\n⚠️  This account CANNOT view Staff Members!\n";
        echo "To fix: Assign 'employees_view' permission or recreate account with that permission checked.\n";
    }
    
    echo "\n";
}

echo "\n=== FIX RECOMMENDATION ===\n";
echo "If you don't see Staff Members even with proper permissions:\n";
echo "1. Check if logged-in account has 'employees_view' permission (see list above)\n";
echo "2. If not, either:\n";
echo "   a) Delete this account and create a new one with Staff Members checkboxes checked, OR\n";
echo "   b) Edit the account via dashboard and assign Staff Members permissions\n";
echo "3. Ensure at least one staff account exists with role: hr, hr_manager, manager, frontdesk, or finance\n";
echo "4. Check browser console (F12) for any API errors\n";
