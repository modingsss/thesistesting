<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\TrainingCenter;

echo "=== ALL TRAINING CENTERS ===\n";
$centers = TrainingCenter::all();
foreach ($centers as $c) {
    echo sprintf("ID: %d | Name: %s | Status: %s | Lat: %s | Lng: %s\n", $c->id, $c->center_name, $c->status, $c->lat, $c->lng);
}

if ($centers->isNotEmpty()) {
    $center = $centers->first();
    echo "\n=== CHECKING FIRST CENTER (ID: $center->id) ===\n";
    
    echo "1. Location Valid: " . ($center->hasValidMemberLocation() ? 'YES' : 'NO') . "\n";
    echo "2. Active Services: " . ($center->hasActiveMemberServices() ? 'YES' : 'NO') . "\n";
    echo "3. Active Pricing: " . ($center->hasActiveMembershipPricing() ? 'YES' : 'NO') . "\n";
    echo "4. Is Visible to Members: " . ($center->isVisibleToMembers() ? 'YES' : 'NO') . "\n";
    
    echo "\n=== OFFERS ===\n";
    $offers = $center->offers;
    echo "Total offers: " . $offers->count() . "\n";
    foreach ($offers as $offer) {
        echo sprintf("  - Title: %s | Active: %d\n", $offer->title, $offer->is_active);
    }
    
    echo "\n=== MEMBERSHIP FEES ===\n";
    $fees = $center->membershipFees;
    echo "Total fees: " . $fees->count() . "\n";
    foreach ($fees as $fee) {
        echo sprintf("  - Type: %s | Duration: %d | Price: %s | Active: %d\n", $fee->fee_type, $fee->duration_months, $fee->price, $fee->is_active);
    }
    
    echo "\n=== VISIBILITY REQUIREMENTS ===\n";
    echo "Status is approved: " . ($center->status === 'approved' ? 'YES' : 'NO') . "\n";
    echo "Has valid location: " . ($center->hasValidMemberLocation() ? 'YES' : 'NO') . "\n";
    echo "Has active services: " . ($center->hasActiveMemberServices() ? 'YES' : 'NO') . "\n";
    echo "Has active pricing: " . ($center->hasActiveMembershipPricing() ? 'YES' : 'NO') . "\n";
}
