# Combat Sports Platform - Quick Reference Guide

## 1. User Journey Map

### Owner Journey
```
Landing Page
    ↓
Register (/register)
    ├─ Enter: Name, Email, Password, Training Center Name, Address
    ├─ POST /api/register
    ├─ Receive OTP via email
    └─ Verify OTP (/api/verify-otp)
    ↓
Email Verified → Create Account (owner, is_verified=true)
    ↓
/dashboard/requirements (Upload Documents)
    ├─ Upload permit, credentials, insurance docs
    └─ POST /api/documents/upload (multiple files)
    ↓
Admin Review (Admin Portal /admin/dashboard)
    ├─ Admin views pending centers
    ├─ Admin approves or rejects
    └─ Sends approval/rejection notification
    ↓
Approval Received → /dashboard/app (Full Dashboard)
    ├─ Create staff accounts
    ├─ Setup membership offerings
    ├─ Schedule trainer sessions
    ├─ Track memberships and payments
    └─ Manage HR, attendance, payroll
    ↓
Operations Running
    ├─ Members can now apply for memberships
    ├─ Trainers can conduct sessions
    └─ Finance can manage payments
```

### Member Journey
```
Landing Page
    ↓
Register (/register/member)
    ├─ Enter: Name, Email, Password, Personal Info
    ├─ POST /api/member/register
    ├─ Receive OTP via email
    └─ Verify OTP
    ↓
Email Verified → /member/verification (Verify Identity)
    ├─ Upload ID document
    ├─ POST /api/member/upload-id
    └─ Submit verification request
    ↓
Pending Approval (Frontdesk reviews ID)
    ├─ Frontdesk approves or requests more info
    └─ Member status = 'pending_approval'
    ↓
Approved → /member/dashboard (Browse & Apply)
    ├─ View approved training centers (/api/member/training-centers)
    ├─ Browse membership options
    ├─ Submit membership application (/api/member/memberships)
    └─ Member status = 'approved'
    ↓
Payment Processing (Choose payment method)
    ├─ Cash: Pay in person at training center
    │  └─ Frontdesk confirms receipt
    └─ Online: Submit PayMongo checkout
       ├─ Create PayMongo checkout session
       ├─ Complete payment on PayMongo page
       └─ Webhook confirms payment
    ↓
Membership Approved → Membership Active
    ├─ Can view trainer sessions
    ├─ Can book trainer sessions
    ├─ Can attend training
    └─ Membership valid for duration_months
    ↓
Session Complete → Membership Renewal
    ├─ View expiry date
    ├─ Can renew membership
    └─ Cycle repeats
```

### Staff Journey
```
Owner Creates Account
    ├─ Owner enters: Email, Name, Role, Position, Salary
    ├─ Backend generates temporary password
    └─ POST /api/staff/create-with-roles
    ↓
Staff Receives Credentials
    ├─ Email with login URL
    ├─ Email with temporary password
    └─ Communication: "Please log in and change your password"
    ↓
First Login (/login)
    ├─ Enter: Email, Temporary Password
    ├─ POST /api/login → Token created
    └─ Password_changed_at = null
    ↓
FirstLoginPasswordChange Modal (Mandatory)
    ├─ Old password: (temporary password)
    ├─ New password: (at least 8 chars, uppercase, confirmed)
    ├─ POST /api/change-password-first-login
    └─ Password_changed_at = now
    ↓
Modal Closed → /role-dashboard (Role-Based Dashboard)
    ├─ System fetches GET /api/user (with permissions)
    ├─ Frontend renders tabs based on permission_names
    └─ Staff can access permitted modules
    ↓
Module Access (Based on Assigned Roles + Permissions)
    ├─ Trainer: Training Sessions tab
    ├─ HR: Employee Management tab
    ├─ Finance: Finance tab
    ├─ Frontdesk: Frontdesk tab
    └─ Manager: Multiple tabs
    ↓
Daily Operations
    └─ Perform assigned tasks
```

---

## 2. Data Flow: Membership Payment

