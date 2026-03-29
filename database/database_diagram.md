# Physical Database Diagram - Document Request Management System

## Database Schema Overview
Last Updated: December 10, 2025

---

## Core Tables

### 1. **users**
Primary table for student accounts

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| name | VARCHAR(255) | NOT NULL | Full name |
| email | VARCHAR(255) | UNIQUE, NOT NULL | Email address |
| google_id | VARCHAR(255) | NULLABLE | Google OAuth ID |
| student_number | VARCHAR(255) | NULLABLE | Student ID number |
| address | TEXT | NULLABLE | Home address |
| phone | VARCHAR(255) | NULLABLE | Phone number |
| course | VARCHAR(255) | NULLABLE | Course/Program |
| profile_picture | VARCHAR(255) | NULLABLE | Profile picture path |
| email_verified_at | TIMESTAMP | NULLABLE | Email verification timestamp |
| password | VARCHAR(255) | NOT NULL | Hashed password |
| remember_token | VARCHAR(100) | NULLABLE | Remember me token |
| uploaded_credentials | TEXT | NULLABLE | Uploaded credential files |
| school_year | VARCHAR(255) | NULLABLE | School year |
| semester | VARCHAR(255) | NULLABLE | Semester |
| student_type | VARCHAR(255) | NULLABLE | Type of student |
| last_name | VARCHAR(255) | NULLABLE | Last name |
| first_name | VARCHAR(255) | NULLABLE | First name |
| middle_name | VARCHAR(255) | NULLABLE | Middle name |
| date_of_birth | DATE | NULLABLE | Date of birth |
| place_of_birth | VARCHAR(255) | NULLABLE | Place of birth |
| sex | VARCHAR(255) | NULLABLE | Gender |
| age | INTEGER | NULLABLE | Age |
| civil_status | VARCHAR(255) | NULLABLE | Civil status |
| city_address | TEXT | NULLABLE | City address |
| parent_spouse | VARCHAR(255) | NULLABLE | Parent/spouse name |
| parent_spouse_address | TEXT | NULLABLE | Parent/spouse address |
| emergency_contact | VARCHAR(255) | NULLABLE | Emergency contact name |
| emergency_telephone | VARCHAR(255) | NULLABLE | Emergency contact number |
| elementary_school | VARCHAR(255) | NULLABLE | Elementary school name |
| elementary_address | VARCHAR(255) | NULLABLE | Elementary school address |
| elementary_year | VARCHAR(255) | NULLABLE | Elementary graduation year |
| high_school_school | VARCHAR(255) | NULLABLE | High school name |
| high_school_address | VARCHAR(255) | NULLABLE | High school address |
| high_school_year | VARCHAR(255) | NULLABLE | High school graduation year |
| year_level | VARCHAR(255) | NULLABLE | Current year level |
| section | VARCHAR(255) | NULLABLE | Section |
| maiden_last_name | VARCHAR(255) | NULLABLE | Maiden last name |
| maiden_first_name | VARCHAR(255) | NULLABLE | Maiden first name |
| maiden_middle_name | VARCHAR(255) | NULLABLE | Maiden middle name |
| marriage_contract | VARCHAR(255) | NULLABLE | Marriage contract file |
| death_certificate | VARCHAR(255) | NULLABLE | Death certificate file |
| department_id | BIGINT UNSIGNED | FK, NULLABLE | Foreign key to departments |
| created_at | TIMESTAMP | NULLABLE | Creation timestamp |
| updated_at | TIMESTAMP | NULLABLE | Update timestamp |

**Indexes:**
- PRIMARY KEY (id)
- UNIQUE (email)
- FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL

---

### 2. **registrar_admins**
Administrator accounts for registrar staff

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| name | VARCHAR(255) | NOT NULL | Admin name |
| email | VARCHAR(255) | UNIQUE, NOT NULL | Email address |
| employee_id | VARCHAR(255) | UNIQUE, NOT NULL | Employee ID |
| email_verified_at | TIMESTAMP | NULLABLE | Email verification timestamp |
| password | VARCHAR(255) | NOT NULL | Hashed password |
| role | VARCHAR(255) | DEFAULT 'registrar_admin' | User role |
| is_active | BOOLEAN | DEFAULT TRUE | Active status |
| profile_picture | VARCHAR(255) | NULLABLE | Profile picture path |
| remember_token | VARCHAR(100) | NULLABLE | Remember me token |
| created_at | TIMESTAMP | NULLABLE | Creation timestamp |
| updated_at | TIMESTAMP | NULLABLE | Update timestamp |

