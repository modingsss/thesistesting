<?php
/**
 * Comprehensive system verification script
 * Tests account creation, leave validation, and payroll calculations
 */

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/bootstrap/app.php';

use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\HrEmployee;
use App\Models\HrLeaveBalance;
use App\Http\Controllers\Api\PayrollController;
use Carbon\Carbon;

echo "=== COMPREHENSIVE SYSTEM VERIFICATION ===\n\n";

// Test 1: Check database schema
echo "TEST 1: Database Schema Verification\n";
echo "--------------------------------------\n";

$schemasValid = true;

// Check users table has sex column
$usersColumns = DB::select("SHOW COLUMNS FROM users");
$hasSex = collect($usersColumns)->contains(fn($col) => $col->Field === 'sex');
echo "✓ Users table has 'sex' column: " . ($hasSex ? "YES\n" : "NO\n");
$schemasValid = $schemasValid && $hasSex;

// Check hr_employees table has sex column
$hrColumns = DB::select("SHOW COLUMNS FROM hr_employees");
$hasHrSex = collect($hrColumns)->contains(fn($col) => $col->Field === 'sex');
echo "✓ HR Employees table has 'sex' column: " . ($hasHrSex ? "YES\n" : "NO\n");
$schemasValid = $schemasValid && $hasHrSex;

// Check leave balances table exists
$tables = DB::select("SHOW TABLES LIKE 'hr_leave_balances'");
echo "✓ Leave Balances table exists: " . (count($tables) > 0 ? "YES\n" : "NO\n");

echo "\n";

// Test 2: Create test user with gender
echo "TEST 2: Account Creation with Gender\n";
echo "-------------------------------------\n";

$testEmail = 'test_gender_' . time() . '@test.com';
$testUser = null;

