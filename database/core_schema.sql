-- ============================================
-- CORE BUSINESS DATABASE SCHEMA
-- Document Request Management System
-- Generated: December 10, 2025
-- ============================================
-- This schema contains ONLY the core business tables
-- Framework tables (jobs, cache, sessions) are excluded
-- ============================================

-- ============================================
-- USER MANAGEMENT TABLES
-- ============================================

-- Table: users
-- Description: Student user accounts
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `google_id` VARCHAR(255) DEFAULT NULL,
  `student_number` VARCHAR(255) DEFAULT NULL,
  `address` TEXT DEFAULT NULL,
  `phone` VARCHAR(255) DEFAULT NULL,
  `course` VARCHAR(255) DEFAULT NULL,
  `profile_picture` VARCHAR(255) DEFAULT NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `remember_token` VARCHAR(100) DEFAULT NULL,
  `uploaded_credentials` TEXT DEFAULT NULL,
  
  -- Academic Information
  `school_year` VARCHAR(255) DEFAULT NULL,
  `semester` VARCHAR(255) DEFAULT NULL,
  `student_type` VARCHAR(255) DEFAULT NULL,
  `year_level` VARCHAR(255) DEFAULT NULL,
  `section` VARCHAR(255) DEFAULT NULL,
  
  -- Personal Information
  `last_name` VARCHAR(255) DEFAULT NULL,
  `first_name` VARCHAR(255) DEFAULT NULL,
  `middle_name` VARCHAR(255) DEFAULT NULL,
  `date_of_birth` DATE DEFAULT NULL,
  `place_of_birth` VARCHAR(255) DEFAULT NULL,
  `sex` VARCHAR(255) DEFAULT NULL,
  `age` INT DEFAULT NULL,
  `civil_status` VARCHAR(255) DEFAULT NULL,
  `city_address` TEXT DEFAULT NULL,
  
  -- Family Information
  `parent_spouse` VARCHAR(255) DEFAULT NULL,
  `parent_spouse_address` TEXT DEFAULT NULL,
  `maiden_last_name` VARCHAR(255) DEFAULT NULL,
  `maiden_first_name` VARCHAR(255) DEFAULT NULL,
  `maiden_middle_name` VARCHAR(255) DEFAULT NULL,
  
  -- Emergency Contact
  `emergency_contact` VARCHAR(255) DEFAULT NULL,
  `emergency_telephone` VARCHAR(255) DEFAULT NULL,
  
  -- Educational Background
  `elementary_school` VARCHAR(255) DEFAULT NULL,
  `elementary_address` VARCHAR(255) DEFAULT NULL,
  `elementary_year` VARCHAR(255) DEFAULT NULL,
  `high_school_school` VARCHAR(255) DEFAULT NULL,
  `high_school_address` VARCHAR(255) DEFAULT NULL,
  `high_school_year` VARCHAR(255) DEFAULT NULL,
  
  -- Document Uploads
  `marriage_contract` VARCHAR(255) DEFAULT NULL,
  `death_certificate` VARCHAR(255) DEFAULT NULL,
  
  -- Relationships
  `department_id` BIGINT UNSIGNED DEFAULT NULL,
  
  -- Timestamps
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_department_id_foreign` (`department_id`),
  CONSTRAINT `users_department_id_foreign` FOREIGN KEY (`department_id`) 
    REFERENCES `departments` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================

-- Table: registrar_admins
-- Description: Registrar administrator accounts
CREATE TABLE `registrar_admins` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `employee_id` VARCHAR(255) NOT NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` VARCHAR(255) NOT NULL DEFAULT 'registrar_admin',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `profile_picture` VARCHAR(255) DEFAULT NULL,
  `remember_token` VARCHAR(100) DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  
  PRIMARY KEY (`id`),
  UNIQUE KEY `registrar_admins_email_unique` (`email`),
  UNIQUE KEY `registrar_admins_employee_id_unique` (`employee_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================

-- Table: departments
-- Description: Academic and neutral departments
CREATE TABLE `departments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `code` VARCHAR(255) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `head_name` VARCHAR(255) DEFAULT NULL,
  `head_email` VARCHAR(255) DEFAULT NULL,
  `head_phone` VARCHAR(255) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `department_type` ENUM('academic', 'neutral') NOT NULL DEFAULT 'academic',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  
  PRIMARY KEY (`id`),
  UNIQUE KEY `departments_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================

-- Table: department_accounts
-- Description: Department staff user accounts
CREATE TABLE `department_accounts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `department_id` BIGINT UNSIGNED NOT NULL,
  `username` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `position` VARCHAR(255) DEFAULT NULL,
  `phone` VARCHAR(255) DEFAULT NULL,
  `profile_picture` VARCHAR(255) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `last_login_at` TIMESTAMP NULL DEFAULT NULL,
  `remember_token` VARCHAR(100) DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  
  PRIMARY KEY (`id`),
  UNIQUE KEY `department_accounts_username_unique` (`username`),
  UNIQUE KEY `department_accounts_email_unique` (`email`),
  KEY `department_accounts_department_id_foreign` (`department_id`),
  CONSTRAINT `department_accounts_department_id_foreign` FOREIGN KEY (`department_id`) 
    REFERENCES `departments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- DOCUMENT MANAGEMENT TABLES
-- ============================================

-- Table: documents
-- Description: Available document types for request
CREATE TABLE `documents` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `key` VARCHAR(255) NOT NULL COMMENT 'Unique identifier (e.g., diploma_replacement)',
  `name` VARCHAR(255) NOT NULL COMMENT 'Display name',
  `description` TEXT NOT NULL,
  `price` DECIMAL(8,2) NOT NULL COMMENT 'Base price',
  `price_per_page` DECIMAL(8,2) DEFAULT NULL COMMENT 'Additional cost per page',
  `requirements` JSON NOT NULL COMMENT 'Required documents/information',
  `processing_time` VARCHAR(255) NOT NULL,
  `icon` VARCHAR(255) NOT NULL DEFAULT 'fas fa-folder',
  `color` VARCHAR(255) NOT NULL DEFAULT 'bg-yellow-400',
  `file_path` VARCHAR(255) DEFAULT NULL COMMENT 'Template file path',
  `file_name` VARCHAR(255) DEFAULT NULL,
  `file_type` VARCHAR(255) DEFAULT NULL,
  `file_size` INT DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  `document_type` ENUM('student', 'department') NOT NULL DEFAULT 'student',
  `requires_clearance` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  
  PRIMARY KEY (`id`),
  UNIQUE KEY `documents_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================

-- Table: document_requests
-- Description: Student and department document requests
CREATE TABLE `document_requests` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `request_number` VARCHAR(255) NOT NULL COMMENT 'Unique tracking number',
  
  -- Student Information (copied from user at time of request)
  `student_number` VARCHAR(255) DEFAULT NULL,
  `email` VARCHAR(255) DEFAULT NULL,
  `contact_no` VARCHAR(255) DEFAULT NULL,
  `surname` VARCHAR(255) DEFAULT NULL,
  `first_name` VARCHAR(255) DEFAULT NULL,
  `middle_initial` VARCHAR(255) DEFAULT NULL,
  `course_program` VARCHAR(255) DEFAULT NULL,
  
  -- Request Details
  `requested_documents` JSON NOT NULL COMMENT 'Array of document IDs/keys',
  `status` VARCHAR(255) NOT NULL DEFAULT 'pending' COMMENT 'pending, processing, approved, rejected, completed',
  `requested_by` VARCHAR(255) NOT NULL DEFAULT 'student' COMMENT 'student or department',
  
  -- Processing Information
  `admin_notes` TEXT DEFAULT NULL COMMENT 'Internal admin notes',
  `notes` TEXT DEFAULT NULL COMMENT 'Additional request notes',
  `or_number` VARCHAR(100) DEFAULT NULL COMMENT 'Official Receipt number',
  
  -- Pickup & Payment
  `pickup_date` DATETIME DEFAULT NULL,
  `payment_amount` DECIMAL(10,2) DEFAULT NULL,
  `pickup_instructions` TEXT DEFAULT NULL,
  
  -- Relationships
  `department_account_id` BIGINT UNSIGNED DEFAULT NULL COMMENT 'If requested by department',
  
  -- Timestamps
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  
  PRIMARY KEY (`id`),
  UNIQUE KEY `document_requests_request_number_unique` (`request_number`),
  KEY `document_requests_user_id_foreign` (`user_id`),
  KEY `document_requests_department_account_id_foreign` (`department_account_id`),
  CONSTRAINT `document_requests_user_id_foreign` FOREIGN KEY (`user_id`) 
    REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `document_requests_department_account_id_foreign` FOREIGN KEY (`department_account_id`) 
    REFERENCES `department_accounts` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- CLEARANCE MANAGEMENT TABLES
-- ============================================

-- Table: clearance_files
-- Description: Clearance file templates
CREATE TABLE `clearance_files` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `file_name` VARCHAR(255) NOT NULL,
  `file_size` VARCHAR(255) NOT NULL,
  `mime_type` VARCHAR(255) NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================

-- Table: student_clearance_uploads
-- Description: Student-uploaded clearance files
CREATE TABLE `student_clearance_uploads` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `document_request_id` BIGINT UNSIGNED DEFAULT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `file_name` VARCHAR(255) NOT NULL,
  `file_size` VARCHAR(255) NOT NULL,
  `mime_type` VARCHAR(255) NOT NULL,
  `status` VARCHAR(255) NOT NULL DEFAULT 'pending' COMMENT 'pending, approved, rejected',
  `admin_notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  
  PRIMARY KEY (`id`),
  KEY `student_clearance_uploads_user_id_foreign` (`user_id`),
  KEY `student_clearance_uploads_document_request_id_foreign` (`document_request_id`),
  CONSTRAINT `student_clearance_uploads_user_id_foreign` FOREIGN KEY (`user_id`) 
    REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `student_clearance_uploads_document_request_id_foreign` FOREIGN KEY (`document_request_id`) 
    REFERENCES `document_requests` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================

-- Table: department_approvals
-- Description: Department approvals for document requests
CREATE TABLE `department_approvals` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `document_request_id` BIGINT UNSIGNED NOT NULL,
  `department_account_id` BIGINT UNSIGNED NOT NULL,
  `status` ENUM('approved', 'rejected') NOT NULL DEFAULT 'approved',
  `notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  
  PRIMARY KEY (`id`),
  UNIQUE KEY `dept_approvals_unique` (`document_request_id`, `department_account_id`),
  KEY `department_approvals_document_request_id_foreign` (`document_request_id`),
  KEY `department_approvals_department_account_id_foreign` (`department_account_id`),
  CONSTRAINT `department_approvals_document_request_id_foreign` FOREIGN KEY (`document_request_id`) 
    REFERENCES `document_requests` (`id`) ON DELETE CASCADE,
  CONSTRAINT `department_approvals_department_account_id_foreign` FOREIGN KEY (`department_account_id`) 
    REFERENCES `department_accounts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- NOTIFICATION & SYSTEM TABLES
-- ============================================

-- Table: notifications
-- Description: System notifications for users and admins
CREATE TABLE `notifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED DEFAULT NULL,
  `admin_id` BIGINT UNSIGNED DEFAULT NULL,
  
  -- Polymorphic relationship
  `notifiable_type` VARCHAR(255) DEFAULT NULL,
  `notifiable_id` BIGINT UNSIGNED DEFAULT NULL,
  
  -- Notification content
  `type` VARCHAR(255) NOT NULL COMMENT 'request_approved, request_rejected, etc.',
  `title` VARCHAR(255) NOT NULL,
  `message` TEXT NOT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `data` JSON DEFAULT NULL COMMENT 'Additional metadata',
  
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  
  PRIMARY KEY (`id`),
  KEY `notifications_user_id_foreign` (`user_id`),
  KEY `notifications_admin_id_foreign` (`admin_id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`, `notifiable_id`),
  CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) 
    REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `notifications_admin_id_foreign` FOREIGN KEY (`admin_id`) 
    REFERENCES `registrar_admins` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================

-- Table: announcements
-- Description: System-wide announcements
CREATE TABLE `announcements` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `content` TEXT NOT NULL,
  `is_published` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================

-- Table: transaction_days
-- Description: Available transaction days and times
CREATE TABLE `transaction_days` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `day` VARCHAR(255) NOT NULL COMMENT 'Day of week',
  `time` VARCHAR(255) NOT NULL COMMENT 'Time range',
  `is_published` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================

-- Table: password_reset_tokens
-- Description: Password reset tokens (required for auth)
CREATE TABLE `password_reset_tokens` (
  `email` VARCHAR(255) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- END OF CORE SCHEMA
-- ============================================

-- Summary:
-- Total Tables: 13
-- User Management: 4 tables (users, registrar_admins, departments, department_accounts)
-- Document Management: 2 tables (documents, document_requests)
-- Clearance Management: 3 tables (clearance_files, student_clearance_uploads, department_approvals)
-- System: 4 tables (notifications, announcements, transaction_days, password_reset_tokens)
