# PayMongo Integration Component Summary

## Overview
PayMongo checkout integration is now fully wired into the membership payment system. Members can pay for memberships using GCash, PayMaya, or credit/debit cards through a hosted PayMongo checkout interface.

## Architecture

```
Member Dashboard (Vue)
    ↓
    ├→ Selects "Online Payment (PayMongo)"
    ├→ Clicks "Submit Payment"
    └→ Frontend calls createPayMongoCheckout() endpoint
         ↓
         [Backend API - CREATE CHECKOUT]
         app/Http/Controllers/API/MembershipApplicationController.php
         └→ createPayMongoCheckout() method
         └→ Creates hosted checkout via PayMongoService
         └→ Returns checkout_url to frontend
         ↓
         [Frontend Opens Checkout]
         Member redirected to PayMongo hosted page
         └→ Selects payment method
         └→ Enters payment details
         └→ Completes payment
         ↓
         [PayMongo Webhook]
         POST /api/webhooks/paymongo/checkout-completed
         └→ PayMongoWebhookController::handleCheckoutSessionCompleted()
         └→ Updates payment status to "awaiting_frontdesk_payment"
         ↓
         [Frontend Polling]
         Dashboard waits (8 attempts, 1.5s intervals)
         └→ Checks membership payment status
         └→ Shows success when status updated
```

## Components

### 1. Service Layer
**File**: `app/Services/PayMongo/PayMongoService.php`

```php
class PayMongoService {
    - createCheckout(array $data): array
    - retrieveCheckout(string $checkoutId): array
    - createPaymentIntent(array $data): array
    - retrievePaymentIntent(string $paymentIntentId): array
    - confirmPaymentIntent(string $paymentIntentId, array $data): array
    - verifyWebhookSignature(string $signature, string $payload): bool
}
```

Methods handle:
- Creating hosted checkout sessions
- Retrieving checkout details
- Creating payment intents
- Verifying webhook signatures with HMAC-SHA256

### 2. API Controllers

#### MembershipApplicationController
**File**: `app/Http/Controllers/API/MembershipApplicationController.php`

Added methods:
```php
public function createPayMongoCheckout(Request $request, $id)
    - Validates application status
    - Creates PayMongo checkout via service
    - Stores checkout ID in payment record
    - Returns checkout URL

public function submitPayment(Request $request, $id)
    - Handles both cash AND online channels
    - For online: no proof upload required (handled by webhook)
    - Marks payment as "awaiting_frontdesk_payment"
```

#### PayMongoWebhookController
**File**: `app/Http/Controllers/API/PayMongoWebhookController.php`

```php
public function handleCheckoutSessionCompleted(Request $request)
    - Verifies webhook signature
    - Listens for "checkout_session.payment.paid" event
    - Updates payment status to "awaiting_frontdesk_payment"
    - Handles failed/abandoned checkouts by resetting to pending
```

### 3. Models

#### MembershipPayment
**File**: `app/Models/MembershipPayment.php`

Added field:
```php
protected $fillable = [
    ...
    'paymongo_checkout_id',
    ...
];
```

Stores reference to PayMongo checkout session ID for webhook reconciliation.

### 4. Database

#### Migration
**File**: `database/migrations/2026_04_05_000001_add_paymongo_checkout_id_to_membership_payments.php`

```sql
ALTER TABLE membership_payments ADD COLUMN paymongo_checkout_id VARCHAR(255) NULL;
```

Tracks PayMongo checkout session identifiers.

### 5. Routes

**File**: `routes/api.php`

```php
// Member endpoint - requires authentication
POST /api/member/memberships/{id}/create-paymongo-checkout
    - Input: success_url, cancel_url
    - Output: checkout_id, checkout_url

// Public webhook endpoint - signature verified
POST /api/webhooks/paymongo/checkout-completed
    - Input: PayMongo webhook payload
    - Processes: checkout_session.payment.paid events
```

### 6. Configuration

**File**: `config/services.php`

```php
'paymongo' => [
    'secret_key' => env('PAYMONGO_SECRET_KEY'),
    'public_key' => env('PAYMONGO_PUBLIC_KEY'),
    'webhook_secret' => env('PAYMONGO_WEBHOOK_SECRET'),
],
```

Environment variables in `.env`:
```
PAYMONGO_SECRET_KEY=sk_test_...
PAYMONGO_PUBLIC_KEY=pk_test_...
PAYMONGO_WEBHOOK_SECRET=whsec_test_...
```

### 7. Frontend Implementation

**File**: `frontend/src/pages/MemberDashboard.vue`

New data properties:
```javascript
paymongoCheckoutWindowHandle: null,
paymongoCheckoutInterval: null,
```

New methods:
```javascript
async submitPayMongoPayment()
    - Creates checkout via backend
    - Opens PayMongo checkout in popup
    - Monitors window closure

async handlePayMongoReturn()
    - Polls backend after popup closes
    - Waits for webhook to update payment status

async waitForPayMongoPaymentStatus(applicationId)
    - 8 polling attempts, 1.5s intervals
    - Checks if payment marked as "awaiting_frontdesk_payment"

async finalizePayMongoPayment()
    - Shows success modal
    - Refreshes membership list
```

Payment modal now displays:
```
Online Payment (PayMongo)
"Pay directly through PayMongo with GCash, Card, or PayMaya. Instant confirmation of payment."
```

