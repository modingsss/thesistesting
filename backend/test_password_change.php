<?php
require 'vendor/autoload.php';

$dotenv = \Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

require 'bootstrap/app.php';
$app = require_once 'bootstrap/app.php';

// Check if password_changed_at is in fillable
$user = new \App\Models\User();
$fillable = $user->getFillable();

echo "=== User Model Fillable Array ===\n";
if (in_array('password_changed_at', $fillable)) {
    echo "✅ password_changed_at IS in fillable array\n";
} else {
    echo "❌ password_changed_at NOT in fillable array\n";
}

echo "\nAll fillable fields:\n";
foreach ($fillable as $field) {
    echo "  - $field\n";
}

// Now test the actual update
echo "\n=== TESTING PASSWORD CHANGE ===\n";

$user = \App\Models\User::where('email', 'fuckingshit@gmail.com')->first();

if (!$user) {
    echo "❌ User not found\n";
    exit;
}

echo "Before:\n";
echo "  Email: {$user->email}\n";
echo "  Password changed at: " . ($user->password_changed_at ?: "NULL") . "\n";

// Update
$user->update([
    'password' => \Illuminate\Support\Facades\Hash::make('TestPass123'),
    'password_changed_at' => \Carbon\Carbon::now(),
]);

$user->refresh();

echo "\nAfter:\n";
echo "  Password changed at: " . ($user->password_changed_at ?: "NULL") . "\n";

if ($user->password_changed_at) {
    echo "\n✅ SUCCESS: password_changed_at was updated!\n";
} else {
    echo "\n❌ FAILED: password_changed_at is still NULL\n";
}
?>
