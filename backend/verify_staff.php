<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

// Check the 2 newly created staff
$staff = User::whereIn('email', ['fuckingshit@gmail.com', 'jose@gmail.com'])->get();

echo "=== STAFF ACCOUNT DETAILS ===\n\n";

foreach ($staff as $user) {
    echo "Email: " . $user->email . "\n";
    echo "is_admin: " . ($user->is_admin ? 'TRUE' : 'FALSE') . "\n";
    echo "is_verified: " . ($user->is_verified ? 'TRUE' : 'FALSE') . "\n";
    echo "password_changed_at: " . ($user->password_changed_at ?? 'NULL') . "\n";
    
    // Simulate login check
    $requiresPasswordChange = !$user->is_admin && $user->password_changed_at === null;
    echo "REQUIRES_PASSWORD_CHANGE: " . ($requiresPasswordChange ? 'YES' : 'NO') . "\n";
    echo "---\n\n";
}
?>
