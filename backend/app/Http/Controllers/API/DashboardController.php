<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $center = auth()->user()->trainingCenter;

        return response()->json([
            'status' => $center->status,
            'rejection_reason' => $center->rejection_reason,
            'documents' => $center->documents,
        ]);
    }
}