**Indexes:**
- PRIMARY KEY (id)
- UNIQUE (email)
- UNIQUE (employee_id)

---

### 3. **departments**
Academic and neutral departments

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| name | VARCHAR(255) | NOT NULL | Department name |
| code | VARCHAR(255) | UNIQUE, NOT NULL | Department code |
| description | TEXT | NULLABLE | Department description |
| head_name | VARCHAR(255) | NULLABLE | Department head name |
| head_email | VARCHAR(255) | NULLABLE | Department head email |
| head_phone | VARCHAR(255) | NULLABLE | Department head phone |
| is_active | BOOLEAN | DEFAULT TRUE | Active status |
| department_type | ENUM('academic', 'neutral') | DEFAULT 'academic' | Department type |
| created_at | TIMESTAMP | NULLABLE | Creation timestamp |
| updated_at | TIMESTAMP | NULLABLE | Update timestamp |

**Indexes:**
- PRIMARY KEY (id)
- UNIQUE (code)

---

### 4. **department_accounts**
User accounts for department staff

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| department_id | BIGINT UNSIGNED | FK, NOT NULL | Foreign key to departments |
| username | VARCHAR(255) | UNIQUE, NOT NULL | Username |
| email | VARCHAR(255) | UNIQUE, NOT NULL | Email address |
| password | VARCHAR(255) | NOT NULL | Hashed password |
| name | VARCHAR(255) | NOT NULL | Account holder name |
| position | VARCHAR(255) | NULLABLE | Position/title |
| phone | VARCHAR(255) | NULLABLE | Phone number |
| profile_picture | VARCHAR(255) | NULLABLE | Profile picture path |
| is_active | BOOLEAN | DEFAULT TRUE | Active status |
| last_login_at | TIMESTAMP | NULLABLE | Last login timestamp |
| remember_token | VARCHAR(100) | NULLABLE | Remember me token |
| created_at | TIMESTAMP | NULLABLE | Creation timestamp |
| updated_at | TIMESTAMP | NULLABLE | Update timestamp |

**Indexes:**
- PRIMARY KEY (id)
- UNIQUE (username)
- UNIQUE (email)
- FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE

---

### 5. **documents**
Available document types that can be requested

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| key | VARCHAR(255) | UNIQUE, NOT NULL | Document key identifier |
| name | VARCHAR(255) | NOT NULL | Document name |
| description | TEXT | NOT NULL | Document description |
| price | DECIMAL(8,2) | NOT NULL | Base price |
| price_per_page | DECIMAL(8,2) | NULLABLE | Price per page (if applicable) |
| requirements | JSON | NOT NULL | Required documents/info |
| processing_time | VARCHAR(255) | NOT NULL | Processing time estimate |
| icon | VARCHAR(255) | DEFAULT 'fas fa-folder' | Icon class |
| color | VARCHAR(255) | DEFAULT 'bg-yellow-400' | Color class |
| file_path | VARCHAR(255) | NULLABLE | Document template path |
| file_name | VARCHAR(255) | NULLABLE | Template file name |
| file_type | VARCHAR(255) | NULLABLE | File MIME type |
| file_size | INTEGER | NULLABLE | File size in bytes |
| is_active | BOOLEAN | DEFAULT TRUE | Active status |
| sort_order | INTEGER | DEFAULT 0 | Display order |
| document_type | ENUM('student', 'department') | DEFAULT 'student' | Document type |
| requires_clearance | BOOLEAN | DEFAULT TRUE | Requires clearance |
| created_at | TIMESTAMP | NULLABLE | Creation timestamp |
| updated_at | TIMESTAMP | NULLABLE | Update timestamp |

**Indexes:**
- PRIMARY KEY (id)
- UNIQUE (key)

---