```
┌─────────────────────────────────────────────────────────────┐
│                 CASH PAYMENT FLOW                           │
└─────────────────────────────────────────────────────────────┘

MEMBER SUBMITS PAYMENT REQUEST:
  POST /api/member/memberships/{id}/submit-payment
  Payload: { payment_method: 'cash' }
  
  ↓ Backend Updates:
  
  MembershipPayment:
    ├─ amount = membership_fee.price
    ├─ payment_method = 'cash'
    ├─ payment_channel = 'cash'
    ├─ status = 'pending_frontdesk_payment'    ◄─── Key Status
    └─ paymongo_checkout_id = NULL

MEMBER GOES TO TRAINING CENTER & PAYS CASH:
  Member brings cash, hands to frontdesk staff

FRONTDESK RECEIVES PAYMENT:
  POST /api/frontdesk/payments/{id}/receive
  
  ↓ Backend Updates:
  
  MembershipPayment:
    ├─ received_by_user_id = frontdesk_user_id
    ├─ received_at = now
    ├─ status = 'pending_finance_payment'     ◄─── Status Updated
    └─ Amount: $X received

FRONTDESK REMITS TO FINANCE:
  POST /api/frontdesk/payments/{id}/remit
  
  ↓ Backend Updates:
  
  MembershipPayment:
    ├─ remitted_by_user_id = frontdesk_user_id
    ├─ remitted_at = now
    └─ status = 'pending_finance_payment'

FINANCE APPROVES PAYMENT:
  POST /api/finance/payments/{id}/receive
  OR
  POST /api/finance/payments/{id}/approve
  
  ↓ Backend Updates:
  
  MembershipPayment:
    ├─ approved_by_user_id = finance_user_id
    ├─ approved_at = now
    ├─ status = 'paid'                       ◄─── PAID! Membership Activated
    └─ [Sends notification to member]
  
  MembershipApplication:
    ├─ status = 'approved'
    ├─ approved_at = now
    └─ approved_by = finance_user_id

MEMBERSHIP ACTIVATED:
  ├─ Expiry Date: approved_at + membership_fee.duration_months
  ├─ Member can now book training sessions
  └─ Member can attend training

STATUS JOURNEY: pending_frontdesk_payment → pending_finance_payment → paid


┌─────────────────────────────────────────────────────────────┐
│              PAYMONGO ONLINE PAYMENT FLOW                   │
└─────────────────────────────────────────────────────────────┘

MEMBER INITIATES ONLINE PAYMENT:
  POST /api/member/memberships/{id}/create-paymongo-checkout
  Payload: {
    success_url: 'http://localhost:3000/member/dashboard',
    cancel_url: 'http://localhost:3000/member/memberships'
  }
  
  ↓ Backend:
  
  1. Validates application status
  2. Calls PayMongoService.createCheckout()
  3. Returns checkout_url + checkout_id
  4. Updates MembershipPayment:
     ├─ paymongo_checkout_id = 'checkout_...'
     ├─ status = 'awaiting_payment_gateway'
     └─ [Stores reference for webhook]

RESPONSE:
  {
    checkout_id: 'checkout_abc123',
    checkout_url: 'https://checkout.paymongo.com/sess_...'
  }

FRONTEND REDIRECTS TO PAYMONGO:
  ├─ Opens checkout_url
  ├─ PayMongo hosted page loads
  └─ Member on PayMongo, NOT our site

MEMBER SELECTS PAYMENT METHOD:
  ├─ GCash (most common in Philippines)
  ├─ PayMaya
  └─ Credit/Debit Card

MEMBER COMPLETES PAYMENT:
  ├─ Enters payment details
  ├─ Confirms payment
  ├─ PayMongo processes payment
  └─ Payment authorized/completed

PAYMONGO SENDS WEBHOOK:
  POST /api/webhooks/paymongo/checkout-completed
  
  Event: 'checkout_session.payment.paid'
  Headers: {
    'X-Paymongo-Signature': 'sha256=...'  (HMAC signature)
  }
  
  ↓ Backend:
  
  1. Verifies HMAC signature with PAYMONGO_WEBHOOK_SECRET
  2. If signature invalid → Return 403 Forbidden
  3. If signature valid:
     ├─ Parses webhook payload
     ├─ Finds MembershipPayment by checkout_id
     ├─ Updates:
     │  ├─ paymongo_payment_reference = webhook_reference
     │  ├─ status = 'awaiting_frontdesk_payment'
     │  ├─ paymongo_event_id = event_id (for idempotency)
     │  └─ webhook_received_at = now
     ├─ Logs transaction
     └─ Returns HTTP 200 OK

FRONTEND POLLS FOR PAYMENT STATUS:
  Calls: GET /api/member/memberships/{id}
  ├─ Every 1.5 seconds
  ├─ Maximum 8 attempts (12 seconds total)
  ├─ Stops when status changes to 'paid'
  └─ If timeout: "Still processing, check later"

FRONTDESK CONFIRMS RECEIPT:
  POST /api/frontdesk/payments/{id}/receive
  
  ↓ Backend Updates:
  
  MembershipPayment:
    ├─ received_by_user_id = frontdesk_user_id
    ├─ received_at = now
    ├─ status = 'pending_finance_payment'
    └─ [Note: Already received online, frontdesk just confirms]

FINANCE APPROVES:
  POST /api/finance/payments/{id}/approve
  
  ↓ Backend Updates:
  
  MembershipPayment:
    ├─ status = 'paid'
    └─ [Membership activated]

MEMBER NOTIFIED:
  ├─ Dashboard shows "Membership Active"
  ├─ Can now book training sessions
  └─ Shows expiry date

STATUS JOURNEY: 
  awaiting_payment_gateway → awaiting_frontdesk_payment 
  → pending_finance_payment → paid
```

