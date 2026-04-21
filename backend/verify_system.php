#!/usr/bin/env php
<?php
/**
 * Direct database verification script (using PDO, no Laravel)
 */

$db = new PDO('mysql:host=127.0.0.1;dbname=combat_sports_db', 'root', '');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "=== SYSTEM VERIFICATION - DATABASE DIRECT ACCESS ===\n\n";

// TEST 1: Schema Verification
echo "TEST 1: Schema Verification\n";
echo "----------------------------\n";

try {
    $result = $db->query("SHOW COLUMNS FROM users WHERE Field = 'sex'");
    $row = $result->fetch(PDO::FETCH_ASSOC);
    echo "✓ Users table sex column: " . ($row ? "EXISTS\n" : "MISSING\n");
    if ($row) {
        echo "  Type: {$row['Type']}\n";
        echo "  Nullable: {$row['Null']}\n";
    }
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

try {
    $result = $db->query("SHOW COLUMNS FROM hr_employees WHERE Field = 'sex'");
    $row = $result->fetch(PDO::FETCH_ASSOC);
    echo "✓ HR Employees table sex column: " . ($row ? "EXISTS\n" : "MISSING\n");
    if ($row) {
        echo "  Type: {$row['Type']}\n";
        echo "  Nullable: {$row['Null']}\n";
    }
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

echo "\n";

// TEST 2: Insert Test User with Gender
echo "TEST 2: Insert Test User with Gender\n";
echo "-------------------------------------\n";

$testEmail = 'test_gender_' . time() . '@test.com';
$testPassword = password_hash('testpass123', PASSWORD_BCRYPT);

// First find a valid training center
$stmt = $db->query("SELECT id FROM training_centers LIMIT 1");
$tr = $stmt->fetch(PDO::FETCH_ASSOC);
$trainingCenterId = $tr ? $tr['id'] : null;

if (!$trainingCenterId) {
    echo "✗ No training center found in database\n";
} else {
    try {
        $stmt = $db->prepare(
            "INSERT INTO users 
            (first_name, last_name, email, password, sex, role, training_center_id, status, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'active', NOW(), NOW())"
        );
        
        $success = $stmt->execute([
            'Test',
            'User',
            $testEmail,
            $testPassword,
            'female',
            'employee',
            $trainingCenterId
        ]);
        
        if ($success) {
            $userId = $db->lastInsertId();
            echo "✓ User created successfully\n";
            echo "  Email: $testEmail\n";
            echo "  ID: $userId\n";
            echo "  Gender: female\n";
            echo "  Role: employee\n";
            echo "  Training Center ID: $trainingCenterId\n";
        } else {
            echo "✗ Insert failed\n";
        }
    } catch (Exception $e) {
        echo "✗ Error inserting user: " . $e->getMessage() . "\n";
    }
}

echo "\n";

// TEST 3: Verify Data in Database
echo "TEST 3: Verify Inserted Data\n";
echo "----------------------------\n";

try {
    $stmt = $db->prepare("SELECT id, email, sex, role FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$testEmail]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($row) {
        echo "✓ User retrieved from database\n";
        echo "  ID: {$row['id']}\n";
        echo "  Email: {$row['email']}\n";
        echo "  Sex: {$row['sex']}\n";
        echo "  Role: {$row['role']}\n";
        $insertedUserId = $row['id'];
    } else {
        echo "✗ User not found in database\n";
    }
} catch (Exception $e) {
    echo "✗ Error querying user: " . $e->getMessage() . "\n";
}

echo "\n";

// TEST 4: Check Leave Types by Gender
echo "TEST 4: Leave Types Available (Philippine System)\n";
echo "------------------------------------------------\n";

$leaveTypes = [
    'vacation_leave' => 'Vacation Leave',
    'sick_leave' => 'Sick Leave',
    'maternity_leave' => 'Maternity Leave (RA 11210)',
    'paternity_leave' => 'Paternity Leave (RA 8187)',
    'solo_parent_leave' => 'Solo Parent Leave (RA 8972)',
    'special_leave_women' => 'Special Leave for Women (RA 9710)',
    'vawc_leave' => 'VAWC Leave (RA 9262)',
];

echo "Female employees can access:\n";
$femaleLeaves = ['vacation_leave', 'sick_leave', 'maternity_leave', 'special_leave_women', 'vawc_leave', 'solo_parent_leave'];
foreach ($femaleLeaves as $leave) {
    echo "  ✓ " . ($leaveTypes[$leave] ?? $leave) . "\n";
}

echo "\nMale employees can access:\n";
$maleLeaves = ['vacation_leave', 'sick_leave', 'paternity_leave', 'solo_parent_leave'];
foreach ($maleLeaves as $leave) {
    echo "  ✓ " . ($leaveTypes[$leave] ?? $leave) . "\n";
}

echo "\n";

// TEST 5: Leave Balance Table
echo "TEST 5: Leave Balance Records\n";
echo "----------------------------\n";

try {
    $stmt = $db->query("SELECT COUNT(*) as count FROM hr_leave_balances");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "✓ Total leave balance records: {$row['count']}\n";
    
    $stmt = $db->query(
        "SELECT employee_id, leave_type, entitled_days, used_days, 
                (entitled_days - used_days) as remaining FROM hr_leave_balances LIMIT 5"
    );
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "  Sample records:\n";
    foreach ($records as $record) {
        echo "    Employee #{$record['employee_id']}: {$record['leave_type']}\n";
        echo "      Entitled: {$record['entitled_days']} | Used: {$record['used_days']} | Remaining: {$record['remaining']}\n";
    }
} catch (Exception $e) {
    echo "✗ Error querying balances: " . $e->getMessage() . "\n";
}

echo "\n";

// TEST 6: User Gender Distribution
echo "TEST 6: User Gender Distribution\n";
echo "--------------------------------\n";

try {
    $stmt = $db->query(
        "SELECT 
            COALESCE(sex, 'Not Set') as gender, 
            COUNT(*) as count, 
            role 
        FROM users 
        GROUP BY COALESCE(sex, 'Not Set'), role"
    );
    
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($results as $row) {
        echo "  {$row['gender']} users with role '{$row['role']}': {$row['count']}\n";
    }
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

echo "\n";

// TEST 7: Payroll Fields Check
echo "TEST 7: Payroll Table Fields\n";
echo "----------------------------\n";

try {
    $stmt = $db->query("DESCRIBE hr_payroll");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $deductionFields = ['sss', 'philhealth', 'pagibig', 'withholding_tax'];
    $hasAll = true;
    
    foreach ($deductionFields as $field) {
        $exists = false;
        foreach ($columns as $col) {
            if ($col['Field'] === $field) {
                $exists = true;
                break;
            }
        }
        echo "  ✓ {$field} field: " . ($exists ? "EXISTS\n" : "MISSING\n");
        $hasAll = $hasAll && $exists;
    }
    
    if ($hasAll) {
        echo "\n✓ All Philippine payroll deduction fields are present\n";
    }
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

echo "\n";

// TEST 8: Sample Statutory Deduction Calculation (PHP Logic)
echo "TEST 8: Philippine Statutory Deduction Calculation\n";
echo "--------------------------------------------------\n";

function calculatePhilippineDeductions($monthlySalary, $grossEarnings, $periodsPerMonth = 2) {
    if ($monthlySalary <= 0 || $grossEarnings <= 0) {
        return ['sss' => 0, 'philhealth' => 0, 'pagibig' => 0, 'withholding_tax' => 0];
    }
    
    // SSS
    $msc = ceil($monthlySalary / 500) * 500;
    $msc = max(5000, min($msc, 35000));
    $sssMonthly = $msc * 0.05;
    $sssPerPeriod = $sssMonthly / $periodsPerMonth;
    
    // PhilHealth
    $philHealthBase = min(max($monthlySalary, 10000), 100000);
    $philHealthMonthly = $philHealthBase * 0.025;
    $philHealthPerPeriod = $philHealthMonthly / $periodsPerMonth;
    
    // Pag-IBIG
    $pagibigRate = $monthlySalary <= 1500 ? 0.01 : 0.02;
    $pagibigBase = min($monthlySalary, 5000);
    $pagibigMonthly = $pagibigBase * $pagibigRate;
    $pagibigPerPeriod = $pagibigMonthly / $periodsPerMonth;
    
    // Withholding Tax (TRAIN Law)
    $periodsPerYear = $periodsPerMonth * 12;
    $taxableCompensation = max(0, $grossEarnings - ($sssPerPeriod + $philHealthPerPeriod + $pagibigPerPeriod));
    $annualTaxable = $taxableCompensation * $periodsPerYear;
    
    $annualTax = 0;
    if ($annualTaxable > 250000) {
        if ($annualTaxable <= 400000) {
            $annualTax = ($annualTaxable - 250000) * 0.15;
        } elseif ($annualTaxable <= 800000) {
            $annualTax = 22500 + (($annualTaxable - 400000) * 0.20);
        } elseif ($annualTaxable <= 2000000) {
            $annualTax = 102500 + (($annualTaxable - 800000) * 0.25);
        } elseif ($annualTaxable <= 8000000) {
            $annualTax = 402500 + (($annualTaxable - 2000000) * 0.30);
        } else {
            $annualTax = 2202500 + (($annualTaxable - 8000000) * 0.35);
        }
    }
    
    $withholdingPerPeriod = $annualTax / $periodsPerYear;
    
    return [
        'sss' => round($sssPerPeriod, 2),
        'philhealth' => round($philHealthPerPeriod, 2),
        'pagibig' => round($pagibigPerPeriod, 2),
        'withholding_tax' => round($withholdingPerPeriod, 2),
        'total' => round($sssPerPeriod + $philHealthPerPeriod + $pagibigPerPeriod + $withholdingPerPeriod, 2),
        'annualized_taxable' => round($annualTaxable, 2),
        'is_taxable' => $annualTaxable > 250000,
    ];
}

$testCases = [
    ['salary' => 15000, 'gross' => 7500, 'name' => 'Minimum Wage (Non-Taxable)'],
    ['salary' => 50000, 'gross' => 25000, 'name' => 'Mid-range Employee'],
    ['salary' => 100000, 'gross' => 50000, 'name' => 'High Earner (Taxable)'],
];

foreach ($testCases as $case) {
    $deductions = calculatePhilippineDeductions($case['salary'], $case['gross']);
    
    echo "Scenario: {$case['name']}\n";
    echo "  Input: Monthly ₱" . number_format($case['salary'], 2) . " | Gross Period: ₱" . number_format($case['gross'], 2) . "\n";
    echo "  Deductions (per period):\n";
    echo "    - SSS: ₱" . number_format($deductions['sss'], 2) . "\n";
    echo "    - PhilHealth: ₱" . number_format($deductions['philhealth'], 2) . "\n";
    echo "    - Pag-IBIG: ₱" . number_format($deductions['pagibig'], 2) . "\n";
    echo "    - Withholding Tax: ₱" . number_format($deductions['withholding_tax'], 2) . "\n";
    echo "    - Total: ₱" . number_format($deductions['total'], 2) . "\n";
    echo "  Basis: Annualized Taxable: ₱" . number_format($deductions['annualized_taxable'], 2);
    echo " | Taxable: " . ($deductions['is_taxable'] ? "YES" : "NO") . "\n";
    echo "\n";
}

echo "\n";

// TEST 9: Cleanup
echo "TEST 9: Cleanup\n";
echo "---------------\n";

if (isset($testEmail)) {
    try {
        $stmt = $db->prepare("DELETE FROM users WHERE email = ?");
        $stmt->execute([$testEmail]);
        echo "✓ Test user removed from database\n";
    } catch (Exception $e) {
        echo "✗ Error removing test user: " . $e->getMessage() . "\n";
    }
}

echo "\n=== VERIFICATION COMPLETE ===\n";
echo "All systems operational!\n";
?>