try {
    $testUser = User::create([
        'first_name' => 'Test',
        'last_name' => 'Male',
        'email' => $testEmail,
        'password' => bcrypt('password123'),
        'sex' => 'male',
        'role' => 'employee',
        'training_center_id' => 1,
    ]);
    
    echo "✓ User created successfully with email: $testEmail\n";
    echo "  - ID: {$testUser->id}\n";
    echo "  - Gender: {$testUser->sex}\n";
    echo "  - Role: {$testUser->role}\n";
} catch (\Exception $e) {
    echo "✗ Failed to create user: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 3: Verify gender in database
echo "TEST 3: Verify Gender Storage in Database\n";
echo "-----------------------------------------\n";

if ($testUser) {
    $dbUser = DB::table('users')->find($testUser->id);
    echo "✓ User retrieved from database:\n";
    echo "  - Email: {$dbUser->email}\n";
    echo "  - Stored Gender: {$dbUser->sex}\n";
    echo "  - Gender Match: " . ($dbUser->sex === 'male' ? "YES\n" : "NO\n");
}

echo "\n";

// Test 4: Test leave type gender eligibility
echo "TEST 4: Gender-Based Leave Type Eligibility\n";
echo "-------------------------------------------\n";

$maleTypes = HrLeaveBalance::allTypesForSex('male');
$femaleTypes = HrLeaveBalance::allTypesForSex('female');

echo "✓ Male employee leave types:\n";
foreach ($maleTypes as $type) {
    echo "  - " . HrLeaveBalance::getLabel($type) . "\n";
}

echo "\n✓ Female employee leave types:\n";
foreach ($femaleTypes as $type) {
    echo "  - " . HrLeaveBalance::getLabel($type) . "\n";
}

echo "\n✓ Gender-specific leave eligibility:\n";
echo "  - Male can access 'paternity_leave': " . (HrLeaveBalance::isLeaveTypeEligibleForSex('paternity_leave', 'male') ? "YES\n" : "NO\n");
echo "  - Male can access 'maternity_leave': " . (HrLeaveBalance::isLeaveTypeEligibleForSex('maternity_leave', 'male') ? "YES\n" : "NO\n");
echo "  - Female can access 'maternity_leave': " . (HrLeaveBalance::isLeaveTypeEligibleForSex('maternity_leave', 'female') ? "YES\n" : "NO\n");
echo "  - Female can access 'paternity_leave': " . (HrLeaveBalance::isLeaveTypeEligibleForSex('paternity_leave', 'female') ? "YES\n" : "NO\n");

echo "\n";

// Test 5: Test Philippine statutory deductions
echo "TEST 5: Philippine Statutory Deductions Calculation\n";
echo "--------------------------------------------------\n";

$controller = new PayrollController();

// Test case 1: Low salary (non-taxable)
$reflection = new ReflectionClass($controller);
$method = $reflection->getMethod('calculatePhilippineStatutoryDeductions');
$method->setAccessible(true);

$testCases = [
    [
        'monthlySalary' => 15000,
        'grossEarnings' => 7500,
        'payPeriod' => 'Feb 11-25 (11-25)',
        'label' => 'Low Salary (Non-taxable)',
    ],
    [
        'monthlySalary' => 50000,
        'grossEarnings' => 25000,
        'payPeriod' => 'Feb 26-Mar 10 (26-10)',
        'label' => 'Mid-range Salary',
    ],
    [
        'monthlySalary' => 100000,
        'grossEarnings' => 50000,
        'payPeriod' => 'Feb 26-Mar 10 (26-10)',
        'label' => 'High Salary (Taxable)',
    ],
];

foreach ($testCases as $test) {
    echo "Case: {$test['label']}\n";
    echo "  Input: Monthly Salary = ₱" . number_format($test['monthlySalary'], 2) . ", Gross = ₱" . number_format($test['grossEarnings'], 2) . "\n";
    
    $result = $method->invoke($controller, $test['monthlySalary'], $test['grossEarnings'], $test['payPeriod']);
    
    echo "  Results (per pay period):\n";
    echo "    - SSS: ₱" . number_format($result['sss'], 2) . "\n";
    echo "    - PhilHealth: ₱" . number_format($result['philhealth'], 2) . "\n";
    echo "    - Pag-IBIG: ₱" . number_format($result['pagibig'], 2) . "\n";
    echo "    - Withholding Tax: ₱" . number_format($result['withholding_tax'], 2) . "\n";
    echo "    - Total Deductions: ₱" . number_format($result['total'], 2) . "\n";
    
    $basis = $result['basis'];
    echo "  Basis:\n";
    echo "    - Country: {$basis['country']}\n";
    echo "    - Is Taxable (annual): {$basis['is_taxable']}\n";
    echo "    - Annual Taxable Compensation: ₱" . number_format($basis['annualized_taxable_compensation'], 2) . "\n";
    
    if ($basis['sss']) {
        echo "    - SSS Law: {$basis['sss']['law']}\n";
        echo "      MSC: ₱" . number_format($basis['sss']['monthly_salary_credit'], 2) . " (Rate: {$basis['sss']['employee_rate']})\n";
    }
    
    if ($basis['philhealth']) {
        echo "    - PhilHealth Law: {$basis['philhealth']['law']}\n";
        echo "      Base: ₱" . number_format($basis['philhealth']['premium_base'], 2) . " (Rate: {$basis['philhealth']['employee_share_rate']})\n";
    }
    
    if ($basis['pagibig']) {
        echo "    - Pag-IBIG Rate Applied: {$basis['pagibig']['selected_employee_rate']}\n";
    }
    
    echo "\n";
}

echo "\n";

// Test 6: Database integrity check
echo "TEST 6: Database Integrity Check\n";
echo "--------------------------------\n";

$userCount = DB::table('users')->count();
$hrEmployeeCount = DB::table('hr_employees')->count();
$leaveRequestCount = DB::table('hr_leave_requests')->count();
$leaveBalanceCount = DB::table('hr_leave_balances')->count();

echo "✓ Total records by table:\n";
echo "  - Users: $userCount\n";
echo "  - HR Employees: $hrEmployeeCount\n";
echo "  - Leave Requests: $leaveRequestCount\n";
echo "  - Leave Balances: $leaveBalanceCount\n";

// Check users with gender populated
$usersWithGender = DB::table('users')->whereNotNull('sex')->count();
echo "\n✓ Users with gender populated: $usersWithGender / $userCount\n";

echo "\n";

// Test 7: Sample leave balance data
echo "TEST 7: Leave Balance Records Sample\n";
echo "-----------------------------------\n";

$balances = DB::table('hr_leave_balances')->limit(3)->get();
echo "Sample leave balances:\n";
foreach ($balances as $balance) {
    echo "  - Employee #{$balance->employee_id}: {$balance->leave_type}\n";
    echo "    Entitled: {$balance->entitled_days}, Used: {$balance->used_days}\n";
}

echo "\n";

// Test 8: Cleanup
echo "TEST 8: Cleanup\n";
echo "----------------\n";

if ($testUser) {
    $testUser->delete();
    echo "✓ Test user cleaned up\n";
}

echo "\n=== VERIFICATION COMPLETE ===\n";