---

## 3. Permission Hierarchy

```
┌─────────────────────────────────────────────────────────────┐
│                   PERMISSION LEVELS                         │
└─────────────────────────────────────────────────────────────┘

For each module {module}, permissions are:

  {module}_view
    ├─ Can view/read data
    ├─ Cannot create, edit, or delete
    └─ Read-only access

  {module}_manage
    ├─ Can create, update, delete data
    ├─ Can perform business operations
    └─ Can modify records

  {module}_approve_reject
    ├─ Can approve or reject items
    ├─ Decision-making power
    └─ Usually managers/executives only

  {module}_full_access
    ├─ Can do everything: view + manage + approve
    ├─ Superuser level for that module
    └─ Usually assigned to owners/admins

PERMISSION ASSIGNMENT EXAMPLES:

  Trainer (Trainer Role):
    ├─ training_sessions_view ✓
    ├─ training_sessions_manage ✓
    ├─ staff_accounts_view ✓
    └─ finance_manage ✗ (no access)

  HR Manager (HR Manager Role):
    ├─ employees_full_access ✓
    ├─ attendance_manage ✓
    ├─ leave_management_approve_reject ✓
    ├─ payroll_view ✓
    └─ finance_manage ✗ (no access)

  Finance Manager (Finance Role):
    ├─ finance_manage ✓
    ├─ finance_accounting_manage ✓
    ├─ finance_receivables_manage ✓
    ├─ payroll_view ✓
    └─ employees_manage ✗ (no access)

  Owner (Owner Role):
    ├─ (All permissions by default)
    └─ Can assign/revoke permissions for staff

  Admin (Admin Role):
    ├─ system_level permissions only
    └─ Cannot access training center-level data
```

---

## 4. Module Access By Role

```
┌──────────────────────────────────────────────────────────────────┐
│  ROLE -> ACCESSIBLE MODULES (Based on Assigned Permissions)      │
└──────────────────────────────────────────────────────────────────┘

ADMIN:
  └─ /admin/dashboard
     ├─ Pending training centers (approve/reject)
     ├─ Pending members (verify/approve)
     ├─ System settings
     └─ Platform-level reports

OWNER:
  └─ /dashboard/app (after approval)
     ├─ Training center settings
     ├─ Staff management (create accounts, assign roles)
     ├─ Membership configuration
     ├─ Training session management
     ├─ Financial overview
     └─ Full control over training center

TRAINER:
  └─ /role-dashboard?tab=training-sessions
     ├─ Create training sessions
     ├─ Schedule sessions
     ├─ Check-in/out members
     ├─ Track attendance
     └─ View session financials

FRONTDESK:
  └─ /role-dashboard?tab=frontdesk
     ├─ Member applications (approve/reject)
     ├─ Cash payment receipt
     ├─ Payment remittance
     ├─ Announcements
     └─ Member directory

FINANCE:
  └─ /role-dashboard?tab=finance
     ├─ Payment approvals
     ├─ Payroll approval
     ├─ Financial reports
     ├─ Accounting entries
     └─ Receivables/Payables

HR MANAGER:
  └─ /role-dashboard?tab=employee-management
     ├─ Employee directory
     ├─ Attendance tracking
     ├─ Leave request approval
     ├─ Leave balance management
     ├─ Payroll generation
     ├─ Overtime approval
     └─ Holiday management

MANAGER:
  └─ /role-dashboard (All tabs based on permissions)
     ├─ Cross-module access
     └─ Operations oversight

MEMBER:
  └─ /member/dashboard
     ├─ Browse training centers
     ├─ Submit membership application
     ├─ Make payments
     ├─ View membership status
     ├─ Book trainer sessions
     └─ View training history

EMPLOYEE (Generic Staff):
  └─ /role-dashboard (Limited access)
     ├─ View own schedules
     ├─ Submit leave requests
     ├─ View own payroll
     └─ Based on specific permissions
```