### 6. **document_requests**
Student document requests

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| user_id | BIGINT UNSIGNED | FK, NOT NULL | Foreign key to users |
| student_number | VARCHAR(255) | NULLABLE | Student number |
| email | VARCHAR(255) | NULLABLE | Email address |
| contact_no | VARCHAR(255) | NULLABLE | Contact number |
| surname | VARCHAR(255) | NULLABLE | Surname |
| first_name | VARCHAR(255) | NULLABLE | First name |
| middle_initial | VARCHAR(255) | NULLABLE | Middle initial |
| course_program | VARCHAR(255) | NULLABLE | Course/program |
| request_number | VARCHAR(255) | UNIQUE, NOT NULL | Request tracking number |
| requested_documents | JSON | NOT NULL | List of requested documents |
| status | VARCHAR(255) | DEFAULT 'pending' | Request status |
| admin_notes | TEXT | NULLABLE | Admin notes |
| notes | TEXT | NULLABLE | Additional notes |
| or_number | VARCHAR(100) | NULLABLE | Official receipt number |
| pickup_date | DATETIME | NULLABLE | Pickup date/time |
| payment_amount | DECIMAL(10,2) | NULLABLE | Payment amount |
| pickup_instructions | TEXT | NULLABLE | Pickup instructions |
| department_account_id | BIGINT UNSIGNED | FK, NULLABLE | Department account ID |
| requested_by | VARCHAR(255) | DEFAULT 'student' | Requester type |
| created_at | TIMESTAMP | NULLABLE | Creation timestamp |
| updated_at | TIMESTAMP | NULLABLE | Update timestamp |

**Indexes:**
- PRIMARY KEY (id)
- UNIQUE (request_number)
- FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
- FOREIGN KEY (department_account_id) REFERENCES department_accounts(id) ON DELETE SET NULL

---

### 7. **clearance_files**
Clearance file templates

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| title | VARCHAR(255) | NOT NULL | File title |
| file_path | VARCHAR(255) | NOT NULL | File path |
| file_name | VARCHAR(255) | NOT NULL | File name |
| file_size | VARCHAR(255) | NOT NULL | File size |
| mime_type | VARCHAR(255) | NOT NULL | MIME type |
| is_active | BOOLEAN | DEFAULT TRUE | Active status |
| created_at | TIMESTAMP | NULLABLE | Creation timestamp |
| updated_at | TIMESTAMP | NULLABLE | Update timestamp |

**Indexes:**
- PRIMARY KEY (id)

---

### 8. **student_clearance_uploads**
Student-uploaded clearance files

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| user_id | BIGINT UNSIGNED | FK, NOT NULL | Foreign key to users |
| document_request_id | BIGINT UNSIGNED | FK, NULLABLE | Foreign key to document_requests |
| file_path | VARCHAR(255) | NOT NULL | File path |
| file_name | VARCHAR(255) | NOT NULL | File name |
| file_size | VARCHAR(255) | NOT NULL | File size |
| mime_type | VARCHAR(255) | NOT NULL | MIME type |
| status | VARCHAR(255) | DEFAULT 'pending' | Approval status |
| admin_notes | TEXT | NULLABLE | Admin notes |
| created_at | TIMESTAMP | NULLABLE | Creation timestamp |
| updated_at | TIMESTAMP | NULLABLE | Update timestamp |

**Indexes:**
- PRIMARY KEY (id)
- FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
- FOREIGN KEY (document_request_id) REFERENCES document_requests(id) ON DELETE CASCADE

---

### 9. **department_approvals**
Department approvals for document requests

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| document_request_id | BIGINT UNSIGNED | FK, NOT NULL | Foreign key to document_requests |
| department_account_id | BIGINT UNSIGNED | FK, NOT NULL | Foreign key to department_accounts |
| status | ENUM('approved', 'rejected') | DEFAULT 'approved' | Approval status |
| notes | TEXT | NULLABLE | Approval notes |
| created_at | TIMESTAMP | NULLABLE | Creation timestamp |
| updated_at | TIMESTAMP | NULLABLE | Update timestamp |

**Indexes:**
- PRIMARY KEY (id)
- UNIQUE (document_request_id, department_account_id) AS dept_approvals_unique
- FOREIGN KEY (document_request_id) REFERENCES document_requests(id) ON DELETE CASCADE
- FOREIGN KEY (department_account_id) REFERENCES department_accounts(id) ON DELETE CASCADE

---

