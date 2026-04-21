# Combat Sports Platform - System Architecture & Flow Documentation

**Date**: April 19, 2026  
**System**: Combat Sports Platform (Training Center Management + Membership Management)  
**Tech Stack**: Laravel 11 (Backend) + Vue 3 (Frontend) + MySQL (Database)

---

## Table of Contents

1. [System Overview](#system-overview)
2. [Entry Points & URLs](#entry-points--urls)
3. [Authentication Flow](#authentication-flow)
4. [User Types & Roles](#user-types--roles)
5. [Main Modules](#main-modules)
6. [Database Models & Relationships](#database-models--relationships)
7. [Request/Response Flow](#requestresponse-flow)
8. [Key Business Workflows](#key-business-workflows)
9. [Permission/RBAC System](#permissionrbac-system)
10. [System Architecture Diagram](#system-architecture-diagram)

---

## System Overview

This is a **multi-tenant training center management platform** that serves three primary user groups:

- **Admins**: System administrators who approve training centers and manage platform-level issues
- **Training Center Owners**: Business owners who set up training centers and manage staff/members
- **Members**: End-users who register for memberships and training sessions
- **Staff/Employees**: HR staff, trainers, frontdesk, finance, managers working at training centers

### Core Business Logic
1. **Training Center Registration** → OTP Verification → Admin Approval → Training Begins
2. **Member Registration** → Membership Application → Payment Processing → Approved Membership
3. **Employee Management** → Attendance Tracking → Leave Management → Payroll Processing
4. **Training Sessions** → Trainer Management → Member Bookings → Session Completion

---

## Entry Points & URLs

### Frontend Entry Point
```
URL: http://localhost:3000 (Development)
Frontend Framework: Vue 3 with Vite bundler
Entry File: frontend/src/main.ts
App Root: frontend/src/App.vue
Router: frontend/src/router/index.js
```

### API Entry Points
```
Base URL: http://localhost:8000/api

PUBLIC ROUTES (No Authentication):
  POST /register                          - Training center owner registration
  POST /verify-otp                        - Verify OTP after registration
  POST /member/register                   - Member registration
  POST /login                             - Login (all user types)
  POST /contact                           - Contact form submission
  GET  /public/stats                      - Public statistics

AUTHENTICATED ROUTES (Require Bearer Token):
  All routes listed below require: Authorization: Bearer {token}
```

### Main Frontend Pages/Routes

| Route | Component | Accessible By | Purpose |
|-------|-----------|---------------|---------|
| `/` | LandingPage | Public | Marketing/landing page |
| `/login` | Login | Public | User login |
| `/register` | Register | Public | Owner registration |
| `/register/member` | RegisterMember | Public | Member registration |
| `/admin/dashboard` | AdminDashboard | Admin | Admin controls |
| `/dashboard/requirements` | Dashboard | Owner | Training center requirements (pending) |
| `/dashboard/app` | TrainingDashboard | Owner | Full training center dashboard (approved) |
| `/role-dashboard` | DynamicRoleDashboard | Staff | Staff role-based dashboard |
| `/role-dashboard?tab=employee-management` | (HR Module) | HR/Manager | HR employee management |
| `/role-dashboard?tab=finance` | (Finance Module) | Finance | Financial management |
| `/role-dashboard?tab=frontdesk` | (Frontdesk Module) | Frontdesk | Member check-ins/applications |
| `/member/dashboard` | MemberDashboard | Member | Member home dashboard |
| `/member/verification` | MemberVerification | Member | Member verification (pending) |

---

## Authentication Flow

### 1. Registration Flow (Training Center Owner)

```
User visits /register
    ↓
Enters: First Name, Middle Name, Last Name, Email, Password, Center Name, Address, Zip Code
    ↓
[Frontend validates locally]
    ↓
POST /api/register
    ├─ Backend validates all fields
    ├─ Checks email uniqueness
    ├─ Creates User record (role='owner', is_verified=false)
    ├─ Creates TrainingCenter record (status='pending')
    ├─ Generates 6-digit OTP
    ├─ Sends OTP via email
    └─ Returns user_id and otp_expires_at

User receives OTP email
    ↓
Enters OTP on screen
    ↓
POST /api/verify-otp
    ├─ Validates OTP code
    ├─ Checks OTP expiration (10 minutes)
    ├─ Updates User (is_verified=true, email_verified_at=now)
    ├─ Creates API token via Sanctum
    └─ Returns token + user data

Frontend stores token in localStorage (as 'token')
    ↓
Redirected to /dashboard/requirements (pending training center setup)
```

### 2. Login Flow

```
User visits /login
    ↓
Enters: Email, Password
    ↓
POST /api/login
    ├─ Finds User by email
    ├─ Verifies password hash
    ├─ Checks if email is verified
    │  ├─ If not verified AND is owner with approved TC → Allow
    │  ├─ If not verified AND is other type → Reject (403)
    │  └─ If verified OR is admin → Allow
    ├─ Checks if employee account is not 'inactive'
    ├─ Creates API token via Sanctum
    └─ Returns token + user data (with roles, permissions, assigned_roles)

Frontend stores token in localStorage
    ↓
Router.beforeEach() guard executes:
    ├─ Checks if route requires authentication
    ├─ Verifies token by calling GET /api/user
    ├─ Loads user roles, permissions, custom_role_profile
    ├─ Determines designated dashboard path based on role
    ├─ Redirects to appropriate dashboard
    └─ OR shows 401 error

First-time staff login:
    ├─ App.vue component checks password_changed_at field
    ├─ If null (password never changed) → Shows modal
    └─ User MUST change password before accessing system
```

### 3. Token Management

```
Token Type: Laravel Sanctum (Bearer token)
Location: HTTP Header Authorization: Bearer {token}
Alternative: localStorage key 'token' or 'member_token'
Expiration: Configured in config/sanctum.php (null = no expiration by default)

API Service (frontend/src/services/api.js):
    ├─ Intercepts all requests
    ├─ Adds Authorization header automatically
    ├─ Handles 401 responses → Clears token + redirects to /login
    └─ Handles CORS headers

Session Revocation:
    POST /api/logout
    ├─ Revokes all tokens for current user
    └─ Clears frontend localStorage
```

---

## User Types & Roles

### 1. Admin (System Administrator)
```
Role: 'admin'
is_admin: true
Database: users table (no training_center_id)

Capabilities:
  ✓ View all pending training centers
  ✓ Approve/reject training center applications
  ✓ View all approved training centers
  ✓ View pending members
  ✓ Manage system-level settings
  ✓ View all users (if needed)

Dashboard: /admin/dashboard
Protected By: CheckRole middleware ('admin')
```

### 2. Training Center Owner
```
Role: 'owner'
Database: users table (user_id field)
Related Table: training_centers (has one)

Capabilities:
  ✓ Manage training center details (address, contact, documents)
  ✓ Create and manage staff accounts
  ✓ View all staff (employees, trainers, managers, etc.)
  ✓ Assign RBAC roles to staff
  ✓ Enable/disable RBAC mode for training center
  ✓ Define custom role profiles
  ✓ View training center dashboard (once approved)

Workflow by Training Center Status:
  ├─ pending → /dashboard/requirements (upload documents, wait for approval)
  ├─ rejected → /dashboard/requirements (fix issues, resubmit)
  └─ approved → /dashboard/app (full dashboard)

Database Relationships:
  ├─ hasOne(TrainingCenter) - the training center they own
  ├─ hasMany(Users) - all staff they created
  └─ Roles: 'owner' (primary), custom RBAC roles assigned via Spatie

First Time Setup:
  1. Register at /register
  2. Receive OTP, verify email
  3. Redirected to /dashboard/requirements
  4. Upload required documents
  5. Admin reviews and approves
  6. Redirected to /dashboard/app
```

### 3. Member (Customer/End User)
```
Role: 'member'
Database: users table (training_center_id = null)

Capabilities:
  ✓ View approved training centers
  ✓ Submit membership applications
  ✓ Make payments for memberships
  ✓ View available trainer sessions
  ✓ Book trainer sessions
  ✓ View membership status and expiry

Workflow:
  ├─ Register at /register/member
  ├─ Verify email with OTP
  ├─ Redirect to /member/verification (unverified status)
  ├─ Upload ID document and submit verification
  ├─ Wait for approval (status = pending_approval)
  ├─ Once approved (status = approved) → /member/dashboard
  └─ Browse and apply for memberships

Payment Flow:
  ├─ Select training center
  ├─ Choose membership offer & fee
  ├─ Choose payment method:
  │  ├─ Cash: Pay in person → Frontdesk receives
  │  └─ Online (PayMongo): GCash/PayMaya/Card
  ├─ Submit payment (online goes to webhook)
  ├─ Frontdesk/Finance approves
  ├─ Membership activated → Can book training
  └─ Membership valid for duration_months

Database Relationships:
  ├─ hasMany(MembershipApplications)
  ├─ hasMany(MemberDocuments)
  ├─ hasOne(TrainingCenter) via belongsToTrainingCenter (null for member)
  └─ Roles: 'member' (primary), no other roles
```

### 4. Employee/Staff (Internal Staff)

```
Created By: Training center owner or HR manager
Created Via: /api/staff/create-with-roles or forms
Role: Primary role column + Assigned roles (Spatie RBAC)

Staff can have one or more of these roles:
  - 'employee' (generic staff)
  - 'trainer' (conducts training sessions)
  - 'frontdesk' (handles member check-ins, memberships)
  - 'finance' (manages payments, invoices)
  - 'hr' (manages employees, HR)
  - 'hr_manager' (manages HR staff)
  - 'manager' (manages operations)
  - Custom training-center-specific roles

Created By User:
  ├─ created_by_user_id = owner/manager's user_id
  ├─ training_center_id = their training center ID
  ├─ is_admin = false
  ├─ role = primary role (e.g., 'trainer')
  └─ Assigned via hasMany(roles) - Spatie relationship

First Login:
  ├─ Password is set by owner at creation
  ├─ password_changed_at = null
  ├─ On login: FirstLoginPasswordChange modal appears
  ├─ User MUST change password
  ├─ Only then can access system

After First Login:
  ├─ Redirected to /role-dashboard
  ├─ Module access determined by permissions
  ├─ Tab visibility based on assigned roles and permissions

Permissions:
  ├─ Assigned via Spatie Permission
  ├─ Named like: payroll_view, payroll_manage, finance_full_access, etc.
  ├─ Can be assigned to:
  │  ├─ User directly (via grantPermissionToUser)
  │  └─ Role (which user inherits)
  └─ Checked via middleware('permission:permission_name,...)')
```

---

## Main Modules

### 1. Training Center Management (Owner Module)

**Location**: `/dashboard/app` (after approval)

**Capabilities**:
- View training center details and status
- Update location/address
- Upload and manage required documents
- Configure membership offers (packages, pricing)
- Manage trainer sessions (schedule, pricing)
- Set holidays
- View staff directory

**Database Tables**:
- `training_centers` - Main training center data
- `training_center_documents` - Uploaded documents (permits, certificates, etc.)
- `training_center_offers` - Service offerings (boxing, mma, yoga, etc.)
- `training_center_role_profiles` - Custom role templates
- `users` (training_center_id != null) - Staff belonging to center

### 2. HR Management Module (HR/HR Manager/Manager)

**Location**: `/role-dashboard?tab=employee-management`

**Capabilities**:
- View all employees at training center
- Create new employee accounts
- Manage employee details (position, salary, hire date)
- Track attendance (check-in/check-out)
- Manage leave requests (approve, reject)
- Track leave balances
- Process leave conversions (monetize unused leave)
- Generate payroll
- View payroll approval queues
- Manage holidays
- Handle overtime requests

**Key Workflows**:
1. **Attendance Tracking**:
   - Employees check in/out daily
   - System calculates hours worked
   - Absences flagged for explanation
   
2. **Leave Management**:
   - Employee submits leave request (start_date, end_date, leave_type)
   - System deducts from leave balance
   - HR manager approves or rejects
   - Once approved, leave is recorded and employee is not expected to work
   
3. **Payroll Processing**:
   - HR generates payroll for a period
   - System calculates based on:
     - Base salary
     - Attendance hours
     - Leave days
     - Overtime hours
     - Leave conversions (monetized)
   - HR manager reviews and submits
   - Finance reviews and approves
   - Owner final review (optional)
   - Finance releases payments

**Database Tables**:
- `users` - Staff accounts
- `hr_employees` - Detailed employee records
- `hr_attendance` - Daily attendance logs
- `hr_leave_requests` - Leave applications
- `hr_leave_balances` - Tracked leave days per type per year
- `hr_leave_conversions` - Leave monetization requests
- `hr_payroll` - Payroll records
- `holidays` - Training center holidays

### 3. Finance Module (Finance Staff)

**Location**: `/role-dashboard?tab=finance`

**Capabilities**:
- View all membership payments
- Approve/reject membership payments
- Receive cash payments from frontdesk
- Remit payments to bank
- View payroll records
- Approve payroll for release
- Release payroll payments
- View financial reports
- Manage accounting entries (accounting, receivables, payables)

**Key Workflows**:
1. **Membership Payment Processing**:
   ```
   Member submits payment (cash or online)
     ├─ Cash: Frontdesk receives → marks "pending_frontdesk_payment"
     └─ Online: PayMongo webhook → marks "awaiting_frontdesk_payment"
       ├─ Frontdesk receives payment confirmation
       ├─ Remits to Finance → marks "pending_finance_payment"
       └─ Finance approves → marks "paid" → Membership activated
   ```
   
2. **Payroll Processing**:
   - HR submits payroll
   - Finance reviews (accounting, deductions, taxes)
   - Finance approves
   - Finance releases (sends to payroll system)
   - Employees receive payment

**Database Tables**:
- `membership_payments` - Payment records
- `membership_applications` - Related applications
- `hr_payroll` - Payroll records
- `paymongo_*` - Payment gateway data (implicitly tracked)

### 4. Frontdesk Module (Frontdesk Staff)

**Location**: `/role-dashboard?tab=frontdesk`

**Capabilities**:
- View membership applications
- Approve/reject membership applications
- Receive cash payments
- Remit payments to finance
- View member check-ins
- Announce membership expirations
- Create announcements
- Check member status

**Key Workflows**:
1. **Member Application Review**:
   - Member submits application (training program, experience, goals, etc.)
   - Frontdesk reviews application form
   - Frontdesk approves or rejects with reason
   - If approved: Payment workflow begins
   
2. **Cash Payment Receipt**:
   - Member pays cash
   - Frontdesk marks payment as "pending_frontdesk_payment" → "received_by_frontdesk"
   - Frontdesk remits to finance → payment marked "pending_finance_payment"
   - Finance approves → membership activated

**Database Tables**:
- `membership_applications` - Member applications
- `membership_payments` - Payment records
- `announcements` - System announcements

### 5. Training Sessions Module (Trainers/Managers)

**Location**: `/role-dashboard?tab=training-sessions` (or dedicated component)

**Capabilities**:
- Create training sessions (class name, level, time, price, capacity)
- Schedule sessions
- Check trainers in/out
- View member bookings for session
- Track session attendance
- Accept/reject trainer session requests from members
- View session financials

**Key Workflows**:
1. **Trainer Session Creation**:
   - Trainer creates session (e.g., "Boxing Level 1, Mon 6pm, $10/person")
   - Trainer specifies max capacity
   - System opens for member bookings
   
2. **Member Booking Flow**:
   - Member views available sessions
   - Member books session (system deducts from account or pays per session)
   - System reserves spot
   - Trainer conducts session
   - Trainer marks attendance
   - Session completed

3. **Trainer Session Request** (Member initiates):
   - Member requests one-on-one session
   - System shows available trainers
   - Trainer accepts or rejects request
   - If accepted: Session created and scheduled
   - Payment processed

**Database Tables**:
- `trainer_sessions` - Scheduled sessions
- `trainer_session_bookings` - Member bookings
- `trainer_session_attendance` - Attendance records
- `trainer_session_requests` - One-on-one requests

### 6. Member Management Module (Staff/Frontdesk)

**Capabilities**:
- View all registered members
- View member status (verified, approved, etc.)
- Track membership applications
- View member training center preferences
- View member training history

**Database Tables**:
- `users` (role='member') - Member accounts
- `member_documents` - ID uploads
- `membership_applications` - Application records

---

## Database Models & Relationships

### Entity Relationship Diagram (Text Format)

```
┌─────────────────┐
│     users       │ ◄──────────────────┐
├─────────────────┤                    │
│ id (PK)         │                    │
│ email           │         ┌──────────┼─────────────────┐
│ password        │         │          │                 │
│ role            │         │          │                 │
│ is_admin        │   [owner]          │          [staff member]
│ is_verified     │         │          │                 │
│ training_center_│────┐    │          │                 │
│   id (FK)       │    │    │          │                 │
│ created_by_user_│────┼────┼──────────┼──────────────┐  │
│   id (FK)       │    │    │          │              │  │
│ password_change_│    │    │          │              │  │
│   at            │    │    │          │              │  │
└─────────────────┘    │    │    ┌─────▼──────────┐  │  │
                       │    │    │ training_centers   │  │
                       │    └────┤ id (PK)        │  │  │
┌─────────────────┐    │         │ user_id (FK)   │  │  │
│ roles (Spatie)  │    │    ┌────┤ center_name    │  │  │
├─────────────────┤    │    │    │ status         │  │  │
│ id (PK)         │    │    │    │ rbac_mode      │  │  │
│ name            │    │    │    └────┬───────────┘  │  │
│ guard_name      │    │    │         │              │  │
└─────────────────┘    │    │    ┌────▼──────────────┬──┼─────────┐
         △             │    │    │ training_center_  │  │         │
         │ (M:N)       │    │    │   role_profiles   │  │         │
    ┌────┴────┐        │    │    │ id (PK)        │  │         │
    │ model_has│        │    │    │ tc_id (FK)     │  │         │
    │ _roles   │        │    │    │ role_name      │  │         │
    └─────────┘        │    │    │ role_key       │  │         │
                       │    │    │ spatie_role_   │  │         │
    ┌─────────────┐    │    │    │   name         │  │         │
    │ permissions │    │    │    │ permissions    │  │         │
    │ (Spatie)    │    │    │    └────────────────┘  │         │
    ├─────────────┤    │    │                        │         │
    │ id (PK)     │    │    └────────────────┬───────┘         │
    │ name        │    │                    │                  │
    │ guard_name  │    │            ┌───────▼──────────┐       │
    └─────────────┘    │            │ training_center_ │       │
             △         │            │   documents      │       │
             │ (M:N)   │            │ id (PK)        │       │
        ┌────┴────┐    │            │ tc_id (FK)     │       │
        │role_has │    │            │ document_type  │       │
        │_permis- │    │            │ file_path      │       │
        │ sions   │    │            │ status         │       │
        └─────────┘    │            └────────────────┘       │
                       │                                      │
                       │            ┌──────────────────┐     │
                       │            │ hr_employees     │     │
                       └────────────┤ id (PK)         │     │
                                    │ training_center_│────┐│
                                    │   id (FK)       │    ││
                                    │ name, email     │    ││
                                    │ position        │    ││
                                    │ hire_date       │    ││
                                    └──────────────────┘    ││
                                                           ││
        ┌──────────────────┐                               ││
        │ membership_       │                               ││
        │ applications     │                               ││
        ├──────────────────┤                               ││
        │ id (PK)          │                               ││
        │ user_id (FK)────────────────┐                    ││
        │ training_center_│────────────┼────────────────┐  ││
        │   id (FK)       │            │                │  ││
        │ membership_fee_ │────┐       │                │  ││
        │   id (FK)       │    │       │                │  ││
        │ status          │    │       │         ┌──────┼──┼──────┐
        │ approved_by     │    │       │         │      │  │      │
        │ approved_at     │    │       │         │      │  │      │
        └──────────────────┘    │       │         │      │  │      │
                               │       │    ┌────▼──────▼──┴──────┐
                    ┌──────────▼─┐   │    │ training_center_    │
                    │ membership_│   │    │ offers             │
                    │ fees       │   │    │ id (PK)            │
                    ├────────────┤   │    │ training_center_id │
                    │ id (PK)    │   │    │ title              │
                    │ tc_id (FK) │   │    │ price              │
                    │ price      │───┘    │ is_active          │
                    │ duration_  │        └────────────────────┘
                    │   months   │
                    └────────────┘

        ┌──────────────────┐
        │ membership_      │
        │ payments         │
        ├──────────────────┤
        │ id (PK)          │
        │ membership_      │
        │   application_id │───────────┐
        │ amount           │           │
        │ payment_method   │      (Foreign Key)
        │ payment_channel  │      (FK to membership_applications)
        │ status           │
        │ paymongo_        │
        │   checkout_id    │
        └──────────────────┘

        ┌──────────────────┐
        │ hr_attendance    │
        ├──────────────────┤
        │ id (PK)          │
        │ employee_id (FK) │───────────┐
        │ date             │           │
        │ check_in         │      (FK to hr_employees)
        │ check_out        │
        │ hours_worked     │
        └──────────────────┘

        ┌──────────────────┐
        │ hr_leave_        │
        │ requests         │
        ├──────────────────┤
        │ id (PK)          │
        │ employee_id (FK) │───────────┐
        │ leave_type       │           │
        │ start_date       │      (FK to hr_employees)
        │ end_date         │
        │ reason           │
        │ status           │
        │ approved_by      │
        │ approved_at      │
        └──────────────────┘

        ┌──────────────────┐
        │ trainer_         │
        │ sessions         │
        ├──────────────────┤
        │ id (PK)          │
        │ training_center_ │
        │   id (FK)        │
        │ trainer_id (FK)──────┐
        │ class_name       │   │
        │ start_at         │   │ (FK to users)
        │ end_at           │   │
        │ max_capacity     │   │
        │ session_fee      │   │
        └──────────────────┘   │
                              (references users.id)
```

### Key Model Relationships

#### Users Model
```php
// Owner relationships
hasOne(TrainingCenter)              // Training center they own
hasMany(User)                       // Staff they created (created_by_user_id)

// Staff relationships  
belongsTo(TrainingCenter)           // Training center they work for
belongsTo(User, 'created_by_user_id') // Who created them
hasMany(TrainerSession)             // Sessions they conduct (if trainer)
hasMany(HrAttendance)              // Attendance records (if employee)
hasMany(HrLeaveRequest)            // Leave requests (if employee)

// RBAC relationships (Spatie)
belongsToMany(Role)                // Assigned roles
belongsToMany(Permission)          // Direct permissions
hasMany(Notification)              // Notifications for user

// Member relationships
hasMany(MembershipApplication)     // Membership applications
hasMany(MemberDocument)            // Uploaded documents
hasOne(UserSettings)              // User preferences
```

#### TrainingCenter Model
```php
belongsTo(User)                    // Owner of center
hasMany(TrainingCenterDocument)   // Uploaded documents
hasMany(TrainingCenterOffer)      // Service offerings
hasMany(User)                      // All staff (via training_center_id)
hasMany(HrEmployee)               // Employees (redundant with above)
hasMany(TrainerSession)           // Training sessions
hasMany(MembershipApplication)    // Member applications
hasMany(TrainingCenterRoleProfile) // Custom RBAC roles
hasMany(Notification)             // Notifications for training center
```

#### MembershipApplication Model
```php
belongsTo(User, 'user_id')        // Member applying
belongsTo(TrainingCenter)         // Training center applying to
belongsTo(TrainingCenterOffer)    // Offer/package chosen
belongsTo(MembershipFee)          // Fee/pricing tier
hasOne(MembershipPayment)         // Payment record

// Lifecycle methods
membershipExpiresAt()             // Calculates expiry date
membershipDaysLeft()              // Days until expiry
membershipIsExpired()             // Boolean check
membershipIsActive()              // Approved AND not expired
```

#### HrLeaveRequest Model
```php
belongsTo(HrEmployee)             // Employee requesting
belongsTo(TrainingCenter)         // Training center
belongsTo(User, 'approved_by')   // Manager who approved
```

---

## Request/Response Flow

### Complete Membership Application & Payment Flow

```
┌─────────────────────────────────────────────────────────────────────┐
│                      MEMBER JOURNEY START                           │
│                  Member visits /member/dashboard                    │
└─────────────────────────────────────────────────────────────────────┘

Step 1: Browse Training Centers
  GET /api/member/training-centers
  ├─ Query: Only approved centers (status='approved')
  ├─ Filter: Centers with valid location, active services, pricing
  └─ Response: [{ id, name, city, offers, membership_fees, ... }]

Step 2: View Training Center Details
  GET /api/member/training-centers/{id}
  ├─ Returns: Full center details with offers and fees
  └─ Response: { id, name, address, offers[], membershipFees[] }

Step 3: Member Submits Membership Application
  POST /api/member/memberships
  ├─ Payload: {
  │   training_center_id,
  │   offer_id,              // Service chosen
  │   membership_fee_id,     // Fee/pricing chosen
  │   home_address,
  │   emergency_contact_name,
  │   emergency_contact_number,
  │   training_program,
  │   training_level,
  │   has_experience,
  │   years_experience,
  │   preferred_schedule,
  │   fitness_goals,
  │   medical_clearance_path,    // File upload
  │   questionnaire: {},         // Form answers
  │   waivers: {},              // Consent checkboxes
  │   signature_name,
  │   signed_at
  │ }
  │
  ├─ Backend Processing:
  │  ├─ Creates MembershipApplication (status='pending')
  │  ├─ Calculates risk_score based on questionnaire
  │  ├─ Stores all documents and metadata
  │  └─ Returns application with ID
  │
  └─ Response: { application_id, status: 'pending', ... }

        ↓ [FRONTDESK REVIEW]

Step 4: Frontdesk Reviews Application
  GET /api/memberships
  ├─ Query: All pending applications for training center
  └─ Response: [{ id, member_name, program, status, ... }]

  POST /api/frontdesk/memberships/{id}/approve
  ├─ Payload: {}
  ├─ Backend: Updates MembershipApplication (status='approved')
  └─ Response: { status: 'approved', ... }
  
  OR
  
  POST /api/frontdesk/memberships/{id}/reject
  ├─ Payload: { rejection_reason }
  └─ Response: { status: 'rejected', ... }

        ↓ [PAYMENT PROCESSING]

Step 5a: CASH PAYMENT PATH
  POST /api/member/memberships/{id}/submit-payment
  ├─ Payload: { payment_method: 'cash' }
  │
  ├─ Backend Processing:
  │  ├─ Creates MembershipPayment (status='pending_frontdesk_payment')
  │  ├─ Stores payment_channel='cash'
  │  └─ Stores payment_method='cash'
  │
  └─ Response: { payment_id, status: 'pending_frontdesk_payment' }

  [Member goes to training center, pays cash to frontdesk]

  POST /api/frontdesk/payments/{id}/receive
  ├─ Payload: {}
  ├─ Backend: Updates MembershipPayment (status='pending_finance_payment')
  └─ Response: { status: 'pending_finance_payment' }

  POST /api/frontdesk/payments/{id}/remit
  ├─ Payload: {}
  ├─ Backend: Updates MembershipPayment (status='pending_finance_payment')
  └─ Response: { status: 'pending_finance_payment' }

        ↓ [FINANCE APPROVAL]

  POST /api/finance/payments/{id}/receive or /approve
  ├─ Payload: {}
  ├─ Backend Processing:
  │  ├─ Updates MembershipPayment (status='paid')
  │  ├─ Updates MembershipApplication (status='approved', approved_at=now)
  │  ├─ Grants membership until expiry_date
  │  └─ Returns success
  │
  └─ Response: { status: 'paid', membership_expires_at: ... }

Step 5b: ONLINE PAYMENT PATH (PayMongo)
  POST /api/member/memberships/{id}/create-paymongo-checkout
  ├─ Payload: {
  │   success_url: 'http://localhost:3000/member/dashboard',
  │   cancel_url: 'http://localhost:3000/member/memberships'
  │ }
  │
  ├─ Backend Processing:
  │  ├─ Validates application status
  │  ├─ Creates PayMongo hosted checkout
  │  ├─ Stores paymongo_checkout_id in MembershipPayment
  │  ├─ Returns checkout URL
  │  └─ Updates payment status='awaiting_payment_gateway'
  │
  └─ Response: {
      checkout_id: 'checkout_xxx',
      checkout_url: 'https://checkout.paymongo.com/...'
    }

  [Member redirected to PayMongo checkout page]
  ├─ Selects payment method (GCash, PayMaya, Credit Card)
  ├─ Enters payment details
  └─ Completes payment

  [PayMongo sends webhook to backend]
  POST /api/webhooks/paymongo/checkout-completed
  ├─ Signature verified via PAYMONGO_WEBHOOK_SECRET
  ├─ Event type: 'checkout_session.payment.paid'
  │
  ├─ Backend Processing:
  │  ├─ Finds MembershipPayment by checkout_id
  │  ├─ Updates status='awaiting_frontdesk_payment'
  │  ├─ Stores paymongo_payment_reference
  │  └─ Logs transaction
  │
  └─ Returns HTTP 200 OK

  [Frontend polls for payment status]
  GET /api/member/memberships/{id}
  ├─ Frontend checks every 1.5 seconds
  ├─ Max 8 attempts (total 12 seconds)
  └─ Stops when status='paid' or user navigates away

        ↓ [MEMBERSHIP ACTIVATED]

Step 6: Membership Activated
  ├─ Member can now:
  │  ├─ View available training sessions
  │  ├─ Book sessions
  │  ├─ Attend training
  │  └─ View membership expiry date
  │
  └─ Membership valid for: membership_fee.duration_months

Step 7: Trainer Session Booking (While Member)
  GET /api/member/trainer-sessions
  ├─ Query: Available sessions at member's preferred training center
  └─ Response: [{ id, class_name, trainer, start_at, price, ... }]

  POST /api/member/trainer-sessions/{id}/book
  ├─ Payload: {}
  ├─ Backend Processing:
  │  ├─ Validates membership is active
  │  ├─ Creates TrainerSessionBooking
  │  ├─ Deducts payment or records pending payment
  │  └─ Updates available spots
  │
  └─ Response: { booking_id, status: 'booked', ... }

Step 8: Session Attendance
  [Trainer checks member in at session]
  POST /api/trainer-sessions/{id}/check-in
  ├─ Payload: { trainer_id }
  └─ Response: { status: 'checked_in', ... }

  [Session completes]
  POST /api/trainer-sessions/{id}/check-out
  ├─ Payload: { trainer_id }
  └─ Response: { status: 'completed', attendance_record }

Step 9: Membership Renewal (When Expiring)
  ├─ System can:
  │  ├─ Send renewal reminder (if membership_expiry_reminders enabled)
  │  └─ Suggest renewing membership
  │
  └─ Member can repeat Step 3-6 for renewal
```

### API Request Structure

All API requests follow this pattern:

```
REQUEST:
  Method: GET|POST|PUT|DELETE|PATCH
  URL: /api/{endpoint}
  Headers: {
    'Authorization': 'Bearer {token}',
    'Accept': 'application/json',
    'Content-Type': 'application/json'
  }
  Body: { payload data } (for POST/PUT/PATCH)

RESPONSE (Success - 200/201):
  {
    'data': { ... },        // Main response data
    'message': 'Success',   // Optional message
    'status': 'success'     // Optional status
  }

RESPONSE (Validation Error - 422):
  {
    'errors': {
      'field_name': ['Error message 1', 'Error message 2'],
      'another_field': ['Error message']
    }
  }

RESPONSE (Unauthorized - 401):
  {
    'message': 'Unauthorized. Please log in.'
  }

RESPONSE (Forbidden - 403):
  {
    'message': 'Access denied. Insufficient permissions.',
    'required_permissions': ['finance_manage'],
    'your_permissions': ['finance_view', 'frontdesk_view']
  }
```

---

## Key Business Workflows

### Workflow 1: Training Center Registration → Approval

```
OWNER REGISTRATION:
  1. User enters: Name, Email, Password, Training Center Name, Address
  2. OTP sent to email
  3. Email verified
  4. Created as 'owner' with is_verified=true
  5. Training center created with status='pending'
  6. Owner redirected to /dashboard/requirements

DOCUMENT UPLOAD (Owner):
  1. Owner uploads required documents (permit, insurance, credentials, etc.)
  2. Frontend: POST /api/documents/upload (file multipart)
  3. Backend stores in storage/documents/{tc_id}/
  4. System tracks document_type and file_path
  5. Owner can view and manage documents

ADMIN REVIEW:
  1. Admin views /admin/dashboard
  2. Fetches: GET /api/admin/pending-training-centers
  3. Views each pending application with documents
  4. Admin can:
     - POST /api/admin/approve/{id} → status='approved'
     - POST /api/admin/reject/{id} + reason → status='rejected'

OWNER NOTIFIED:
  1. On approval: Owner redirected to /dashboard/app
  2. On rejection: Owner stays at /dashboard/requirements (can reupload)

OWNER BEGINS OPERATIONS:
  1. Creates staff accounts
  2. Uploads services (offers)
  3. Sets pricing (membership fees)
  4. Schedules trainers (trainer sessions)
  5. Now visible to members
```

### Workflow 2: Employee Leave Request → Approval → Payroll

```
EMPLOYEE SUBMITS LEAVE REQUEST:
  1. Employee clicks "Request Leave"
  2. Fills: start_date, end_date, leave_type, reason, attachment (optional)
  3. POST /api/hr/leave-requests
  4. Backend checks:
     - Leave balance for leave_type is sufficient
     - Date range doesn't overlap existing leave
  5. Creates HrLeaveRequest (status='pending')
  6. Deducts from HrLeaveBalance (used_days +)
  7. Notifies HR Manager

HR MANAGER REVIEWS:
  1. HR Manager views pending leave requests
  2. GET /api/hr/leave-requests (filtered by status='pending')
  3. Reviews reason, attachment, leave balance
  4. Approves or rejects:
     - PUT /api/hr/leave-requests/{id} (status='approved')
     - PUT /api/hr/leave-requests/{id} (status='rejected')
  5. Leave status updated

DURING LEAVE PERIOD:
  1. If employee marked present on leave day → Absence generated
  2. Employee can explain absence
  3. HR can review and mark as valid

PAYROLL CALCULATION (Next payroll cycle):
  1. HR Manager creates payroll
  2. POST /api/hr/payroll (start_date, end_date)
  3. Backend calculates:
     - Base salary
     - Deduct: Leave days * (salary / working_days)
     - Add: Overtime hours (if any)
     - Add: Leave conversions (if any) - monetized unused leave
  4. Generates HrPayroll record (status='pending')
  5. Shows breakdown for review

MANAGER/FINANCE APPROVAL CHAIN:
  1. HR Manager reviews computed payroll
  2. HR Manager marks ready: status='pending_approval'
  3. Finance reviews: POST /api/hr/payroll/finance-review
  4. Finance approves: status='pending_release'
  5. Owner final review (optional): POST /api/hr/payroll/owner-review
  6. Finance releases: POST /api/hr/payroll/release
  7. Payment sent (external system)
  8. status='released'

NEXT CYCLE - LEAVE BALANCE RESET:
  1. Each year on anniversary or specific date
  2. System resets leave balance for new year
  3. HrLeaveBalance created with entitled_days=15 (or configured amount)
  4. used_days reset to 0
```

### Workflow 3: Payroll Leave Conversion (Monetizing Unused Leave)

```
EMPLOYEE REQUEST CONVERSION:
  1. Employee has 10 unused vacation days
  2. Employee requests to convert to cash
  3. POST /api/hr/leave-conversions
  4. Payload: {
       leave_type: 'vacation_leave',
       days_requested: 10,
       reason: 'Need cash for emergency'
     }
  5. Backend checks:
     - Only CONVERTIBLE_TYPES allowed: vacation_leave, sick_leave, SIL
     - User has enough balance
  6. Creates HrLeaveConversion (status='pending')
  7. Calculates total_amount = days_requested * daily_rate
  8. Notifies HR/Manager

HR MANAGER REVIEWS:
  1. GET /api/hr/leave-conversions (status='pending')
  2. Reviews reason and amount
  3. Approves or rejects:
     - POST /api/hr/leave-conversions/{id}/approve
     - POST /api/hr/leave-conversions/{id}/reject
  4. If approved:
     - status='approved'
     - approved_by, approved_at recorded
     - Marks leave balance as "converted"

PAYROLL INCORPORATION:
  1. When creating next payroll:
     - System queries approved conversions for period
     - Adds total_amount to employee's payroll
     - Creates line item: "Leave Conversion - $X"
     - References paid_in_payroll_id
  2. Payroll approved and released (as above)
  3. Employee receives cash payment for converted leave

LEAVE BALANCE IMPACT:
  1. After payroll release:
     - Converted days are "spent" (removed from balance)
     - Only non-converted days remain for next period
  2. Example:
     - Started with: 15 vacation days
     - Converted: 10 days → cash
     - Remaining: 5 days
     - Next period: Gets 15 new + 5 remaining = 20 available
```

### Workflow 4: Member Application Rejection & Correction

```
MEMBER SUBMITS APPLICATION:
  1. POST /api/member/memberships { ... }
  2. Application created (status='pending')
  3. Application sent to Frontdesk for review

FRONTDESK REVIEWS & REJECTS:
  1. POST /api/frontdesk/memberships/{id}/reject
  2. Payload: { rejection_reason: "Please provide medical clearance" }
  3. Backend:
     - Sets status='rejected'
     - Stores rejection_reason
     - Notifies member

MEMBER UPDATES APPLICATION:
  1. GET /api/member/memberships (shows rejected applications)
  2. Member updates the application (new file, new information)
  3. POST /api/member/memberships/{id}/resubmit (or creates new application)
  4. status changed back to 'pending'
  5. Sent to Frontdesk again

FRONTDESK APPROVES:
  1. POST /api/frontdesk/memberships/{id}/approve
  2. status='approved'
  3. Application ready for payment

[Continue with payment flow from earlier]
```

### Workflow 5: Staff Account Creation & First Login

```
OWNER/HR CREATES STAFF ACCOUNT:
  1. Owner clicks "Add Staff"
  2. Fills form: email, first_name, last_name, role, position, salary, etc.
  3. POST /api/staff/create-with-roles
  4. Payload: {
       email,
       first_name,
       last_name,
       role: 'trainer',  // or 'frontdesk', 'finance', etc.
       position: 'Head Trainer',
       salary: 30000,
       assigned_roles: ['trainer', 'manager']  // RBAC roles
     }
  5. Backend creates User:
     - role='trainer'
     - training_center_id = owner's TC
     - created_by_user_id = owner's ID
     - Generates temporary password
     - Stores it hashed (password_changed_at = null)
     - Assigns roles via Spatie
  6. Returns email + temporary password
  7. Owner communicates password to staff via secure channel

STAFF RECEIVES CREDENTIALS:
  1. Staff receives email/message with:
     - Email address
     - Temporary password
     - Login URL
  2. Staff logs in to /login with email + temp password
  3. POST /api/login → Authentication successful
  4. Token created and returned

FIRST LOGIN - PASSWORD CHANGE MODAL:
  1. App.vue component runs checkPasswordChangeRequirement()
  2. Calls GET /api/user
  3. Checks password_changed_at field (is null)
  4. Shows FirstLoginPasswordChange modal
  5. Staff MUST change password before proceeding
  6. POST /api/change-password-first-login
  7. Backend:
     - Validates new password (min 8, uppercase, confirmed)
     - Updates password hash
     - Sets password_changed_at = now
  8. Modal closes
  9. User redirected to /role-dashboard

DASHBOARD BASED ON ROLE/PERMISSIONS:
  1. Calls GET /api/user (again to refresh)
  2. Response includes:
     - role: 'trainer'
     - assigned_roles: ['trainer', 'manager']
     - permission_names: ['training_sessions_view', 'training_sessions_manage', ...]
  3. Frontend renders DynamicRoleDashboard
  4. Tabs visible based on permissions:
     - If has training_sessions_* → Show Training tab
     - If has payroll_* → Show Payroll tab
     - etc.
  5. Staff can now access allowed modules
```

---

## Permission/RBAC System

### Permission Architecture

The system uses **Spatie Permission** package with a two-tier system:

#### Tier 1: Primary Role (User Column)
```
user.role = 'trainer' | 'frontdesk' | 'finance' | 'hr' | 'manager' | 'owner' | 'admin' | 'member' | 'employee'

Purpose: Quick determination of primary role
Used by: CheckRole middleware, legacy role-based access
Example: Route::middleware('role:owner,manager')
```

#### Tier 2: Assigned Roles + Permissions (Spatie RBAC)
```
User --belongsToMany--> Role --belongsToMany--> Permission
       (via model_has_roles)     (via role_has_permissions)

User can also have direct permissions:
User --belongsToMany--> Permission
       (via model_has_permissions)

Purpose: Fine-grained feature access control
Used by: CheckPermission middleware, frontend permission checks
```

### Permission Naming Convention

All permissions follow pattern: `{module}_{action}` or `{module}_{submodule}_{action}`

**Modules and Permissions**:

| Module | Submodule | Actions | Full Permission Names |
|--------|-----------|---------|----------------------|
| **Payroll** | - | view, manage, full_access, approve_reject | `payroll_view`, `payroll_manage`, `payroll_full_access`, `payroll_approve_reject` |
| **Finance** | - | view, manage, full_access, approve_reject | `finance_view`, `finance_manage`, `finance_full_access`, `finance_approve_reject` |
| **Finance** | Accounting | view, manage, full_access, approve_reject | `finance_accounting_view`, `finance_accounting_manage`, etc. |
| **Finance** | Receivables | view, manage, full_access, approve_reject | `finance_receivables_view`, `finance_receivables_manage`, etc. |
| **Finance** | Payables | view, manage, full_access, approve_reject | `finance_payables_view`, `finance_payables_manage`, etc. |
| **Finance** | Payroll | view, manage, full_access, approve_reject | `finance_payroll_view`, `finance_payroll_manage`, etc. |
| **Attendance** | - | view, manage, full_access, approve_reject | `attendance_view`, `attendance_manage`, `attendance_full_access`, `attendance_approve_reject` |
| **Leave Management** | - | view, manage, full_access, approve_reject | `leave_management_view`, `leave_management_manage`, `leave_management_full_access`, `leave_management_approve_reject` |
| **Employees** | - | view, manage, full_access, approve_reject | `employees_view`, `employees_manage`, `employees_full_access`, `employees_approve_reject` |
| **Staff Accounts** | - | view, manage, full_access, approve_reject | `staff_accounts_view`, `staff_accounts_manage`, `staff_accounts_full_access`, `staff_accounts_approve_reject` |
| **Training Sessions** | - | view, manage, full_access, approve_reject | `training_sessions_view`, `training_sessions_manage`, `training_sessions_full_access`, `training_sessions_approve_reject` |
| **Dashboard Reports** | - | view, manage, full_access, approve_reject | `dashboard_reports_view`, `dashboard_reports_manage`, `dashboard_reports_full_access`, `dashboard_reports_approve_reject` |
| **Calendar/Holidays** | - | view, manage, full_access, approve_reject | `calendar_holidays_view`, `calendar_holidays_manage`, `calendar_holidays_full_access`, `calendar_holidays_approve_reject` |
| **Location Management** | - | view, manage, full_access, approve_reject | `location_management_view`, `location_management_manage`, `location_management_full_access`, `location_management_approve_reject` |
| **Frontdesk** | - | view, manage, full_access, approve_reject | `frontdesk_view`, `frontdesk_manage`, `frontdesk_full_access`, `frontdesk_approve_reject` |
| **Frontdesk** | Memberships | view, manage, full_access, approve_reject | `frontdesk_memberships_view`, `frontdesk_memberships_manage`, etc. |
| **Frontdesk** | Announcements | view, manage, full_access, approve_reject | `frontdesk_announcements_view`, `frontdesk_announcements_manage`, etc. |

### Permission Levels (Action Tiers)

For each module, permissions follow this hierarchy:

```
{module}_view                 - Read-only access (view data)
{module}_manage              - Create/Edit/Delete (modify data)
{module}_approve_reject      - Approval/rejection actions (business decisions)
{module}_full_access         - All permissions combined (superuser level)
```

### Permission Assignment Flow

```
OWNER CREATES STAFF WITH PERMISSIONS:

Step 1: Owner views staff management
  GET /api/users/list-with-permissions
  ├─ Returns list of all staff with their current permissions
  └─ Shows available permission options for each role

Step 2: Owner creates new staff
  POST /api/staff/create-with-roles
  Payload: {
    email,
    first_name,
    role: 'trainer',
    assigned_roles: ['trainer'],                    // Spatie roles
    permissions: [                                  // Direct permissions
      'training_sessions_view',
      'training_sessions_manage',
      'staff_accounts_view'
    ]
  }

Step 3: Backend processing
  ├─ Creates User with role='trainer'
  ├─ Assigns Spatie roles via assignRole('trainer')
  ├─ Grants direct permissions via grantPermission()
  ├─ User now has permissions from both roles + direct
  └─ Returns user with permission_names array

Step 4: User logs in
  POST /api/login
  └─ Returns user with permission_names populated

Step 5: Frontend uses permissions
  ├─ Stores permission_names in vuex/state
  ├─ Uses for conditional rendering:
  │   v-if="hasPermission('finance_manage')"
  ├─ API calls also check permissions server-side
  └─ Middleware ensures user has required permission

Step 6: Owner updates permissions
  PATCH /api/users/{id}/update-permissions
  Payload: {
    permissions: [
      'training_sessions_view',
      'payroll_view',
      'finance_manage'
    ]
  }
  ├─ Backend syncs permissions (removes old, adds new)
  ├─ Updates permission cache
  └─ User immediately has new permissions on next request
```

### Permission Checking (Server-Side)

```php
// Middleware check (in routes)
Route::middleware('permission:finance_manage,finance_full_access')->group(function () {
    Route::post('/payments/{id}/approve', ...);
});

// In Controller
if ($user->hasPermission('finance_manage')) {
    // Allow action
}

// Check any of multiple permissions
if ($user->hasAnyPermission(['finance_manage', 'finance_full_access'])) {
    // Allow action
}

// Check all permissions
if ($user->hasAllPermissions(['finance_manage', 'finance_view'])) {
    // Allow action
}
```

### Permission Checking (Client-Side)

```vue
<!-- Frontend: Check permission before showing UI -->
<template>
  <div v-if="hasPermission('finance_manage')">
    <button @click="approvePayment">Approve Payment</button>
  </div>
</template>

<script>
export default {
  methods: {
    hasPermission(permissionName) {
      const permissions = this.$store.state.user.permission_names || [];
      return permissions.includes(permissionName.toLowerCase());
    }
  }
}
</script>
```

### Permission-Based Access Examples

#### Example 1: Finance Manager
```
User: John (Finance Manager at Training Center ABC)
role = 'finance'
assigned_roles = ['finance', 'employee']
permissions = [
  'finance_view',
  'finance_manage',
  'finance_accounting_manage',
  'finance_receivables_manage',
  'payroll_view',
  'dashboard_reports_view'
]

Capabilities:
  ✓ View all financial records
  ✓ Manage payments, invoices
  ✓ Approve payment receipts
  ✓ Cannot approve payroll (no payroll_manage)
  ✓ Can view payroll (payroll_view)
```

#### Example 2: HR Manager
```
User: Sarah (HR Manager at Training Center ABC)
role = 'hr_manager'
assigned_roles = ['hr_manager', 'employee']
permissions = [
  'employees_manage',
  'employees_full_access',
  'attendance_manage',
  'leave_management_manage',
  'payroll_view',
  'calendar_holidays_manage',
  'staff_accounts_view'
]

Capabilities:
  ✓ Manage all employees
  ✓ Manage attendance
  ✓ Approve/reject leave requests
  ✓ Create payroll
  ✓ View staff accounts
  ✓ Cannot approve payments (no finance permissions)
```

#### Example 3: Frontdesk Staff
```
User: Maria (Frontdesk at Training Center ABC)
role = 'frontdesk'
assigned_roles = ['frontdesk', 'employee']
permissions = [
  'frontdesk_memberships_manage',
  'frontdesk_memberships_approve_reject',
  'frontdesk_announcements_view',
  'staff_accounts_view',
  'dashboard_reports_view'
]

Capabilities:
  ✓ Approve/reject member applications
  ✓ Receive member payments
  ✓ View announcements
  ✓ View staff directory
  ✓ Cannot manage finance
  ✓ Cannot manage HR
```

---

## System Architecture Diagram

### High-Level System Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                        INTERNET / USERS                         │
└────┬────────────────────────────────────────────────────────────┘
     │
     ├─────────────────────┬──────────────────────┬──────────────────┐
     │                     │                      │                  │
┌────▼──────┐         ┌────▼────┐          ┌────▼─────┐     ┌────▼──────┐
│  Admin    │         │  Owner   │          │  Member  │     │ Staff    │
│  Portal   │         │Dashboard │          │Dashboard │     │Dashboard │
│(Vue 3)    │         │(Vue 3)   │          │(Vue 3)   │     │(Vue 3)   │
└────┬──────┘         └────┬────┘          └────┬─────┘     └────┬──────┘
     │                     │                      │                  │
     └─────────────────────┴──────────────────────┴──────────────────┘
                              │
                    ┌─────────▼──────────┐
                    │  Axios API Client  │
                    │  (Frontend)        │
                    │                    │
                    │  - Add Auth Header │
                    │  - Error Handling  │
                    │  - Base URL: /api  │
                    └─────────┬──────────┘
                              │
                 ┌────────────▼────────────┐
                 │  HTTP Requests/JSON     │
                 │  CORS enabled           │
                 └────────────┬────────────┘
                              │
┌─────────────────────────────▼─────────────────────────────────────┐
│                      BACKEND LARAVEL API                          │
│                                                                   │
│  ┌──────────────────────────────────────────────────────────┐    │
│  │ Routes (api.php)                                         │    │
│  │ ├─ /api/register, /login, /member/register, etc.        │    │
│  │ └─ /api/user, /api/logout, /api/dashboard/*, etc.       │    │
│  └──────────────────────┬───────────────────────────────────┘    │
│                         │                                        │
│  ┌──────────────────────▼───────────────────────────────────┐    │
│  │ Middleware Stack                                         │    │
│  │ ├─ CORS Middleware                                       │    │
│  │ ├─ Authentication (auth:sanctum)                         │    │
│  │ ├─ CheckRole (role:owner,admin,...)                      │    │
│  │ └─ CheckPermission (permission:finance_manage,...)       │    │
│  └──────────────────────┬───────────────────────────────────┘    │
│                         │                                        │
│  ┌──────────────────────▼───────────────────────────────────┐    │
│  │ API Controllers                                          │    │
│  │ ├─ AuthController (login, register, logout)             │    │
│  │ ├─ AdminController (approve centers, manage platform)   │    │
│  │ ├─ MembershipApplicationController (memberships)        │    │
│  │ ├─ MembershipPaymentController (payments)               │    │
│  │ ├─ EmployeeController (staff management)                │    │
│  │ ├─ AttendanceController (attendance tracking)           │    │
│  │ ├─ LeaveRequestController (leave management)            │    │
│  │ ├─ PayrollController (payroll processing)               │    │
│  │ ├─ TrainerSessionController (training sessions)         │    │
│  │ ├─ UserManagementController (RBAC, permissions)         │    │
│  │ └─ PayMongoWebhookController (payment webhooks)         │    │
│  └──────────────────────┬───────────────────────────────────┘    │
│                         │                                        │
│  ┌──────────────────────▼───────────────────────────────────┐    │
│  │ Business Logic Layer                                     │    │
│  │ ├─ Services (PayMongoService, etc.)                      │    │
│  │ ├─ Repositories                                          │    │
│  │ └─ Helpers                                               │    │
│  └──────────────────────┬───────────────────────────────────┘    │
│                         │                                        │
│  ┌──────────────────────▼───────────────────────────────────┐    │
│  │ Models (Eloquent ORM)                                    │    │
│  │ ├─ User (Admin, Owner, Member, Staff)                   │    │
│  │ ├─ TrainingCenter                                       │    │
│  │ ├─ MembershipApplication, MembershipPayment            │    │
│  │ ├─ HrEmployee, HrAttendance, HrLeaveRequest            │    │
│  │ ├─ HrPayroll, HrLeaveBalance, HrLeaveConversion        │    │
│  │ ├─ TrainerSession, TrainerSessionBooking               │    │
│  │ ├─ Role, Permission (Spatie RBAC)                       │    │
│  │ └─ [... many more models ...]                           │    │
│  └──────────────────────┬───────────────────────────────────┘    │
│                         │                                        │
└─────────────────────────▼────────────────────────────────────────┘
                          │
          ┌───────────────┴────────────────┐
          │                                │
     ┌────▼──────────┐           ┌────────▼────────┐
     │   MySQL DB    │           │ PayMongo API    │
     │               │           │ (Payment        │
     │ - users       │           │  Processing)    │
     │ - training_   │           │                 │
     │   centers     │           │ ┌─────────────┐ │
     │ - memberships │           │ │ Checkout    │ │
     │ - employees   │           │ │ Sessions    │ │
     │ - payroll     │           │ │ Payment     │ │
     │ - roles,      │           │ │ Intents     │ │
     │   permissions │           │ │ Webhooks    │ │
     │ - etc.        │           │ └─────────────┘ │
     └───────────────┘           └─────────────────┘
                                       ▲
                                       │
                         [Webhook: checkout.payment.paid]
```

### Request/Response Lifecycle

```
1. USER ACTION (Frontend)
   └─ User clicks button / submits form
      
2. FRONTEND PREPARATION
   ├─ Validate form input (client-side)
   ├─ Prepare API request payload
   ├─ Get token from localStorage
   └─ Call api.post() or api.get()

3. API INTERCEPTOR
   ├─ Add Authorization header with token
   ├─ Add JSON Content-Type header
   ├─ Add CORS headers
   └─ Send HTTP request to backend

4. BACKEND RECEIVES REQUEST
   ├─ Routing: Route matches request URL
   ├─ Middleware pipes:
   │  ├─ CORS middleware processes
   │  ├─ Auth middleware verifies token
   │  ├─ CheckRole/CheckPermission validates access
   │  └─ Other middleware (validate CSRF, etc.)
   └─ Passes to Controller

5. CONTROLLER PROCESSING
   ├─ Controller method receives request
   ├─ Validates input (Request rules)
   ├─ Calls business logic / service layer
   ├─ Retrieves/modifies data via Models
   ├─ Formats response
   └─ Returns JSON response

6. DATABASE OPERATIONS
   ├─ Model queries/updates database
   ├─ Returns results to controller
   └─ Controller formats as response

7. BACKEND SENDS RESPONSE
   ├─ HTTP Status Code (200, 201, 400, 403, 422, 500, etc.)
   ├─ JSON body with data/errors/message
   └─ Returns to frontend

8. FRONTEND RECEIVES RESPONSE
   ├─ API interceptor processes response
   ├─ Checks status code:
   │  ├─ 2xx: Success → Use data
   │  ├─ 401: Unauthorized → Clear token, redirect to /login
   │  ├─ 403: Forbidden → Show error message
   │  └─ 4xx/5xx: Error → Show error message
   └─ Passes to calling component

9. COMPONENT HANDLES RESPONSE
   ├─ Update component state/data
   ├─ Show success/error message
   ├─ Redirect to new page (if needed)
   └─ Update UI to reflect changes

10. USER SEES RESULT
    └─ Dashboard updated, form cleared, message shown, etc.
```

---

## Summary Table: User Types and Their Dashboards

| User Type | Primary Role | Dashboard | Can Access | Main Actions |
|-----------|--------------|-----------|------------|--------------|
| **Admin** | admin | /admin/dashboard | Training center approvals, member management | Approve/reject TC, view stats |
| **Owner** | owner | /dashboard/requirements → /dashboard/app | Staff mgmt, training setup, finances | Create staff, set offers, configure TC |
| **Member** | member | /member/verification → /member/dashboard | Memberships, trainer sessions | Apply for membership, book training |
| **Trainer** | trainer | /role-dashboard?tab=training-sessions | Training sessions, attendance | Create sessions, track attendance |
| **Frontdesk** | frontdesk | /role-dashboard?tab=frontdesk | Memberships, payments, announcements | Approve applications, receive payments |
| **Finance** | finance | /role-dashboard?tab=finance | Payments, payroll, accounting | Approve payments, release payroll |
| **HR Manager** | hr_manager | /role-dashboard?tab=employee-management | Employees, attendance, leave, payroll | Manage staff, approve leave |
| **Manager** | manager | /role-dashboard | All modules (configurable) | General operations oversight |
| **Employee** | employee | /role-dashboard | Based on assigned permissions | View schedules, submit leave |

---

## Configuration & Environment

### Frontend Configuration
```
File: frontend/.env.local (for development)
VITE_API_URL=http://localhost:8000/api
VITE_APP_URL=http://localhost:3000
```

### Backend Configuration
```
File: backend/.env
APP_URL=http://localhost:8000
FRONTEND_URL=http://localhost:3000
SANCTUM_STATEFUL_DOMAINS=localhost:3000,127.0.0.1:3000

DATABASE_URL=mysql://root:password@127.0.0.1:3306/combat_sports_db

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password

PAYMONGO_SECRET_KEY=sk_test_...
PAYMONGO_PUBLIC_KEY=pk_test_...
PAYMONGO_WEBHOOK_SECRET=whsec_test_...
```

---

## Deployment & Scalability Considerations

### Current Architecture
- Single backend server (Laravel)
- Single frontend (Vue SPA)
- MySQL database
- File storage (local)

### Future Scalability
- Cache layer (Redis) for permissions
- Queue system (Beanstalkd/Redis) for background jobs
- CDN for static assets
- Database replication
- Microservices separation (payments, notifications, etc.)

---

**End of System Architecture Documentation**

This comprehensive document covers the entire system from entry points through database architecture to complete business workflows. It serves as a reference for developers working on the combat-sports-platform system.