---

## 5. Authentication Token Flow

```
┌──────────────────────────────────────────────────────┐
│          SANCTUM TOKEN AUTHENTICATION               │
└──────────────────────────────────────────────────────┘

LOGIN:
  POST /api/login
  Payload: { email, password }
  
  ↓ Backend Validation:
  
  1. Find user by email
  2. Verify password hash
  3. Check verification status (if required)
  4. Create API token via Sanctum
     ├─ Token stored in personal_access_tokens table
     ├─ Token has expiration (if configured)
     └─ Token tied to user_id
  5. Return token in response

RESPONSE:
  {
    token: 'X|YZ...',  // Sanctum token format
    user: {
      id,
      email,
      name,
      role,
      assigned_roles: ['trainer', 'manager'],
      permission_names: ['training_sessions_view', ...]
    }
  }

FRONTEND STORAGE:
  localStorage.setItem('token', 'X|YZ...')
  OR (for members)
  localStorage.setItem('member_token', 'X|YZ...')

SUBSEQUENT API CALLS:
  GET /api/user
  Headers: {
    'Authorization': 'Bearer X|YZ...'
  }
  
  ↓ Backend Processing:
  
  1. Middleware checks Authorization header
  2. Extracts token from "Bearer {token}"
  3. Looks up token in personal_access_tokens
  4. Verifies token hasn't expired
  5. Gets associated user
  6. Sets $request->user() to that user
  7. Proceeds with request

LOGOUT:
  POST /api/logout
  Headers: { 'Authorization': 'Bearer X|YZ...' }
  
  ↓ Backend:
  
  1. Finds current token in personal_access_tokens
  2. Deletes token (or marks revoked)
  3. All subsequent API calls with this token fail (401)

FRONTEND LOGOUT:
  localStorage.removeItem('token')
  localStorage.removeItem('member_token')
  Redirect to /login

TOKEN VALIDATION:
  If API returns 401 Unauthorized:
    ├─ Token is invalid/expired
    ├─ Frontend:
    │  ├─ Clears localStorage
    │  └─ Redirects to /login
    └─ User must log in again

TOKEN PERSISTENCE:
  On page refresh:
    ├─ Token still in localStorage
    ├─ Router guard calls GET /api/user
    ├─ If token valid: Load user data, proceed
    ├─ If token invalid (401): Redirect to /login
    └─ User remains logged in (session doesn't break)
```

---

## 6. Payment Status Lifecycle

```
MEMBERSHIP_PAYMENT STATUSES:

'pending'
  ├─ Payment record created
  ├─ Member hasn't initiated payment yet
  └─ Valid for: ~5 minutes before expiring
  
'pending_frontdesk_payment' (CASH ONLY)
  ├─ Member submitted cash payment
  ├─ Frontdesk hasn't received yet
  └─ Waiting for: Frontdesk to mark received
  
'pending_finance_payment'
  ├─ Frontdesk received cash OR Online payment confirmed
  ├─ Finance hasn't approved yet
  └─ Waiting for: Finance to approve
  
'awaiting_payment_gateway' (ONLINE ONLY)
  ├─ PayMongo checkout session created
  ├─ Member redirected to PayMongo
  └─ Waiting for: Member to complete payment OR timeout
  
'awaiting_frontdesk_payment' (ONLINE ONLY)
  ├─ PayMongo payment received (webhook fired)
  ├─ Payment verified by PayMongo
  ├─ Frontdesk hasn't confirmed yet
  └─ Waiting for: Frontdesk to confirm receipt
  
'paid' ✓ ACTIVE MEMBERSHIP
  ├─ Payment received AND approved
  ├─ Membership is NOW ACTIVE
  ├─ Member can: Book training sessions
  ├─ Expires at: approved_at + duration_months
  └─ Member can renew when expiring
  
'rejected' ✗
  ├─ Finance rejected payment (fraud, error, etc.)
  ├─ Membership NOT active
  └─ Member can: Try another payment method

MEMBERSHIP_APPLICATION STATUSES:

'pending'
  ├─ Member submitted application
  ├─ Frontdesk reviews
  └─ Waiting for: Frontdesk approval
  
'approved'
  ├─ Frontdesk approved application
  ├─ Now waiting for payment
  └─ Once payment received → Membership active
  
'rejected'
  ├─ Frontdesk rejected application
  ├─ Shows rejection reason to member
  └─ Member can resubmit or try another TC
  
'payment_pending'
  ├─ Approved application, payment in progress
  └─ Waiting for: Payment completion
```

