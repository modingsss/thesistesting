<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Hash;

$email = 'mohammedgkhan10@gmail.com';
$user = \App\Models\User::where('email', $email)->first();

if ($user) {
    echo "User found: " . $user->email . "\n";
    echo "Password hash: " . substr($user->password, 0, 20) . "...\n";
    
    $testPassword = 'M12345678';
    $passwordMatches = Hash::check($testPassword, $user->password);
    echo "Password 'M12345678' matches: " . ($passwordMatches ? 'YES' : 'NO') . "\n";
    
    // Let's set a known password
    $user->password = Hash::make('password123');
    $user->save();
    echo "Updated password to: password123\n";
} else {
    echo "User not found\n";
}
