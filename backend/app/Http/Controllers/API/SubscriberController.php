<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    /**
     * Subscribe an email to the newsletter.
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ]);

        $subscriber = Subscriber::where('email', $request->email)->first();

        if ($subscriber) {
            if ($subscriber->is_active) {
                return response()->json([
                    'message' => 'This email is already subscribed.',
                ], 409);
            }

            // Re-activate if previously unsubscribed
            $subscriber->update(['is_active' => true, 'subscribed_at' => now()]);

            return response()->json([
                'message' => 'Welcome back! You have been re-subscribed.',
            ]);
        }

        Subscriber::create([
            'email' => $request->email,
            'subscribed_at' => now(),
        ]);

        return response()->json([
            'message' => 'Successfully subscribed! Thank you for joining.',
        ], 201);
    }
}
