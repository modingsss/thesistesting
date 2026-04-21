<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\MembershipPayment;
use App\Services\PayMongo\PayMongoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PayMongoWebhookController extends Controller
{
    public function handleCheckoutSessionCompleted(Request $request)
    {
        try {
            $paymongoService = new PayMongoService();

            // Verify webhook signature
            $signature = $request->header('Paymongo-Signature')
                ?? $request->header('X-Paymongo-Signature')
                ?? $request->header('paymongo-signature');
            $payload = $request->getContent();

            if (!$signature || !$paymongoService->verifyWebhookSignature($signature, $payload)) {
                return response()->json(['message' => 'Invalid signature'], 401);
            }

            $data = $request->json()->all();

            $eventType = data_get($data, 'data.attributes.type')
                ?? data_get($data, 'type');

            if ($eventType === 'checkout_session.payment.paid') {
                $resourceAttributes = data_get($data, 'data.attributes.data.attributes', []);
                $checkoutId = data_get($resourceAttributes, 'checkout_session_id')
                    ?? data_get($resourceAttributes, 'checkout_session')
                    ?? data_get($data, 'data.attributes.checkout_session.id');

                if (!$checkoutId) {
                    Log::warning('PayMongo webhook missing checkout session id.', ['payload' => $data]);
                    return response()->json(['message' => 'Checkout session id not found'], 422);
                }

                $payment = MembershipPayment::where('paymongo_checkout_id', $checkoutId)->first();

                if (!$payment) {
                    return response()->json(['message' => 'Payment not found'], 404);
                }

                $referenceNumber = data_get($resourceAttributes, 'payments.0.id')
                    ?? data_get($resourceAttributes, 'payment_intent_id')
                    ?? data_get($resourceAttributes, 'reference_number')
                    ?? data_get($resourceAttributes, 'payments.0.attributes.reference_number')
                    ?? $checkoutId;

                $payment->update([
                    'status' => 'remitted_to_finance',
                    'channel' => 'online',
                    'payment_date' => now(),
                    'paymongo_payment_reference' => $referenceNumber,
                    'remittance_reference' => $referenceNumber,
                    'proof_path' => null,
                    'member_proof_path' => null,
                ]);

                if ($payment->application && $payment->application->status === 'pending_payment') {
                    $payment->application->update([
                        'status' => 'pending_approval',
                    ]);
                }

                return response()->json(['message' => 'Webhook processed successfully'], 200);
            }

            return response()->json(['message' => 'Event type not handled'], 200);
        } catch (\Exception $e) {
            Log::error('PayMongo webhook error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(['message' => 'Webhook processing failed'], 500);
        }
    }
}
