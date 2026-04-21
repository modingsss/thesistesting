<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\TrainingCenter;

echo "═══════════════════════════════════════════════════════════════\n";
echo "TRAINING CENTER MEMBER VISIBILITY REQUIREMENTS\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

$allCenters = TrainingCenter::all();
echo "Total Training Centers in Database: " . $allCenters->count() . "\n\n";

foreach ($allCenters as $center) {
    echo "┌────────────────────────────────────────────────────────────\n";
    echo "│ CENTER: " . $center->center_name . " (ID: " . $center->id . ")\n";
    echo "├────────────────────────────────────────────────────────────\n";
    echo "│ Status: " . $center->status . "\n";
    
    // Check each requirement
    $hasApproval = $center->status === 'approved';
    $hasLocation = $center->hasValidMemberLocation();
    $hasServices = $center->hasActiveMemberServices();
    $hasPricing = $center->hasActiveMembershipPricing();
    $hasTrainers = $center->hasActiveTrainers();
    $isVisible = $center->isVisibleToMembers();
    
    echo "│\n";
    echo "│ Requirements:\n";
    echo "│   1. Admin Approved:  " . ($hasApproval ? "✓ YES" : "✗ NO") . "\n";
    echo "│   2. Location Set:    " . ($hasLocation ? "✓ YES (" . $center->lat . ", " . $center->lng . ")" : "✗ NO") . "\n";
    echo "│   3. Services:        " . ($hasServices ? "✓ YES (" . $center->offers()->where('is_active', true)->count() . " active)" : "✗ NO") . "\n";
    echo "│   4. Pricing:         " . ($hasPricing ? "✓ YES (₱" . $center->membershipFees()->first()->price . ")" : "✗ NO") . "\n";
    echo "│   5. Trainers:        " . ($hasTrainers ? "✓ YES (" . $center->trainerSessions()->count() . " trainers)" : "✗ NO") . "\n";
    echo "│\n";
    echo "│ VISIBLE TO MEMBERS:   " . ($isVisible ? "🟢 YES" : "🔴 NO") . "\n";
    echo "└────────────────────────────────────────────────────────────\n\n";
}

// Query what would be returned to members
$visibleCenters = TrainingCenter::visibleToMembers()->count();
echo "═══════════════════════════════════════════════════════════════\n";
echo "Training Centers Visible to Members: " . $visibleCenters . "/" . $allCenters->count() . "\n";
echo "═══════════════════════════════════════════════════════════════\n";
