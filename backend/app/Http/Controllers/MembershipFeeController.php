<?php

namespace App\Http\Controllers;

use App\Models\MembershipFee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class MembershipFeeController extends Controller
{
    /**
     * Get all membership fees for the user's training center
     */
    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            
            $trainingCenterId = $user->training_center_id ?? 
                               $user->training_center?->id ?? 
                               $user->belongs_to_training_center?->id;

            if (!$trainingCenterId) {
                return response()->json(['message' => 'No training center found'], 404);
            }

            $fees = MembershipFee::where('training_center_id', $trainingCenterId)
                ->where('is_active', true)
                ->orderBy('price', 'asc')
                ->get();

            return response()->json($fees);
        } catch (\Exception $e) {
            Log::error('Error loading membership fees: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to load membership fees'], 500);
        }
    }

    /**
     * Create a new membership fee
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'membership_type' => 'required|string|max:255',
                'duration_months' => 'required|integer|min:1',
                'price' => 'required|numeric|gt:0',
                'description' => 'nullable|string',
            ]);

            $user = Auth::user();
            
            $trainingCenterId = $user->training_center_id ?? 
                               $user->training_center?->id ?? 
                               $user->belongs_to_training_center?->id;

            if (!$trainingCenterId) {
                return response()->json(['message' => 'No training center found'], 404);
            }

            $fee = MembershipFee::create([
                'training_center_id' => $trainingCenterId,
                'membership_type' => $validated['membership_type'],
                'duration_months' => $validated['duration_months'],
                'price' => $validated['price'],
                'description' => $validated['description'] ?? null,
                'is_active' => true,
            ]);

            return response()->json([
                'message' => 'Membership fee created successfully',
                'fee' => $fee
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['message' => 'Validation error', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Error creating membership fee: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to create membership fee'], 500);
        }
    }

    /**
     * Update an existing membership fee
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'membership_type' => 'sometimes|required|string|max:255',
                'duration_months' => 'sometimes|required|integer|min:1',
                'price' => 'sometimes|required|numeric|gt:0',
                'description' => 'nullable|string',
                'is_active' => 'sometimes|boolean',
            ]);

            $user = Auth::user();
            
            $trainingCenterId = $user->training_center_id ?? 
                               $user->training_center?->id ?? 
                               $user->belongs_to_training_center?->id;

            $fee = MembershipFee::where('id', $id)
                ->where('training_center_id', $trainingCenterId)
                ->firstOrFail();

            $fee->update($validated);

            return response()->json([
                'message' => 'Membership fee updated successfully',
                'fee' => $fee
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Membership fee not found'], 404);
        } catch (\Exception $e) {
            Log::error('Error updating membership fee: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to update membership fee'], 500);
        }
    }

    /**
     * Delete a membership fee
     */
    public function destroy($id)
    {
        try {
            $user = Auth::user();
            
            $trainingCenterId = $user->training_center_id ?? 
                               $user->training_center?->id ?? 
                               $user->belongs_to_training_center?->id;

            $fee = MembershipFee::where('id', $id)
                ->where('training_center_id', $trainingCenterId)
                ->firstOrFail();

            $fee->delete();

            return response()->json(['message' => 'Membership fee deleted successfully']);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Membership fee not found'], 404);
        } catch (\Exception $e) {
            Log::error('Error deleting membership fee: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to delete membership fee'], 500);
        }
    }
}
