<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Mail\ContactFormMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|max:255',
            'phone'     => ['nullable', 'string', 'regex:/^\+639\d{9}$/'],
            'user_type' => 'required|string|in:training_center_owner,gym_member,coach,researcher,other',
            'subject'   => 'required|string|in:general_inquiry,technical_support,training_center_registration,partnership,feature_request,research_collaboration,other',
            'message'   => 'required|string|max:5000',
        ]);

        try {
            Mail::to('combatsportscavite@gmail.com')
                ->send(new ContactFormMail($validated));

            return response()->json([
                'message' => 'Your message has been sent successfully.',
            ]);
        } catch (\Exception $e) {
            Log::error('Contact form email failed: ' . $e->getMessage());

            return response()->json([
                'message' => 'Failed to send your message. Please try again later.',
            ], 500);
        }
    }
}
