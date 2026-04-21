# PayMongo Setup Quickstart

**Time to complete: 15-20 minutes**

## Pre-Requisites
- [ ] PayMongo account (free signup at https://dashboard.paymongo.com/signup)
- [ ] ngrok installed (for local webhook testing): https://ngrok.com/download

---

## Step 1: Get API Keys from PayMongo (5 min)

```
1. Log in to https://dashboard.paymongo.com
2. Click Settings → Developers → API Keys
3. Copy the following (TEST MODE - they have "test" in the name):

   Secret Key:     sk_test_________________________________
   Public Key:     pk_test_________________________________
   
4. Go to Settings → Webhooks → View Signing Secret

   Webhook Secret: whsec_test_______________________________
```

## Step 2: Update .env File (2 min)

Open `backend/.env` and replace:

```env
PAYMONGO_SECRET_KEY=sk_test_YOUR_ACTUAL_KEY_HERE
PAYMONGO_PUBLIC_KEY=pk_test_YOUR_ACTUAL_KEY_HERE
PAYMONGO_WEBHOOK_SECRET=whsec_test_YOUR_ACTUAL_KEY_HERE
```

✅ **Save file**

## Step 3: Set Up Local Webhook Testing (3 min)

### Terminal 1: Start ngrok
```bash
ngrok http 8000
```

Copy the HTTPS URL. Example: `https://abc123def456.ngrok.io`

### Terminal 2: Start Laravel Server
```bash
cd backend
php artisan serve
```

### Terminal 3: Start Vue Dev Server
```bash
cd frontend
npm run dev
```

## Step 4: Register Webhook in PayMongo (5 min)

```
1. Log in to https://dashboard.paymongo.com
2. Settings → Webhooks → Add Webhook
3. Fill in:
   - URL: https://abc123def456.ngrok.io/api/webhooks/paymongo/checkout-completed
           (Replace abc123def456 with YOUR ngrok URL)
   - Events: checkout.session.payment.paid
   - Description: Membership Payment Webhook
4. Click Create/Save
```

✅ **Webhook is now registered**

## Step 5: Test Payment Flow (5 min)

### Browser Test:
```
1. Open http://localhost:5173 (frontend)
2. Log in as a test member
3. Browse to any training center
4. Click "Apply for Membership"
5. Fill form and click Submit
6. Payment modal appears → Select "Online Payment (PayMongo)"
7. Click "Submit Payment"
8. Checkout page opens in new window
9. Use test card:
   Card Number: 4343434343434343
   Expiry:      12/25
   CVC:         123
10. Complete payment
11. Wait 2-3 seconds...
12. Dashboard should show "Payment successful" message
13. Membership shows "awaiting_frontdesk_payment" status
```

### PayMongo Dashboard Check:
```
1. Go to https://dashboard.paymongo.com
2. Click "Events" or "Webhooks" → Event Logs
3. Look for "checkout.session.payment.paid" event
4. Status should be "✅ Delivered"
```

### Database Verification:
```bash
# In MySQL console:
SELECT id, channel, status, payment_date 
FROM membership_payments 
ORDER BY created_at DESC 
LIMIT 1;

# Should show:
# channel: online
# status: awaiting_frontdesk_payment
```

## ✅ Troubleshooting Quick Reference

| Problem | Solution |
|---------|----------|
| "Failed to create checkout" | Check Secret Key in .env matches PayMongo |
| Popup doesn't open | Allow popups in browser settings |
| Webhook shows "Failed" | Verify webhook URL in PayMongo matches ngrok URL |
| "Invalid signature" error | Copy full webhook secret (no quotes) from PayMongo |
| Payment doesn't confirm after 12s | Webhook may be delayed; refresh page |

---

## 📋 For Production Deployment

When ready to go live:

1. **Get Live Keys** (from PayMongo Live mode)
   ```env
   PAYMONGO_SECRET_KEY=sk_live_...
   PAYMONGO_PUBLIC_KEY=pk_live_...
   PAYMONGO_WEBHOOK_SECRET=whsec_live_...
   ```

2. **Update Webhook URL**
   ```
   https://yourdomain.com/api/webhooks/paymongo/checkout-completed
   ```

3. **Set Environment**
   ```env
   APP_ENV=production
   APP_DEBUG=false
   ```

4. **Test with Real Payment**
   - Use real card (minimal amount like $0.01)
   - Verify transaction shows in PayMongo Dashboard
   - Check membership payment status in database

---

## 📚 Documentation Files

- **Full Setup Guide**: `backend/PAYMONGO_SETUP.md`
- **Architecture Details**: `PAYMONGO_INTEGRATION_SUMMARY.md`
- **Verification Script**: `php backend/verify_paymongo.php`

---

## ✨ What's Now Possible

Members can now:
- ✅ Apply for membership through the web interface
- ✅ Choose "Online Payment (PayMongo)" option
- ✅ Pay instantly with GCash, PayMaya, or credit card
- ✅ Get instant confirmation
- ✅ Frontdesk can verify and approve payment

---

**Questions?** Refer to PayMongo docs: https://developers.paymongo.com/docs
