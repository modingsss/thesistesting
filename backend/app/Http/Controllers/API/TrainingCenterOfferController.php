<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\TrainingCenterOffer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TrainingCenterOfferController extends Controller
{
    private const COMBAT_SPORTS = [
        'Aikido',
        'Boxing',
        'Brazilian Jiu-Jitsu',
        'Judo',
        'Karate',
        'Kendo',
        'Kickboxing',
        'Krav Maga',
        'Kung Fu',
        'MMA',
        'Muay Thai',
        'Sambo',
        'Sanda',
        'Taekwondo',
        'Wrestling',
    ];

    public function index(Request $request)
    {
        $trainingCenterId = $this->resolveTrainingCenterId($request->user());
        if (!$trainingCenterId) {
            return response()->json(['message' => 'Training center not found.'], 404);
        }

        $offers = TrainingCenterOffer::where('training_center_id', $trainingCenterId)
            ->orderByDesc('is_active')
            ->orderBy('title')
            ->get();

        return response()->json($offers, 200);
    }

    public function store(Request $request)
    {
        $trainingCenterId = $this->resolveTrainingCenterId($request->user());
        if (!$trainingCenterId) {
            return response()->json(['message' => 'Training center not found.'], 404);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', Rule::in(self::COMBAT_SPORTS)],
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|max:10',
            'duration_days' => 'nullable|integer|min:1',
            'is_active' => 'nullable|boolean',
        ]);

        $offer = TrainingCenterOffer::create([
            'training_center_id' => $trainingCenterId,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'] ?? 0,
            'currency' => $validated['currency'] ?? 'PHP',
            'duration_days' => $validated['duration_days'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return response()->json($offer, 201);
    }

    public function update(Request $request, $id)
    {
        $trainingCenterId = $this->resolveTrainingCenterId($request->user());
        if (!$trainingCenterId) {
            return response()->json(['message' => 'Training center not found.'], 404);
        }

        $offer = TrainingCenterOffer::where('training_center_id', $trainingCenterId)
            ->where('id', $id)
            ->first();

        if (!$offer) {
            return response()->json(['message' => 'Offer not found.'], 404);
        }

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255', Rule::in(self::COMBAT_SPORTS)],
            'description' => 'nullable|string',
            'price' => 'sometimes|nullable|numeric|min:0',
            'currency' => 'nullable|string|max:10',
            'duration_days' => 'nullable|integer|min:1',
            'is_active' => 'nullable|boolean',
        ]);

        $offer->update($validated);

        return response()->json($offer, 200);
    }

    public function destroy(Request $request, $id)
    {
        $trainingCenterId = $this->resolveTrainingCenterId($request->user());
        if (!$trainingCenterId) {
            return response()->json(['message' => 'Training center not found.'], 404);
        }

        $offer = TrainingCenterOffer::where('training_center_id', $trainingCenterId)
            ->where('id', $id)
            ->first();

        if (!$offer) {
            return response()->json(['message' => 'Offer not found.'], 404);
        }

        $offer->delete();

        return response()->json(['message' => 'Offer deleted.'], 200);
    }

    private function resolveTrainingCenterId(User $user): ?int
    {
        if ($user->isOwner()) {
            return $user->trainingCenter?->id;
        }

        return $user->training_center_id;
    }
}
