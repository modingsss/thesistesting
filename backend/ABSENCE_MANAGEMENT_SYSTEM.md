# Absence Management System - Complete Guide

## Overview
The system automatically marks employees as absent when they don't check in, and requires them to submit explanations that can be reviewed by owners/managers.

---

## How It Works

### 1. Automatic Absence Marking
**When**: Every day at 11:59 PM (23:59)
**Who**: All active employee accounts (HR, Manager, Finance, Frontdesk, Regular employees)
**Command**: `php artisan attendance:mark-absences`

#### Employees Will Be Marked Absent If:
- ✅ They are active (status = 'active')
- ❌ They did NOT check in for that day (no check-in time recorded)
- ❌ It's NOT a weekend (Saturday/Sunday)
- ❌ It's NOT a holiday
- ❌ They're NOT on approved leave
- ❌ The date is NOT before their hire date

**Note**: If an employee checked in (even without checking out), they will NOT be marked absent. The system only considers employees who completely missed checking in as absent.

### 2. Notification to Employee
When marked absent, the employee immediately receives a notification that:
- Informs them they were marked absent
- Asks them to provide an explanation
- Allows them to attach supporting documents (medical certificates, etc.)

### 3. Explanation Submission
Employee can submit:
- **Reason**: Text explanation (required, max 1000 characters)
- **Attachment**: Optional file (jpg, jpeg, png, pdf, doc, docx, max 5MB)

### 4. Management Review
Owners and managers can:
- View all pending absence explanations
- Approve or reject explanations
- Add review notes
- See the employee's reason and attachments

### 5. Review Notification
After review, the employee receives a notification about the decision (approved/rejected).

---

## API Endpoints

### For Employees

#### Get Pending Absences (without explanations)
```http
GET /api/absence-explanations/pending
Authorization: Bearer {token}
```

Response:
```json
[
  {
    "id": 1,
    "employee_id": 5,
    "date": "2026-02-17",
    "check_in": null,
    "check_out": null,
    "status": "absent"
  }
]
```

#### Submit Absence Explanation
```http
POST /api/absence-explanations
Authorization: Bearer {token}
Content-Type: multipart/form-data

{
  "attendance_id": 123,
  "reason": "I had a medical emergency and had to rush to the hospital",
  "attachment": <file> // optional
}
```

Response:
```json
{
  "message": "Absence explanation submitted successfully",
  "data": {
    "id": 1,
    "attendance_id": 123,
    "employee_id": 5,
    "absence_date": "2026-02-17",
    "reason": "I had a medical emergency...",
    "attachment_path": "absence_attachments/1708272000_5_medical.pdf",
    "status": "pending",
    "created_at": "2026-02-18T10:30:00.000000Z"
  }
}
```

#### Get My Explanations
```http
GET /api/absence-explanations/my
Authorization: Bearer {token}
```

Response:
```json
[
  {
    "id": 1,
    "absence_date": "2026-02-17",
    "reason": "Medical emergency",
    "status": "pending",
    "attachment_path": "absence_attachments/...",
    "reviewed_by": null,
    "reviewed_at": null,
    "review_notes": null
  }
]
```

### For Owners/Managers

#### Get All Absence Explanations
```http
GET /api/absence-explanations
GET /api/absence-explanations?status=pending
Authorization: Bearer {token}
```

Response:
```json
[
  {
    "id": 1,
    "employee": {
      "id": 5,
      "name": "John Doe",
      "email": "john@example.com",
      "position": "HR Staff"
    },
    "absence_date": "2026-02-17",
    "reason": "Medical emergency",
    "attachment_path": "absence_attachments/...",
    "status": "pending",
    "created_at": "2026-02-18T10:30:00.000000Z"
  }
]
```

#### Review Absence Explanation
```http
POST /api/absence-explanations/{id}/review
Authorization: Bearer {token}
Content-Type: application/json

{
  "status": "approved",  // or "rejected"
  "review_notes": "Medical certificate verified" // optional
}
```

Response:
```json
{
  "message": "Explanation reviewed successfully",
  "data": {
    "id": 1,
    "status": "approved",
    "reviewed_by": 2,
    "reviewed_at": "2026-02-18T14:00:00.000000Z",
    "review_notes": "Medical certificate verified"
  }
}
```

---

## Notifications

### For Employees

#### Absence Notification
**Type**: `absence_marked`
**Trigger**: When marked absent by the system
**Message**: "You were marked absent on {date}. Please provide an explanation."

Data includes:
- `attendance_id` - ID to use when submitting explanation
- `absence_date` - The date of absence
- `requires_explanation` - true

#### Review Result Notification
**Type**: `absence_review`
**Trigger**: When owner/manager reviews the explanation
**Message**: "Your absence explanation for {date} has been {approved/declined}."

### For Owners/Managers

#### New Explanation Notification
**Type**: `absence_explanation`
**Trigger**: When employee submits an explanation
**Message**: "{Employee Name} submitted an explanation for their absence on {date}"

Data includes:
- `employee_id`
- `employee_name`
- `absence_date`

---

## Database Schema

### Table: `absence_explanations`
```sql
- id (primary key)
- attendance_id (foreign key to hr_attendance)
- employee_id (foreign key to hr_employees)
- training_center_id (foreign key to training_centers)
- absence_date (date)
- reason (text)
- attachment_path (nullable string)
- status (enum: pending, approved, rejected)
- reviewed_by (nullable foreign key to users)
- reviewed_at (nullable timestamp)
- review_notes (nullable text)
- created_at (timestamp)
- updated_at (timestamp)
```

