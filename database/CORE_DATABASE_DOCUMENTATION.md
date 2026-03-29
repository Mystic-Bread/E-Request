# Core Business Database Documentation
## Document Request Management System

**Database:** SQLite  
**Location:** `database/database.sqlite`  
**Last Updated:** December 10, 2025

> This documentation includes **ONLY** the core business tables used by your system.  
> Framework tables (jobs, cache, sessions, failed_jobs) are excluded.

---

## 📊 Database Overview

### Core Tables Summary

| Category | Tables | Count |
|----------|--------|-------|
| **User Management** | users, registrar_admins, departments, department_accounts | 4 |
| **Document Management** | documents, document_requests | 2 |
| **Clearance Management** | clearance_files, student_clearance_uploads, department_approvals | 3 |
| **System** | notifications, announcements, transaction_days, password_reset_tokens | 4 |
| **TOTAL** | | **13** |

---

## 🎓 USER MANAGEMENT (4 Tables)

### 1. users
**Purpose:** Student accounts with complete personal and academic information

**Key Fields:**
- **Authentication:** email, password, google_id
- **Student Info:** student_number, course, year_level, section
- **Personal Data:** first_name, last_name, middle_name, date_of_birth, sex, age, civil_status
- **Contact:** phone, address, city_address, emergency_contact
- **Education:** elementary_school, high_school_school, school_year, semester
- **Family:** parent_spouse, maiden names
- **Documents:** marriage_contract, death_certificate, uploaded_credentials
- **Relationship:** department_id → departments

**Total Columns:** 48

**Used In Controller:** `UserManagementController.php` line 225
```php
$updatableFields = [
    'name','email','student_number','phone','last_name','first_name',
    'middle_name','course','address','date_of_birth','place_of_birth',
    'sex','age','civil_status','city_address','parent_spouse',
    'parent_spouse_address','emergency_contact','emergency_telephone',
    'elementary_school','elementary_address','elementary_year',
    'high_school_school','high_school_address','high_school_year',
    'year_level','section','school_year','semester','student_type',
    'maiden_last_name','maiden_first_name','maiden_middle_name'
];
```

---

### 2. registrar_admins
**Purpose:** Administrator accounts for registrar staff

**Key Fields:**
- email (unique)
- employee_id (unique)
- password
- role (default: 'registrar_admin')
- is_active
- profile_picture

**Total Columns:** 12

---

### 3. departments
**Purpose:** Academic and neutral departments

**Key Fields:**
- code (unique) - Department identifier
- name - Department name
- department_type - ENUM('academic', 'neutral')
- head_name, head_email, head_phone
- is_active

**Total Columns:** 11

**Examples:**
- CITE (College of IT Education)
- CAS (College of Arts and Sciences)
- Registrar (Neutral department)

---

### 4. department_accounts
**Purpose:** Department staff user accounts

**Key Fields:**
- department_id → departments
- username (unique)
- email (unique)
- password
- name, position, phone
- is_active
- last_login_at

**Total Columns:** 14

---

## 📄 DOCUMENT MANAGEMENT (2 Tables)

### 5. documents
**Purpose:** Available document types that students can request

**Key Fields:**
- **key** (unique) - e.g., 'diploma_replacement', 'transcript_of_records'
- **name** - Display name
- **description** - Document description
- **price** - Base price (DECIMAL 8,2)
- **price_per_page** - Additional cost per page (NEW: Dec 10, 2025)
- **requirements** - JSON array of required items
- **processing_time** - Estimated processing time
- **document_type** - ENUM('student', 'department')
- **requires_clearance** - Boolean (NEW: Dec 3, 2025)
- **is_active** - Boolean
- **sort_order** - Display order

**Total Columns:** 18

**Sample Document Keys:**
```
diploma_replacement
transcript_of_records
form_137
honorable_dismissal
authentication
permit_to_study
officially_enrolled
graduated
```

---

### 6. document_requests
**Purpose:** Track all document requests from students/departments

**Key Fields:**
- **user_id** → users
- **request_number** (unique) - Tracking number
- **Student Info:** student_number, email, contact_no, surname, first_name, middle_initial, course_program
- **requested_documents** - JSON array of document IDs
- **status** - 'pending', 'processing', 'approved', 'rejected', 'completed'
- **requested_by** - 'student' or 'department'
- **admin_notes** - Internal notes
- **notes** - Additional request notes (NEW: Dec 7, 2025)
- **or_number** - Official Receipt number (NEW: Dec 4, 2025)
- **pickup_date** - Scheduled pickup
- **payment_amount** - Total payment (DECIMAL 10,2)
- **pickup_instructions** - Pickup details
- **department_account_id** → department_accounts (if requested by dept)

**Total Columns:** 22

**Workflow:**
1. Student creates request → status: 'pending'
2. Upload clearance → status: 'processing'
3. Department approves → status: 'approved'
4. Admin processes → payment_amount, or_number set
5. Ready for pickup → pickup_date, pickup_instructions set
6. Completed → status: 'completed'

---

## 🔐 CLEARANCE MANAGEMENT (3 Tables)

### 7. clearance_files
**Purpose:** Store clearance file templates

**Key Fields:**
- title
- file_path, file_name, file_size, mime_type
- is_active

**Total Columns:** 9

**Usage:** Templates that students need to download, fill out, and upload

---

### 8. student_clearance_uploads
**Purpose:** Student-uploaded clearance files

