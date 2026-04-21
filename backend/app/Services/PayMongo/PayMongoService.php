<?php

namespace App\Services\PayMongo;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class PayMongoService
{
    protected string $apiKey;
    protected string $apiUrl = 'https://api.paymongo.com/v1';

    public function __construct()
    {
        $this->apiKey = config('services.paymongo.secret_key');

        if (!$this->apiKey) {
            throw new RuntimeException('PayMongo API key is not configured.');
        }
    }

    /**
     * Create a checkout session for payment
     *
     * @param array $data
     * @return array
     * @throws \Exception
     */
    public function createCheckout(array $data): array
    {
        $response = $this->getClient()->post('/checkout_sessions', [
            'data' => [
                'attributes' => [
                    'send_email_receipt' => $data['send_email_receipt'] ?? true,
                    'show_payment_details' => $data['show_payment_details'] ?? true,
                    'line_items' => $data['line_items'],
                    'payment_method_types' => $data['payment_method_types'] ?? ['gcash', 'card'],
                    'success_url' => $data['success_url'],
                    'cancel_url' => $data['cancel_url'],
                    'description' => $data['description'] ?? null,
                    'customer' => $data['customer'] ?? null,
                    'metadata' => $data['metadata'] ?? null,
                ],
            ],
        ]);

        if (!$response->successful()) {
            throw new RuntimeException(
                'Failed to create PayMongo checkout: ' . $response->body()
            );
        }

        return $response->json();
    }

    /**
     * Retrieve checkout session details
     *
     * @param string $checkoutId
     * @return array
     * @throws \Exception
     */
    public function retrieveCheckout(string $checkoutId): array
    {
        $response = $this->getClient()->get("/checkout_sessions/{$checkoutId}");

        if (!$response->successful()) {
            throw new RuntimeException(
                'Failed to retrieve PayMongo checkout: ' . $response->body()
            );
        }

        return $response->json();
    }

    /**
     * Create a payment intent
     *
     * @param array $data
     * @return array
     * @throws \Exception
     */
    public function createPaymentIntent(array $data): array
    {
        $response = $this->getClient()->post('/payment_intents', [
            'data' => [
                'attributes' => [
                    'amount' => $data['amount'], // Amount in centavos
                    'payment_method_allowed' => $data['payment_method_allowed'] ?? ['card', 'gcash'],
                    'payment_method_options' => $data['payment_method_options'] ?? null,
                    'description' => $data['description'] ?? null,
                    'statement_descriptor' => $data['statement_descriptor'] ?? null,
                    'metadata' => $data['metadata'] ?? null,
                ],
            ],
        ]);

        if (!$response->successful()) {
            throw new RuntimeException(
                'Failed to create PayMongo payment intent: ' . $response->body()
            );
        }

        return $response->json();
    }

    /**
     * Retrieve payment intent details
     *
     * @param string $paymentIntentId
     * @return array
     * @throws \Exception
     */
    public function retrievePaymentIntent(string $paymentIntentId): array
    {
        $response = $this->getClient()->get("/payment_intents/{$paymentIntentId}");

        if (!$response->successful()) {
            throw new RuntimeException(
                'Failed to retrieve PayMongo payment intent: ' . $response->body()
            );
        }

        return $response->json();
    }

    /**
     * Confirm a payment intent
     *
     * @param string $paymentIntentId
     * @param array $data
     * @return array
     * @throws \Exception
     */
    public function confirmPaymentIntent(string $paymentIntentId, array $data): array
    {
        $response = $this->getClient()->post("/payment_intents/{$paymentIntentId}/confirm", [
            'data' => [
                'attributes' => $data,
            ],
        ]);

        if (!$response->successful()) {
            throw new RuntimeException(
                'Failed to confirm PayMongo payment intent: ' . $response->body()
            );
        }

        return $response->json();
    }

    /**
     * Get HTTP client with authentication
     *
     * @return PendingRequest
     */
    protected function getClient(): PendingRequest
    {
        return Http::withBasicAuth($this->apiKey, '')->withHeaders([
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->baseUrl($this->apiUrl);
    }

    /**
     * Verify webhook signature
     *
     * @param string $signature
     * @param string $payload
     * @return bool
     */
    public function verifyWebhookSignature(string $signature, string $payload): bool
    {
        $webhookSecret = config('services.paymongo.webhook_secret');

        if (!$webhookSecret) {
            return false;
        }

        $expectedSignature = hash_hmac('sha256', $payload, $webhookSecret, false);

        return hash_equals($expectedSignature, $signature);
    }
}