### 10. **notifications**
System notifications for users and admins

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| user_id | BIGINT UNSIGNED | FK, NULLABLE | Foreign key to users |
| admin_id | BIGINT UNSIGNED | FK, NULLABLE | Foreign key to registrar_admins |
| notifiable_type | VARCHAR(255) | NULLABLE | Polymorphic type |
| notifiable_id | BIGINT UNSIGNED | NULLABLE | Polymorphic ID |
| type | VARCHAR(255) | NOT NULL | Notification type |
| title | VARCHAR(255) | NOT NULL | Notification title |
| message | TEXT | NOT NULL | Notification message |
| is_read | BOOLEAN | DEFAULT FALSE | Read status |
| data | JSON | NULLABLE | Additional data |
| created_at | TIMESTAMP | NULLABLE | Creation timestamp |
| updated_at | TIMESTAMP | NULLABLE | Update timestamp |

**Indexes:**
- PRIMARY KEY (id)
- INDEX (notifiable_type, notifiable_id)
- FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
- FOREIGN KEY (admin_id) REFERENCES registrar_admins(id) ON DELETE CASCADE

---

### 11. **announcements**
System announcements

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| content | TEXT | NOT NULL | Announcement content |
| is_published | BOOLEAN | DEFAULT FALSE | Published status |
| created_at | TIMESTAMP | NULLABLE | Creation timestamp |
| updated_at | TIMESTAMP | NULLABLE | Update timestamp |

**Indexes:**
- PRIMARY KEY (id)

---

### 12. **transaction_days**
Available transaction days and times

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| day | VARCHAR(255) | NOT NULL | Day of week |
| time | VARCHAR(255) | NOT NULL | Time range |
| is_published | BOOLEAN | DEFAULT FALSE | Published status |
| created_at | TIMESTAMP | NULLABLE | Creation timestamp |
| updated_at | TIMESTAMP | NULLABLE | Update timestamp |

**Indexes:**
- PRIMARY KEY (id)

---

## System Tables (Laravel Framework)

### 13. **password_reset_tokens**
Password reset tokens

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| email | VARCHAR(255) | PK | Email address |
| token | VARCHAR(255) | NOT NULL | Reset token |
| created_at | TIMESTAMP | NULLABLE | Creation timestamp |

**Indexes:**
- PRIMARY KEY (email)

---

### 14. **sessions**
User sessions

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | VARCHAR(255) | PK | Session ID |
| user_id | BIGINT UNSIGNED | FK, NULLABLE, INDEXED | Foreign key to users |
| ip_address | VARCHAR(45) | NULLABLE | IP address |
| user_agent | TEXT | NULLABLE | User agent string |
| payload | LONGTEXT | NOT NULL | Session payload |
| last_activity | INTEGER | INDEXED | Last activity timestamp |

**Indexes:**
- PRIMARY KEY (id)
- INDEX (user_id)
- INDEX (last_activity)

---

### 15. **cache**
Application cache

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| key | VARCHAR(255) | PK | Cache key |
| value | MEDIUMTEXT | NOT NULL | Cache value |
| expiration | INTEGER | NOT NULL | Expiration timestamp |

**Indexes:**
- PRIMARY KEY (key)

---

### 16. **cache_locks**
Cache locks

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| key | VARCHAR(255) | PK | Lock key |
| owner | VARCHAR(255) | NOT NULL | Lock owner |
| expiration | INTEGER | NOT NULL | Expiration timestamp |

**Indexes:**
- PRIMARY KEY (key)

---

### 17. **jobs**
Queue jobs

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| queue | VARCHAR(255) | INDEXED | Queue name |
| payload | LONGTEXT | NOT NULL | Job payload |
| attempts | TINYINT UNSIGNED | NOT NULL | Attempt count |
| reserved_at | INTEGER UNSIGNED | NULLABLE | Reserved timestamp |
| available_at | INTEGER UNSIGNED | NOT NULL | Available timestamp |
| created_at | INTEGER UNSIGNED | NOT NULL | Creation timestamp |

**Indexes:**
- PRIMARY KEY (id)
- INDEX (queue)

---