**Key Fields:**
- **user_id** → users
- **document_request_id** → document_requests
- file_path, file_name, file_size, mime_type
- **status** - 'pending', 'approved', 'rejected'
- admin_notes

**Total Columns:** 11

**Workflow:**
1. Student uploads clearance file
2. Admin reviews
3. Status updated to 'approved' or 'rejected'
4. If approved, request can proceed

---

### 9. department_approvals
**Purpose:** Track department approvals for requests

**Key Fields:**
- **document_request_id** → document_requests
- **department_account_id** → department_accounts
- **status** - ENUM('approved', 'rejected')
- notes

**Total Columns:** 7

**Unique Constraint:** (document_request_id, department_account_id)
- Ensures one approval per department per request

**Usage:**
- Some documents require multiple department approvals
- Each department can approve/reject once
- Tracks approval chain

---

## 🔔 SYSTEM TABLES (4 Tables)

### 10. notifications
**Purpose:** System notifications for users and admins

**Key Fields:**
- **user_id** → users (nullable)
- **admin_id** → registrar_admins (nullable)
- **notifiable_type** - Polymorphic (User, Admin, DepartmentAccount)
- **notifiable_id** - Polymorphic ID
- **type** - Notification type
- **title** - Notification title
- **message** - Notification message
- **is_read** - Boolean
- **data** - JSON metadata

**Total Columns:** 12

**Notification Types:**
- request_approved
- request_rejected
- clearance_approved
- clearance_rejected
- payment_received
- ready_for_pickup

---

### 11. announcements
**Purpose:** System-wide announcements

**Key Fields:**
- content (TEXT)
- is_published (Boolean)

**Total Columns:** 5

**Usage:** Display important announcements on dashboard

---

### 12. transaction_days
**Purpose:** Available transaction days and schedules

**Key Fields:**
- day - Day of week
- time - Time range
- is_published - Boolean

**Total Columns:** 6

**Example Data:**
```
Monday - 8:00 AM - 5:00 PM
Tuesday - 8:00 AM - 5:00 PM
Wednesday - 8:00 AM - 12:00 PM
```

---

### 13. password_reset_tokens
**Purpose:** Password reset functionality (required for Laravel auth)

**Key Fields:**
- email (PRIMARY KEY)
- token
- created_at

**Total Columns:** 3

**Usage:** When users click "Forgot Password"

---

## 🔗 Relationships Map

```
users
├── belongs to → departments
├── has many → document_requests
├── has many → student_clearance_uploads
└── has many → notifications

departments
├── has many → users
└── has many → department_accounts

department_accounts
├── belongs to → departments
├── has many → document_requests
└── has many → department_approvals

document_requests
├── belongs to → users
├── belongs to → department_accounts (optional)
├── has many → student_clearance_uploads
└── has many → department_approvals

registrar_admins
└── has many → notifications

notifications (polymorphic)
├── belongs to → users
├── belongs to → registrar_admins
└── morphTo → notifiable (User, Admin, DepartmentAccount)
```

---

## 📈 Data Flow

### Document Request Process

```
1. Student Login (users table)
   ↓
2. View Available Documents (documents table)
   ↓
3. Create Request (document_requests table)
   ↓
4. Upload Clearance (student_clearance_uploads table)
   ↓
5. Department Review (department_approvals table)
   ↓
6. Admin Process (document_requests.status updated)
   ↓
7. Payment & OR (document_requests.or_number, payment_amount)
   ↓
8. Schedule Pickup (document_requests.pickup_date)
   ↓
9. Notifications Sent (notifications table)
   ↓
10. Completed (document_requests.status = 'completed')
```

---

## 🎯 Key Features

### Latest Updates (December 2025)

✅ **Price Per Page** (Dec 10)
- `documents.price_per_page` column
- Allows variable pricing based on page count

✅ **Request Notes** (Dec 7)
- `document_requests.notes` column
- Additional notes from students

✅ **OR Number Tracking** (Dec 4)
- `document_requests.or_number` column
- Official receipt tracking

✅ **Certificate Uploads** (Dec 3)
- `users.marriage_contract` column
- `users.death_certificate` column
- For name change requests

✅ **Clearance Toggle** (Dec 3)
- `documents.requires_clearance` column
- Some documents don't need clearance

---

## 💾 Storage Locations

### File Upload Paths
```
storage/app/public/
├── profile_pictures/          # User avatars
├── clearance_files/           # Clearance templates
├── student_clearances/        # Student uploads
├── documents/                 # Document templates
├── credentials/               # User credentials
├── marriage_contracts/        # Marriage certificates
└── death_certificates/        # Death certificates
```

---

## 🔒 Security Features

### Implemented
- Foreign key constraints (CASCADE/SET NULL)
- Unique constraints on emails, codes, request numbers
- Password hashing (bcrypt)
- File upload validation
- SQL injection protection (Eloquent ORM)

### Data Integrity
- Composite unique keys (department_approvals)
- NOT NULL constraints on critical fields
- ENUM types for status fields
- JSON validation for structured data

---

## 📊 Quick Stats

| Metric | Value |
|--------|-------|
| Total Core Tables | 13 |
| Total Columns | ~200 |
| Foreign Keys | 10 |
| Unique Constraints | 9 |
| JSON Columns | 3 |
| ENUM Columns | 3 |
| Boolean Columns | 12 |
| Timestamp Columns | 26 |

---

**End of Core Database Documentation**
