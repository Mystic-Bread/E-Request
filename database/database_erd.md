# Entity Relationship Diagram (ERD)
## Document Request Management System

This diagram shows the relationships between all tables in the database.

```mermaid
erDiagram
    users ||--o{ document_requests : "creates"
    users ||--o{ student_clearance_uploads : "uploads"
    users ||--o{ notifications : "receives"
    users }o--|| departments : "belongs to"
    
    departments ||--o{ department_accounts : "has"
    
    department_accounts ||--o{ document_requests : "creates"
    department_accounts ||--o{ department_approvals : "approves"
    
    document_requests ||--o{ student_clearance_uploads : "requires"
    document_requests ||--o{ department_approvals : "needs approval"
    
    registrar_admins ||--o{ notifications : "sends"
    
    users {
        bigint id PK
        string name
        string email UK
        string google_id
        string student_number
        text address
        string phone
        string course
        string profile_picture
        timestamp email_verified_at
        string password
        string remember_token
        text uploaded_credentials
        string school_year
        string semester
        string student_type
        string last_name
        string first_name
        string middle_name
        date date_of_birth
        string place_of_birth
        string sex
        int age
        string civil_status
        text city_address
        string parent_spouse
        text parent_spouse_address
        string emergency_contact
        string emergency_telephone
        string elementary_school
        string elementary_address
        string elementary_year
        string high_school_school
        string high_school_address
        string high_school_year
        string year_level
        string section
        string maiden_last_name
        string maiden_first_name
        string maiden_middle_name
        string marriage_contract
        string death_certificate
        bigint department_id FK
        timestamp created_at
        timestamp updated_at
    }
    
    registrar_admins {
        bigint id PK
        string name
        string email UK
        string employee_id UK
        timestamp email_verified_at
        string password
        string role
        boolean is_active
        string profile_picture
        string remember_token
        timestamp created_at
        timestamp updated_at
    }
    
    departments {
        bigint id PK
        string name
        string code UK
        text description
        string head_name
        string head_email
        string head_phone
        boolean is_active
        enum department_type
        timestamp created_at
        timestamp updated_at
    }
    
    department_accounts {
        bigint id PK
        bigint department_id FK
        string username UK
        string email UK
        string password
        string name
        string position
        string phone
        string profile_picture
        boolean is_active
        timestamp last_login_at
        string remember_token
        timestamp created_at
        timestamp updated_at
    }
    
    documents {
        bigint id PK
        string key UK
        string name
        text description
        decimal price
        decimal price_per_page
        json requirements
        string processing_time
        string icon
        string color
        string file_path
        string file_name
        string file_type
        int file_size
        boolean is_active
        int sort_order
        enum document_type
        boolean requires_clearance
        timestamp created_at
        timestamp updated_at
    }
    
    document_requests {
        bigint id PK
        bigint user_id FK
        string student_number
        string email
        string contact_no
        string surname
        string first_name
        string middle_initial
        string course_program
        string request_number UK
        json requested_documents
        string status
        text admin_notes
        text notes
        string or_number
        datetime pickup_date
        decimal payment_amount
        text pickup_instructions
        bigint department_account_id FK
        string requested_by
        timestamp created_at
        timestamp updated_at
    }
    
    clearance_files {
        bigint id PK
        string title
        string file_path
        string file_name
        string file_size
        string mime_type
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }
    
    student_clearance_uploads {
        bigint id PK
        bigint user_id FK
        bigint document_request_id FK
        string file_path
        string file_name
        string file_size
        string mime_type
        string status
        text admin_notes
        timestamp created_at
        timestamp updated_at
    }
    
    department_approvals {
        bigint id PK
        bigint document_request_id FK
        bigint department_account_id FK
        enum status
        text notes
        timestamp created_at
        timestamp updated_at
    }
    
    notifications {
        bigint id PK
        bigint user_id FK
        bigint admin_id FK
        string notifiable_type
        bigint notifiable_id
        string type
        string title
        text message
        boolean is_read
        json data
        timestamp created_at
        timestamp updated_at
    }
    
    announcements {
        bigint id PK
        text content
        boolean is_published
        timestamp created_at
        timestamp updated_at
    }
    
    transaction_days {
        bigint id PK
        string day
        string time
        boolean is_published
        timestamp created_at
        timestamp updated_at
    }
    
    password_reset_tokens {
        string email PK
        string token
        timestamp created_at
    }
    
    sessions {
        string id PK
        bigint user_id FK
        string ip_address
        text user_agent
        longtext payload
        int last_activity
    }
    
    cache {
        string key PK
        mediumtext value
        int expiration
    }
    
    cache_locks {
        string key PK
        string owner
        int expiration
    }
    
    jobs {
        bigint id PK
        string queue
        longtext payload
        tinyint attempts
        int reserved_at
        int available_at
        int created_at
    }
    
    job_batches {
        string id PK
        string name
        int total_jobs
        int pending_jobs
        int failed_jobs
        longtext failed_job_ids
        mediumtext options
        int cancelled_at
        int created_at
        int finished_at
    }
    
    failed_jobs {
        bigint id PK
        string uuid UK
        text connection
        text queue
        longtext payload
        longtext exception
        timestamp failed_at
    }
```