---

## 7. Leave Balance Calculation (Philippines)

```
STANDARD ANNUAL ENTITLEMENTS (Philippine Labor Code):

vacation_leave              15 days    (Company standard, not mandated)
sick_leave                  15 days    (Company standard)
service_incentive_leave     5 days     (RA 2018, Labor Code Art. 95)
maternity_leave            105 days    (RA 11210 - Expanded Maternity Leave)
paternity_leave              7 days    (RA 8187 - Paternity Leave Act)
solo_parent_leave            7 days    (RA 8972 - Solo Parents' Welfare)
special_leave_women         60 days    (RA 9710 - Magna Carta for Women)
vawc_leave                  10 days    (RA 9262 - VAWC Law)
bereavement_leave            3 days    (Company policy)
emergency_leave              3 days    (Company policy)

LEAVE BALANCE TRACKING:

HrLeaveBalance table stores:
  ├─ training_center_id
  ├─ employee_id
  ├─ year                    (tracks by year)
  ├─ leave_type              (e.g., 'vacation_leave')
  ├─ entitled_days           (15 for VL)
  ├─ used_days               (accumulated)
  └─ remaining_days = entitled_days - used_days

WHEN EMPLOYEE TAKES LEAVE:

1. Employee submits leave request
   └─ start_date, end_date, leave_type

2. System calculates days:
   ├─ Days = (end_date - start_date).days + 1
   ├─ Subtract weekends/holidays
   └─ = working days to deduct

3. System checks balance:
   ├─ HrLeaveBalance where leave_type AND year matches
   ├─ remaining_days >= working_days ?
   │  ├─ Yes: Deduct and create HrLeaveRequest
   │  └─ No: Reject request (insufficient balance)
   └─ If approved: used_days += working_days

4. Leave request status:
   ├─ 'pending' (awaiting manager approval)
   ├─ 'approved' (manager approved)
   ├─ 'rejected' (manager rejected)
   └─ Once approved: Leave taken AND balance updated

LEAVE CONVERSION (MONETIZATION):

1. Employee has unused leave (e.g., 10 VL days)

2. Employee requests conversion:
   └─ leave_type: 'vacation_leave', days_requested: 10

3. System calculates amount:
   ├─ daily_rate = (monthly_salary / 22) working days
   ├─ total_amount = daily_rate * days_requested
   └─ = money equivalent

4. Manager approves/rejects

5. If approved:
   ├─ Added to next payroll as separate line item
   ├─ After payroll release: Leave deducted from balance
   └─ Employee gets cash

YEAR-END RESET:

1. Each anniversary or specific date
2. System creates new HrLeaveBalance records
   ├─ year = next year
   ├─ entitled_days = 15 (or configured)
   ├─ used_days = 0
   └─ For each leave_type
3. Old balance becomes history (archived)
4. Employee can carry over unused days (if policy allows)
```

---

## 8. API Endpoint Categories