### 18. **job_batches**
Job batches

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | VARCHAR(255) | PK | Batch ID |
| name | VARCHAR(255) | NOT NULL | Batch name |
| total_jobs | INTEGER | NOT NULL | Total jobs |
| pending_jobs | INTEGER | NOT NULL | Pending jobs |
| failed_jobs | INTEGER | NOT NULL | Failed jobs |
| failed_job_ids | LONGTEXT | NOT NULL | Failed job IDs |
| options | MEDIUMTEXT | NULLABLE | Batch options |
| cancelled_at | INTEGER | NULLABLE | Cancellation timestamp |
| created_at | INTEGER | NOT NULL | Creation timestamp |
| finished_at | INTEGER | NULLABLE | Finish timestamp |

**Indexes:**
- PRIMARY KEY (id)

---

### 19. **failed_jobs**
Failed queue jobs

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| uuid | VARCHAR(255) | UNIQUE | Job UUID |
| connection | TEXT | NOT NULL | Connection name |
| queue | TEXT | NOT NULL | Queue name |
| payload | LONGTEXT | NOT NULL | Job payload |
| exception | LONGTEXT | NOT NULL | Exception details |
| failed_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Failure timestamp |

**Indexes:**
- PRIMARY KEY (id)
- UNIQUE (uuid)

---

### 20. **document_files**
Document files (empty table - may be deprecated)

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| created_at | TIMESTAMP | NULLABLE | Creation timestamp |
| updated_at | TIMESTAMP | NULLABLE | Update timestamp |

**Indexes:**
- PRIMARY KEY (id)

---

## Entity Relationships

### Primary Relationships

1. **users → departments**
   - Type: Many-to-One
   - users.department_id → departments.id
   - ON DELETE: SET NULL

2. **users → document_requests**
   - Type: One-to-Many
   - document_requests.user_id → users.id
   - ON DELETE: CASCADE

3. **users → student_clearance_uploads**
   - Type: One-to-Many
   - student_clearance_uploads.user_id → users.id
   - ON DELETE: CASCADE

4. **users → notifications**
   - Type: One-to-Many
   - notifications.user_id → users.id
   - ON DELETE: CASCADE

5. **departments → department_accounts**
   - Type: One-to-Many
   - department_accounts.department_id → departments.id
   - ON DELETE: CASCADE

6. **department_accounts → document_requests**
   - Type: One-to-Many
   - document_requests.department_account_id → department_accounts.id
   - ON DELETE: SET NULL

7. **department_accounts → department_approvals**
   - Type: One-to-Many
   - department_approvals.department_account_id → department_accounts.id
   - ON DELETE: CASCADE

8. **document_requests → student_clearance_uploads**
   - Type: One-to-Many
   - student_clearance_uploads.document_request_id → document_requests.id
   - ON DELETE: CASCADE

9. **document_requests → department_approvals**
   - Type: One-to-Many
   - department_approvals.document_request_id → document_requests.id
   - ON DELETE: CASCADE

10. **registrar_admins → notifications**
    - Type: One-to-Many
    - notifications.admin_id → registrar_admins.id
    - ON DELETE: CASCADE

### Polymorphic Relationships

11. **notifications (Polymorphic)**
    - notifiable_type + notifiable_id
    - Can reference: users, registrar_admins, department_accounts

---

## Key Features

### Document Request Workflow
1. Student/Department creates document request
2. Student uploads required clearance files
3. Departments review and approve/reject
4. Registrar admin processes request
5. Payment and OR number recorded
6. Pickup scheduled
7. Notifications sent at each stage

### User Types
- **Students**: Regular users requesting documents
- **Registrar Admins**: Process and manage requests
- **Department Accounts**: Approve departmental clearances

### Document Types
- **Student Documents**: For individual student requests
- **Department Documents**: For department-level requests

### Clearance System
- Documents can require clearance
- Students upload clearance files
- Department approvals tracked separately

---

## Database Statistics
- **Total Tables**: 20
- **Core Business Tables**: 12
- **System/Framework Tables**: 8
- **Total Foreign Keys**: 11
- **Polymorphic Relationships**: 1

---

## Notes
- All timestamps use Laravel's default timestamp format
- JSON columns store structured data (requirements, requested_documents, data)
- Soft deletes not implemented (uses CASCADE/SET NULL)
- Price fields use DECIMAL(8,2) or DECIMAL(10,2) for monetary values
- File paths stored as VARCHAR(255)
- Boolean fields use BOOLEAN type with DEFAULT values
