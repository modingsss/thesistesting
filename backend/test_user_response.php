<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

$user = User::where('email', 'jose@gmail.com')->first();

echo "=== USER RESPONSE TEST ===\n\n";
echo "User Email: " . $user->email . "\n";
echo "User Role: " . $user->role . "\n";
echo "Assigned Roles: " . implode(', ', $user->assigned_roles) . "\n\n";

echo "=== JSON RESPONSE ===\n";
$json = json_encode($user, JSON_PRETTY_PRINT);
echo $json . "\n";
?>
