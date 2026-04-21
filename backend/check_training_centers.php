<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== TRAINING CENTERS ===\n\n";
$centers = \App\Models\TrainingCenter::with('user')->get();

foreach ($centers as $center) {
    echo "ID: " . $center->id . "\n";
    echo "Name: " . $center->center_name . "\n";
    echo "User ID: " . $center->user_id . "\n";
    echo "Owner: " . ($center->user ? $center->user->first_name . " " . $center->user->last_name : "NONE") . "\n";
    echo "Owner Email: " . ($center->user ? $center->user->email : "NONE") . "\n";
    echo "Status: " . $center->status . "\n";
    echo "---\n\n";
}

echo "\n=== USER → TRAINING CENTER MAPPING ===\n";
$users = \App\Models\User::with('trainingCenter')->get();
foreach ($users as $user) {
    if ($user->isOwner() || $user->role === 'owner') {
        echo "User ID " . $user->id . " (" . $user->email . ") - Training Center: " . ($user->trainingCenter ? "ID " . $user->trainingCenter->id : "NULL") . "\n";
    }
}
?>
