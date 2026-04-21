<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class JobPostingController extends Controller
{
    /**
     * TEMPORARILY DISABLED
     * (Phase 2 HR Module)
     */
    public function index()
    {
        return response()->json([
            'message' => 'Job postings module is temporarily disabled.'
        ], 503);
    }

    public function store()
    {
        return response()->json([
            'message' => 'Job postings module is temporarily disabled.'
        ], 503);
    }

    public function destroy()
    {
        return response()->json([
            'message' => 'Job postings module is temporarily disabled.'
        ], 503);
    }
}
