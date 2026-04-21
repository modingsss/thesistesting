<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\TrainingCenter;

// Simulate the frontend filter
function checkIfVisible($center) {
    $offers = is_array($center['offers']) ? $center['offers'] : [];
    $membershipFees = is_array($center['membership_fees']) ? $center['membership_fees'] : [];
    $hasLocation = is_numeric($center['lat']) && is_numeric($center['lng']);
    $hasOffers = count($offers) > 0;
    $hasMembershipFees = count($membershipFees) > 0;
    
    return $hasLocation && $hasOffers && $hasMembershipFees;
}

// Get the same data as the API endpoint would return
$centers = TrainingCenter::with([
    'user',
    'offers' => function ($query) {
        $query->where('is_active', true)->orderBy('title');
    },
    'membershipFees' => function ($query) {
        $query->where('is_active', true)
            ->whereNotNull('price')
            ->where('price', '>', 0)
            ->orderBy('duration_months')
            ->orderBy('price');
    },
])
    ->visibleToMembers()
    ->orderBy('center_name')
    ->get()
    ->map(function (TrainingCenter $center) {
        $owner = $center->user;
        $ownerName = $owner
            ? trim(($owner->first_name ?? '') . ' ' . ($owner->last_name ?? ''))
            : '';
        if (!$ownerName && $owner) {
            $ownerName = $owner->name ?? $owner->email ?? '';
        }

        return [
            'id' => $center->id,
            'center_name' => $center->center_name,
            'contact_number' => $center->contact_number,
            'email' => $center->email,
            'city' => $center->city,
            'barangay' => $center->barangay,
            'floor_no' => $center->floor_no,
            'landmark' => $center->landmark,
            'zip_code' => $center->zip_code,
            'lat' => $center->lat,
            'lng' => $center->lng,
            'full_address' => $center->full_address,
            'owner' => [
                'name' => $ownerName,
                'email' => $owner->email ?? null,
                'phone' => $owner->phone ?? null,
            ],
            'offers' => $center->offers->toArray(),
            'membership_fees' => $center->membershipFees->toArray(),
            'trainer_sessions_count' => $center->trainerSessions()->count(),
            'visibility_requirements' => [
                'location_set' => $center->hasValidMemberLocation(),
                'services_set' => $center->hasActiveMemberServices(),
                'membership_price_set' => $center->hasActiveMembershipPricing(),
                'is_visible_to_members' => $center->isVisibleToMembers(),
            ],
        ];
    });

echo "=== MEMBER API ENDPOINT TEST ===\n\n";
echo "Total centers returned: " . $centers->count() . "\n\n";

foreach ($centers as $center) {
    echo "┌─ Center: " . $center['center_name'] . " (ID: " . $center['id'] . ")\n";
    echo "├─ Location: " . $center['lat'] . ", " . $center['lng'] . " ✓\n";
    echo "├─ Services: " . count($center['offers']) . " offers ✓\n";
    $minPrice = $center['membership_fees'][0]['price'] ?? 0;
    echo "├─ Pricing: ₱" . $minPrice . " ✓\n";
    echo "├─ Trainer Sessions: " . $center['trainer_sessions_count'] . "\n";
    echo "├─ Frontend Filter Result: " . (checkIfVisible($center) ? "✓ VISIBLE" : "✗ HIDDEN") . "\n";
    echo "└─ Visibility Requirements:\n";
    echo "   ├─ location_set: " . ($center['visibility_requirements']['location_set'] ? 'YES' : 'NO') . "\n";
    echo "   ├─ services_set: " . ($center['visibility_requirements']['services_set'] ? 'YES' : 'NO') . "\n";
    echo "   ├─ membership_price_set: " . ($center['visibility_requirements']['membership_price_set'] ? 'YES' : 'NO') . "\n";
    echo "   └─ is_visible_to_members: " . ($center['visibility_requirements']['is_visible_to_members'] ? 'YES' : 'NO') . "\n\n";
}