```
┌─────────────────────────────────────────────────────────────┐
│                    API ENDPOINTS SUMMARY                    │
└─────────────────────────────────────────────────────────────┘

PUBLIC ENDPOINTS (No auth required):
  POST   /api/register                              - Owner registration
  POST   /api/verify-otp                            - Verify OTP
  POST   /api/resend-otp                            - Resend OTP
  POST   /api/login                                 - Login
  POST   /api/check-email                           - Email availability
  POST   /api/contact                               - Contact form
  GET    /api/public/stats                          - Public statistics
  POST   /api/member/register                       - Member registration
  POST   /api/member/verify-otp                     - Member verify OTP
  POST   /api/forgot-password                       - Password reset request
  POST   /api/webhooks/paymongo/checkout-completed  - PayMongo webhook

AUTHENTICATION ENDPOINTS:
  POST   /api/login                                 - Login
  POST   /api/logout                                - Logout
  GET    /api/user                                  - Get current user
  POST   /api/change-password-first-login           - First login password change

MEMBER ENDPOINTS:
  GET    /api/member/training-centers               - Browse centers
  GET    /api/member/training-centers/{id}          - View center details
  POST   /api/member/memberships                    - Submit application
  GET    /api/member/memberships                    - View my applications
  POST   /api/member/memberships/{id}/submit-payment - Submit payment
  POST   /api/member/memberships/{id}/create-paymongo-checkout - PayMongo checkout
  GET    /api/member/trainer-sessions               - Browse sessions
  POST   /api/member/trainer-sessions/{id}/book     - Book session

FRONTDESK ENDPOINTS:
  GET    /api/memberships                           - View applications
  POST   /api/frontdesk/memberships/{id}/approve    - Approve application
  POST   /api/frontdesk/memberships/{id}/reject     - Reject application
  POST   /api/frontdesk/payments/{id}/receive       - Receive cash
  POST   /api/frontdesk/payments/{id}/remit         - Remit to finance
  GET    /api/announcements                         - View announcements
  POST   /api/announcements                         - Create announcement

FINANCE ENDPOINTS:
  GET    /api/finance/payments                      - View payments
  POST   /api/finance/payments/{id}/approve         - Approve payment
  POST   /api/finance/payments/{id}/reject          - Reject payment
  POST   /api/hr/payroll/finance-review             - Finance review
  POST   /api/hr/payroll/release                    - Release payroll

HR ENDPOINTS:
  GET    /api/hr/employees                          - View employees
  POST   /api/hr/employees                          - Create employee
  GET    /api/hr/attendance                         - View attendance
  POST   /api/hr/attendance                         - Mark attendance
  GET    /api/hr/leave-requests                     - View leave requests
  POST   /api/hr/leave-requests                     - Submit leave request
  GET    /api/hr/leave-balances                     - View leave balances
  GET    /api/hr/leave-conversions                  - View conversions
  POST   /api/hr/leave-conversions                  - Request conversion
  GET    /api/hr/payroll                            - View payroll
  POST   /api/hr/payroll                            - Generate payroll

TRAINING ENDPOINTS:
  GET    /api/trainer-sessions                      - View sessions
  POST   /api/trainer-sessions                      - Create session
  POST   /api/trainer-sessions/{id}/check-in        - Check in
  POST   /api/trainer-sessions/{id}/check-out       - Check out

RBAC ENDPOINTS:
  GET    /api/roles-permissions/all-roles           - All roles
  GET    /api/roles-permissions/all-permissions     - All permissions
  GET    /api/users/list-with-permissions           - Staff with permissions
  PATCH  /api/users/{id}/update-permissions         - Update permissions
  POST   /api/staff/create-with-roles               - Create staff

ADMIN ENDPOINTS:
  GET    /api/admin/pending-training-centers        - Pending centers
  POST   /api/admin/approve/{id}                    - Approve center
  POST   /api/admin/reject/{id}                     - Reject center
  GET    /api/admin/pending-members                 - Pending members
  POST   /api/admin/approve-member/{id}             - Approve member

SETTINGS ENDPOINTS:
  GET    /api/settings                              - Get settings
  PUT    /api/settings/profile                      - Update profile
  PUT    /api/settings/password                     - Change password
  PUT    /api/settings/notifications                - Update notifications
```

---

## 9. Key Database Relationships Quick View

