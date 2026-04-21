<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Hash;

$email = 'mohammedgkhan10@gmail.com';
$user = \App\Models\User::where('email', $email)->first();

if ($user) {
    echo "User found: " . $user->email . "\n";
    
    // Set the correct password hash
    $user->password = Hash::make('M12345678');
    $user->save();
    echo "✅ Password updated to M12345678\n";
    
    // Verify it works
    $testPassword = 'M12345678';
    $passwordMatches = Hash::check($testPassword, $user->password);
    echo "✅ Verification test: " . ($passwordMatches ? 'PASSED' : 'FAILED') . "\n";
    
    // Check training center
    $trainingCenter = $user->trainingCenter;
    if ($trainingCenter) {
        echo "✅ Training Center: " . $trainingCenter->center_name . "\n";
        echo "✅ Status: " . $trainingCenter->status . "\n";
    } else {
        echo "❌ No training center found\n";
    }
} else {
    echo "❌ User not found\n";
}
?>