---

## Frontend Implementation Guide

### For Employee Dashboards

#### 1. Check for Absence Notifications
```javascript
// Listen for absence_marked notifications
const absenceNotifications = notifications.filter(n => 
  n.type === 'absence_marked' && !n.is_read
);
```

#### 2. Load Pending Absences
```javascript
async function loadPendingAbsences() {
  const response = await api.get('/absence-explanations/pending');
  return response.data;
}
```

#### 3. Submit Explanation
```javascript
async function submitExplanation(attendanceId, reason, file) {
  const formData = new FormData();
  formData.append('attendance_id', attendanceId);
  formData.append('reason', reason);
  if (file) {
    formData.append('attachment', file);
  }
  
  const response = await api.post('/absence-explanations', formData, {
    headers: { 'Content-Type': 'multipart/form-data' }
  });
  
  return response.data;
}
```

### For Owner/Manager Dashboards

#### 1. Load Absence Explanations
```javascript
async function loadAbsenceExplanations(status = null) {
  const url = status 
    ? `/absence-explanations?status=${status}`
    : '/absence-explanations';
  const response = await api.get(url);
  return response.data;
}
```

#### 2. Review Explanation
```javascript
async function reviewExplanation(id, status, notes = null) {
  const response = await api.post(`/absence-explanations/${id}/review`, {
    status,  // 'approved' or 'rejected'
    review_notes: notes
  });
  
  return response.data;
}
```

#### 3. Display in Dashboard
Add a new section:
```vue
<div class="absence-explanations-section">
  <h2>Pending Absence Explanations</h2>
  
  <div v-for="explanation in pendingExplanations" :key="explanation.id">
    <div class="explanation-card">
      <p><strong>{{ explanation.employee.name }}</strong></p>
      <p>Date: {{ formatDate(explanation.absence_date) }}</p>
      <p>Reason: {{ explanation.reason }}</p>
      <a v-if="explanation.attachment_path" :href="getAttachmentUrl(explanation)">
        View Attachment
      </a>
      
      <div class="actions">
        <button @click="reviewExplanation(explanation.id, 'approved')">
          Approve
        </button>
        <button @click="reviewExplanation(explanation.id, 'rejected')">
          Reject
        </button>
      </div>
    </div>
  </div>
</div>
```

---

## Testing

### Test Absence Marking
```bash
cd backend
# Mark absences for today
php artisan attendance:mark-absences

# Mark absences for a specific date
php artisan attendance:mark-absences --date=2026-02-17
```

### Test Explanation Submission (via API)
```bash
# Using curl or Postman
curl -X POST http://localhost:8000/api/absence-explanations \
  -H "Authorization: Bearer {your-token}" \
  -F "attendance_id=123" \
  -F "reason=I was sick" \
  -F "attachment=@medical-cert.pdf"
```

### Test Review (via API)
```bash
curl -X POST http://localhost:8000/api/absence-explanations/1/review \
  -H "Authorization: Bearer {your-token}" \
  -H "Content-Type: application/json" \
  -d '{"status":"approved","review_notes":"Verified"}'
```

---

## File Storage

Attachments are stored in:
```
storage/app/public/absence_attachments/
```

To access attachments:
```php
$url = Storage::url($explanation->attachment_path);
```

Make sure you've run:
```bash
php artisan storage:link
```

---

## Security Considerations

1. **File Upload Validation**
   - Max size: 5MB
   - Allowed types: jpg, jpeg, png, pdf, doc, docx
   - Files are stored with sanitized names

2. **Authorization**
   - Employees can only submit explanations for their own absences
   - Only owners and managers can review explanations
   - Training center isolation is enforced

3. **Data Integrity**
   - Cannot submit explanation for non-absent records
   - Cannot submit duplicate explanations
   - Attendance record must belong to the employee

---

## Workflow Summary

```
1. Employee doesn't check in
   ↓
2. System marks absent at 11:59 PM
   ↓
3. System sends notification to employee
   ↓
4. Employee receives notification
   ↓
5. Employee submits explanation + attachment (optional)
   ↓
6. System notifies owner/manager
   ↓
7. Owner/manager reviews explanation
   ↓
8. System notifies employee of decision
   ↓
9. Status updated (approved/rejected)
```

---

## Important Notes

- ✅ Absences before hire date are **automatically skipped**
- ✅ Weekends are **automatically skipped**
- ✅ Holidays are **automatically skipped**
- ✅ Approved leaves are **automatically skipped**
- ✅ Employees with existing attendance records are **skipped**
- ✅ Only **active** employees are processed

---

## Troubleshooting

### Employee not receiving absence notifications
1. Check if they have a user account with matching email
2. Verify the user's `training_center_id` matches the employee's
3. Check notifications table for pending notifications

### Cannot submit explanation
1. Verify attendance_id is correct
2. Check that status is 'absent'
3. Ensure no explanation already exists for this attendance

### File upload fails
1. Check file size (max 5MB)
2. Verify file type is allowed
3. Ensure storage permissions are correct
4. Run `php artisan storage:link`

---

## Production Checklist

- [ ] Set up cron job for `schedule:run`
- [ ] Configure file storage properly
- [ ] Run `php artisan storage:link`
- [ ] Test notification delivery
- [ ] Verify email/name matching for employees
- [ ] Set appropriate file upload limits in php.ini
- [ ] Monitor absence_explanations table size