```
users
  ├─ hasOne(TrainingCenter)
  ├─ belongsTo(TrainingCenter, 'training_center_id')
  ├─ hasMany(MembershipApplication, 'user_id')
  ├─ hasMany(HrLeaveRequest, 'approved_by')
  ├─ belongsToMany(Role)         via model_has_roles
  └─ belongsToMany(Permission)   via model_has_permissions

training_centers
  ├─ belongsTo(User)
  ├─ hasMany(TrainingCenterDocument)
  ├─ hasMany(TrainingCenterOffer)
  ├─ hasMany(User, 'training_center_id')
  ├─ hasMany(MembershipApplication)
  ├─ hasMany(TrainerSession)
  └─ hasMany(HrEmployee)

membership_applications
  ├─ belongsTo(User, 'user_id')
  ├─ belongsTo(TrainingCenter)
  ├─ belongsTo(TrainingCenterOffer)
  ├─ belongsTo(MembershipFee)
  └─ hasOne(MembershipPayment)

membership_payments
  ├─ belongsTo(MembershipApplication)
  └─ Tracks: status, payment_method, amount, paymongo_checkout_id

hr_employees
  ├─ belongsTo(TrainingCenter)
  ├─ hasMany(HrAttendance)
  ├─ hasMany(HrLeaveRequest)
  ├─ hasMany(HrLeaveBalance)
  └─ hasMany(HrPayroll)

hr_leave_balances
  ├─ belongsTo(HrEmployee)
  └─ Tracks: year, leave_type, entitled_days, used_days

trainer_sessions
  ├─ belongsTo(TrainingCenter)
  ├─ belongsTo(User, 'trainer_id')
  ├─ hasMany(TrainerSessionBooking)
  ├─ hasMany(TrainerSessionAttendance)
  └─ hasMany(User, 'requested_member_id')

roles (Spatie)
  ├─ belongsToMany(Permission)  via role_has_permissions
  ├─ belongsToMany(User)        via model_has_roles
  └─ name: 'trainer', 'finance', 'hr', etc.

permissions (Spatie)
  ├─ belongsToMany(Role)   via role_has_permissions
  ├─ belongsToMany(User)   via model_has_permissions
  └─ name: 'finance_manage', 'payroll_view', etc.
```

---

## 10. Common Debugging Checklist

```
MEMBER NOT SEEING TRAINING CENTERS?
  □ Training center status must be 'approved'
  □ Training center must have:
    ├─ Valid location (lat/lng not 0,0)
    ├─ Active offers (is_active=true)
    ├─ Active membership fees (is_active=true)
    └─ Active trainer sessions
  □ Member status must be 'approved'
  □ Check: GET /api/member/training-centers

STAFF NOT SEEING DASHBOARD TABS?
  □ Check assigned permissions:
    ├─ GET /api/user → check permission_names array
    └─ POST /api/users/{id}/update-permissions if needed
  □ Permissions must match tab module:
    ├─ Training Sessions → needs training_sessions_*
    ├─ Finance → needs finance_*
    └─ HR → needs employees_*, attendance_*, leave_*

PAYMENT STUCK IN PENDING?
  Cash Payment:
    □ Frontdesk must call: POST /api/frontdesk/payments/{id}/receive
    □ Then Finance must call: POST /api/finance/payments/{id}/approve
  
  Online Payment:
    □ Check webhook received: Review PAYMONGO_WEBHOOK_SECRET
    □ Check payment status in MembershipPayment table
    □ Verify checkout session completed in PayMongo dashboard

LEAVE REQUEST REJECTED FOR INSUFFICIENT BALANCE?
  □ Check HrLeaveBalance for leave_type and current year
  □ Verify entitled_days is configured correctly
  □ Check used_days doesn't exceed entitled_days
  □ Look for approved leave requests that already deducted days

STAFF CAN'T LOG IN?
  □ Check User.is_verified for email verification
  □ Check password is hashed correctly (Password::make())
  □ Check User.password_changed_at is not null for non-first-login
  □ If inactive employee: Check User.status = 'active'
  □ Check token generation: Sanctum tokens stored?

PERMISSION DENIED ERROR (403)?
  □ Check required permissions in middleware
  □ Check user.permission_names includes required permission
  □ Check Spatie role_has_permissions for role
  □ Check model_has_permissions for direct assignment
  □ Clear permission cache: php artisan permission:cache-reset

PAYROLL CALCULATION WRONG?
  □ Check attendance records (check_in, check_out, hours_worked)
  □ Check leave deductions (leave requests with approved status)
  □ Check leave conversion additions (approved conversions)
  □ Verify daily_rate = monthly_salary / 22
  □ Check overtime hours if included
  □ Review manual adjustments in HrPayroll table
```

---

**End of Quick Reference Guide**