## Payment Flow Timeline

### Happy Path (Successful Payment)

| Step | Time | Actor | Status | Notes |
|------|------|-------|--------|-------|
| 1 | T+0s | Member | `pending_payment` | Applies for membership |
| 2 | T+1s | Backend | `pending_payment` | Creates PayMongo checkout |
| 3 | T+2s | Member | `pending_payment` | Completes payment in checkout |
| 4 | T+3s | PayMongo | `pending_payment` | Sends webhook notification |
| 5 | T+4s | Webhook | `awaiting_frontdesk_payment` | Updates payment status |
| 6 | T+5s | Frontend | `awaiting_frontdesk_payment` | Shows success (polling detected) |

### Unhappy Path (User Cancels)

| Step | Time | Actor | Status | Notes |
|------|------|-------|--------|-------|
| 1 | T+0s | Member | `pending_payment` | Applies for membership |
| 2 | T+1s | Backend | `pending_payment` | Creates checkout |
| 3 | T+2s | Member | `pending_payment` | Closes checkout popup |
| 4 | T+12s | Frontend | `pending_payment` | Stop polling (8 attempts done) |
| 5 | T+13s | Frontend | `pending_payment` | Show: "Payment status not confirmed yet" |
| 6 | T+14s | Member | `pending_payment` | Can retry or choose cash |

## Test Scenarios

### Scenario 1: Successful Card Payment
1. Apply for membership → Select Online Payment
2. Complete checkout with visa test card: `4343434343434343`
3. Verify: Payment shows "awaiting_frontdesk_payment"

### Scenario 2: Cancel During Checkout
1. Apply for membership → Select Online Payment
2. Close the checkout popup midway
3. Verify: Dashboard shows stale `pending_payment` status, offers retry

### Scenario 3: Network Delay in Webhook
1. Apply → Complete payment
2. PayMongo webhook delivery delayed
3. Frontend polling shows status confirmation when webhook arrives (within 12 seconds)

### Scenario 4: Invalid/Expired Checkout
1. Create checkout → Don't complete within 24 hours
2. Try to pay next day
3. PayMongo rejects with expired session
4. Frontend shows: "Payment status not confirmed yet"

## Security Considerations

✅ **Implemented:**
- Webhook signature verification (HMAC-SHA256)
- Member-scoped endpoints (auth:sanctum middleware)
- Payment status validation before finalizing
- File uploads only for cash payments with proofs

⚠️ **Recommended for Production:**
- Rate limit webhook endpoint
- Log all webhook events for audit
- Use production PayMongo account
- Enable HTTPS enforcement
- Monitor failed payment webhook events

## Known Limitations

1. **Frontend polling**: Relies on 8 polls @ 1.5s intervals (12 seconds total). Webhook delays longer than 12s won't be caught until refresh.
   - *Solution*: Server-sent events or WebSockets for real-time updates

2. **Cash payment coexistence**: Still requires proof upload for manual payment verification.
   - *Solution*: Can be smoothed by frontdesk approving without manual check

3. **No customer portal**: Members cannot see past transaction history in app.
   - *Solution*: Add transaction history page in dashboard

## Future Enhancements

1. **Payment refunds** - Allow members/admins to refund payments
2. **Subscription billing** - Recurring monthly/annual memberships
3. **Invoice generation** - PDF invoices attached to emails
4. **Payment analytics** - Dashboard showing revenue by method/center
5. **Multi-currency** - Support USD and other currencies
6. **Split payments** - Distribute payment to center owner and platform

## Files Modified/Created

### Created
- ✅ `app/Services/PayMongo/PayMongoService.php`
- ✅ `app/Http/Controllers/API/PayMongoWebhookController.php`
- ✅ `database/migrations/2026_04_05_000001_add_paymongo_checkout_id_to_membership_payments.php`
- ✅ `PAYMONGO_SETUP.md` (setup guide)
- ✅ `verify_paymongo.php` (verification script)

### Modified
- ✅ `config/services.php` - Added PayMongo config
- ✅ `routes/api.php` - Added PayMongo routes
- ✅ `app/Http/Controllers/API/MembershipApplicationController.php` - Added PayMongo endpoints
- ✅ `app/Models/MembershipPayment.php` - Added paymongo_checkout_id field
- ✅ `frontend/src/pages/MemberDashboard.vue` - Added PayMongo payment flow
- ✅ `backend/.env` - Added PayMongo config placeholders

## Deployment Checklist

- [ ] Obtain PayMongo API keys from https://dashboard.paymongo.com
- [ ] Update `.env` with production keys
- [ ] Run `php artisan migrate` (if paymongo migration hasn't run)
- [ ] Register webhook in PayMongo Dashboard pointing to production URL
- [ ] Test with sandbox keys and test card
- [ ] Switch PayMongo account to Live mode
- [ ] Update `.env` with live keys
- [ ] Test with real transaction (small amount)
- [ ] Monitor webhook logs for 24 hours
- [ ] Enable payment analytics in PayMongo Dashboard

## References
- PayMongo Docs: https://developers.paymongo.com/docs
- Checkout API: https://developers.paymongo.com/docs/checkout-api
- Webhooks: https://developers.paymongo.com/docs/webhooks
