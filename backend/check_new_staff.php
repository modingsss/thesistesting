<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

// Check the 2 newly created staff
$staff = User::whereIn('email', ['fuckingshit@gmail.com', 'jose@gmail.com'])->get();

echo "=== NEWLY CREATED STAFF ACCOUNTS ===\n\n";

foreach ($staff as $user) {
    /** @var User $user */
    echo "Email: " . $user->email . "\n";
    echo "Primary Role: " . $user->role . "\n";
    echo "Password Changed At: " . ($user->password_changed_at ?? 'NULL (needs password change)') . "\n";
    echo "Roles: " . implode(', ', $user->getRoleNames()->toArray()) . "\n";
    echo "---\n\n";
}
?>
