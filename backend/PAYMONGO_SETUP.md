# PayMongo Integration Setup Guide

This guide walks you through setting up PayMongo checkout for membership payments in the Combat Sports Platform.

## Step 1: Create a PayMongo Account & Get API Keys

### 1.1 Sign Up
1. Go to https://dashboard.paymongo.com/signup
2. Create an account with your business email
3. Complete the email verification

### 1.2 Generate API Keys
1. Log in to PayMongo Dashboard
2. Navigate to **Developers** → **API Keys** (in settings)
3. You'll see two keys:
   - **Public Key** (starts with `pk_test_` or `pk_live_`)
   - **Secret Key** (starts with `sk_test_` or `sk_live_`)
4. For local development, use **Test mode keys** (with `_test_` in the name)

### 1.3 Get Webhook Secret
1. In PayMongo Dashboard, navigate to **Webhooks** section
2. View webhook signing secret (used for verifying webhook signatures)
3. This will be shown as **Webhook Signing Secret**

## Step 2: Configure Environment Variables

### 2.1 Update Backend .env
Edit `.env` in the backend folder and replace the placeholder values:

```env
PAYMONGO_SECRET_KEY=sk_test_your_actual_secret_key_here
PAYMONGO_PUBLIC_KEY=pk_test_your_actual_public_key_here
PAYMONGO_WEBHOOK_SECRET=whsec_test_your_actual_webhook_secret_here
```

**Example (test keys only - do NOT use in production):**
```env
PAYMONGO_SECRET_KEY=sk_test_51FzK8L1m2n3o4p5q6r7s8t9u0v1w2x3y4z
PAYMONGO_PUBLIC_KEY=pk_test_51FzK8L1a2b3c4d5e6f7g8h9i0j1k2l3m
PAYMONGO_WEBHOOK_SECRET=whsec_test_e9F2G3H4I5J6K7L8M9N0O1P2Q3R4S5T6U
```

### 2.2 Verify Configuration
The keys are now loaded in `config/services.php`:
```php
'paymongo' => [
    'secret_key' => env('PAYMONGO_SECRET_KEY'),
    'public_key' => env('PAYMONGO_PUBLIC_KEY'),
    'webhook_secret' => env('PAYMONGO_WEBHOOK_SECRET'),
],
```

## Step 3: Register Webhook in PayMongo Dashboard

### 3.1 Add Webhook Endpoint
1. Log in to PayMongo Dashboard
2. Navigate to **Settings** → **Webhooks** (or **Developers** → **Webhooks**)
3. Click **Add Webhook** or **Create Webhook**
4. Fill in the following:
   - **URL**: `https://yourdomain.com/api/webhooks/paymongo/checkout-completed`
     - For local testing, use ngrok: `https://your-ngrok-url.ngrok.io/api/webhooks/paymongo/checkout-completed`
   - **Events to Receive**: Select `checkout.session.payment.paid`
   - **Description**: "Membership Payment Confirmation"

### 3.2 For Local Testing with ngrok
1. Install ngrok: https://ngrok.com/download
2. Start ngrok to expose your local server:
   ```bash
   ngrok http 8000
   ```
3. Copy the HTTPS URL from ngrok output
4. Use it in PayMongo webhook config:
   ```
   https://abc123def456.ngrok.io/api/webhooks/paymongo/checkout-completed
   ```

### 3.3 Copy the Webhook Signing Secret
- PayMongo will show you the **Webhook Signing Secret**
- Copy it and add to `.env` as `PAYMONGO_WEBHOOK_SECRET`

## Step 4: Test the Integration

### 4.1 PayMongo Sandbox Test Cards
Use these test card numbers in sandbox mode:

| Payment Method | Test Card Number | Exp Month | Exp Year | CVC |
|---|---|---|---|---|
| Visa | 4343434343434343 | Any future | Any future | 123 |
| Mastercard | 5555555555554444 | Any future | Any future | 123 |

For GCash/PayMaya, PayMongo will provide OTP prompts in sandbox.

### 4.2 End-to-End Payment Flow Test

**Steps:**
1. Start your Laravel backend server:
   ```bash
   php artisan serve
   ```

2. Start your Vue frontend dev server:
   ```bash
   npm run dev
   ```

3. Log in as a member

4. Browse to a training center and apply for membership

5. Payment modal opens → Select "Online Payment (PayMongo)"

6. Click "Submit Payment"

7. You'll be redirected to PayMongo checkout page

8. Use test card: `4343434343434343`, expiry: `12/25`, CVC: `123`

9. Complete the payment

10. Dashboard will poll for payment confirmation (shown as "awaiting_frontdesk_payment")

### 4.3 Verify Webhook Reception
Check your PayMongo Dashboard:
1. Go to **Webhooks** → **Event Logs**
2. Look for `checkout.session.payment.paid` event
3. It should show **Delivered** (green check mark)

### 4.4 Check Backend Database
Query the database to verify payment status updated:
```sql
SELECT id, paymongo_checkout_id, channel, status, payment_date 
FROM membership_payments 
WHERE paymongo_checkout_id IS NOT NULL
ORDER BY created_at DESC 
LIMIT 1;
```

Expected result: `status` = `awaiting_frontdesk_payment`

## Step 5: Troubleshooting

### Issue: "Failed to create checkout"
- **Solution**: Check that `PAYMONGO_SECRET_KEY` is correct and active in PayMongo Dashboard

### Issue: Webhook not received
- **Solution**: 
  - Verify webhook URL is publicly accessible (use ngrok for local testing)
  - Check PayMongo Webhook Signing Secret matches `.env`
  - Review webhook logs in PayMongo Dashboard

### Issue: "Invalid signature" on webhook
- **Solution**: 
  - Ensure `PAYMONGO_WEBHOOK_SECRET` matches PayMongo Dashboard exactly
  - Copy the full secret (don't include quotes)

### Issue: Popup blocked
- **Solution**: Allow popups in browser settings or test in incognito/private window

## Step 6: Production Deployment

### 6.1 Switch to Production Keys
1. In PayMongo Dashboard, switch to **Live mode**
2. Copy Live mode keys (start with `pk_live_` and `sk_live_`)
3. Update `.env` with production keys
4. Update webhook URL to your production domain

### 6.2 Set APP_ENV
```env
APP_ENV=production
APP_DEBUG=false
```

### 6.3 Security Checklist
- ✅ Use production API keys
- ✅ Register production webhook URL
- ✅ Disable `APP_DEBUG`
- ✅ Use HTTPS for all URLs
- ✅ Update `APP_URL` to production domain
- ✅ Test payment with live card (small amount)

## API Endpoints Summary

### Member Endpoints
| Method | Endpoint | Purpose |
|---|---|---|
| POST | `/api/member/memberships/{id}/create-paymongo-checkout` | Generate PayMongo checkout session |
| POST | `/api/member/memberships/{id}/submit-payment` | Finalize payment after checkout |
| DELETE | `/api/member/memberships/{id}/cancel-payment` | Cancel pending payment |

### Webhook Endpoint
| Method | Endpoint | Event |
|---|---|---|
| POST | `/api/webhooks/paymongo/checkout-completed` | Payment completed webhook |

## Contact & Support

- PayMongo Documentation: https://developers.paymongo.com/docs
- PayMongo Support: https://paymongo.com/support
- Combat Sports Platform Issues: Contact your development team