## Simplified Core Relationships Diagram

```mermaid
erDiagram
    USERS ||--o{ DOCUMENT_REQUESTS : creates
    USERS ||--o{ CLEARANCE_UPLOADS : uploads
    USERS }o--|| DEPARTMENTS : "belongs to"
    
    DEPARTMENTS ||--o{ DEPT_ACCOUNTS : has
    
    DEPT_ACCOUNTS ||--o{ DOCUMENT_REQUESTS : "can create"
    DEPT_ACCOUNTS ||--o{ DEPT_APPROVALS : approves
    
    DOCUMENT_REQUESTS ||--o{ CLEARANCE_UPLOADS : requires
    DOCUMENT_REQUESTS ||--o{ DEPT_APPROVALS : "needs"
    
    REGISTRAR_ADMINS ||--o{ NOTIFICATIONS : sends
    USERS ||--o{ NOTIFICATIONS : receives
    
    USERS {
        id PK
        email UK
        student_number
        department_id FK
    }
    
    DEPARTMENTS {
        id PK
        code UK
        department_type
    }
    
    DEPT_ACCOUNTS {
        id PK
        department_id FK
        username UK
    }
    
    DOCUMENT_REQUESTS {
        id PK
        user_id FK
        request_number UK
        department_account_id FK
        status
    }
    
    CLEARANCE_UPLOADS {
        id PK
        user_id FK
        document_request_id FK
        status
    }
    
    DEPT_APPROVALS {
        id PK
        document_request_id FK
        department_account_id FK
        status
    }
    
    REGISTRAR_ADMINS {
        id PK
        employee_id UK
    }
    
    NOTIFICATIONS {
        id PK
        user_id FK
        admin_id FK
    }
```

## Database Workflow Diagram

```mermaid
flowchart TD
    A[Student/User] -->|Creates| B[Document Request]
    A -->|Uploads| C[Clearance Files]
    
    B -->|Requires| C
    B -->|Needs| D[Department Approval]
    
    E[Department Account] -->|Reviews| D
    E -->|Can Create| B
    
    F[Registrar Admin] -->|Processes| B
    F -->|Sends| G[Notifications]
    
    G -->|To| A
    G -->|To| E
    
    H[Department] -->|Has| E
    A -->|Belongs To| H
    
    B -->|Status: Pending| I[Awaiting Clearance]
    I -->|Clearance Uploaded| J[Awaiting Dept Approval]
    J -->|Approved| K[Awaiting Processing]
    K -->|Processed| L[Ready for Pickup]
    L -->|Payment & OR| M[Completed]
    
    style A fill:#e1f5ff
    style E fill:#fff4e1
    style F fill:#ffe1e1
    style B fill:#e1ffe1
    style M fill:#90EE90
```

## Table Categories

### User Management
- **users** - Student accounts
- **registrar_admins** - Admin accounts
- **department_accounts** - Department staff accounts
- **departments** - Department information

### Document Management
- **documents** - Available document types
- **document_requests** - Student/department requests
- **clearance_files** - Clearance templates
- **student_clearance_uploads** - Student clearance submissions

### Approval & Workflow
- **department_approvals** - Department approval tracking
- **notifications** - System notifications

### System Configuration
- **announcements** - System announcements
- **transaction_days** - Available transaction schedules

### Laravel Framework
- **password_reset_tokens** - Password resets
- **sessions** - User sessions
- **cache** & **cache_locks** - Application cache
- **jobs**, **job_batches**, **failed_jobs** - Queue system

## Key Constraints

### Foreign Key Relationships
1. users.department_id → departments.id (SET NULL)
2. document_requests.user_id → users.id (CASCADE)
3. document_requests.department_account_id → department_accounts.id (SET NULL)
4. student_clearance_uploads.user_id → users.id (CASCADE)
5. student_clearance_uploads.document_request_id → document_requests.id (CASCADE)
6. department_accounts.department_id → departments.id (CASCADE)
7. department_approvals.document_request_id → document_requests.id (CASCADE)
8. department_approvals.department_account_id → department_accounts.id (CASCADE)
9. notifications.user_id → users.id (CASCADE)
10. notifications.admin_id → registrar_admins.id (CASCADE)

### Unique Constraints
- users.email
- registrar_admins.email, employee_id
- departments.code
- department_accounts.username, email
- documents.key
- document_requests.request_number
- failed_jobs.uuid

### Composite Unique Constraints
- department_approvals(document_request_id, department_account_id)

## Indexes
- All primary keys (id)
- All foreign keys
- sessions.last_activity
- jobs.queue
- notifications(notifiable_type, notifiable_id)
