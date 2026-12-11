-- ============================================================
-- Rafiki Foundation Scholarship Management System
-- Database schema
-- Import this file in phpMyAdmin (XAMPP)
-- ============================================================

CREATE DATABASE IF NOT EXISTS rafiki_scholarship
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE rafiki_scholarship;

-- ------------------------------------------------------------
-- Users: stores both applicants and admins
-- role = 'applicant' or 'admin'
-- ------------------------------------------------------------
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,          -- stores password_hash() output
  role ENUM('applicant', 'admin') NOT NULL DEFAULT 'applicant',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ------------------------------------------------------------
-- Applications: one user can have many applications
-- status flow:
--   draft -> submitted -> under_review -> shortlisted/approved/rejected
-- ------------------------------------------------------------
CREATE TABLE applications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  scholarship_cycle VARCHAR(50) DEFAULT '2026',
  status ENUM('draft','submitted','under_review','shortlisted','approved','rejected')
        NOT NULL DEFAULT 'draft',
  -- Application form answers (one application = one set of answers)
  phone VARCHAR(30) NULL,
  date_of_birth DATE NULL,
  gender VARCHAR(20) NULL,
  nationality VARCHAR(100) NULL,
  address TEXT NULL,
  school VARCHAR(200) NULL,
  education_level VARCHAR(50) NULL,
  year_of_study VARCHAR(30) NULL,
  gpa VARCHAR(20) NULL,
  course VARCHAR(200) NULL,
  statement TEXT NULL,
  guardian_name VARCHAR(150) NULL,
  guardian_phone VARCHAR(30) NULL,
  guardian_relationship VARCHAR(50) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ------------------------------------------------------------
-- Documents: files uploaded against an application
-- ------------------------------------------------------------
CREATE TABLE documents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  application_id INT NOT NULL,
  document_type VARCHAR(100) NOT NULL,     -- e.g. 'birth_certificate', 'academic_certificate'
  original_name VARCHAR(255) NOT NULL,
  stored_name VARCHAR(255) NOT NULL,       -- unique filename inside /uploads
  uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE
);

-- ------------------------------------------------------------
-- Notifications: alerts shown inside the applicant's account
-- (e.g. "Your application was approved", "Document missing")
-- ------------------------------------------------------------
CREATE TABLE notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  application_id INT NULL,
  title VARCHAR(200) NOT NULL,
  message TEXT NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE SET NULL
);

-- ------------------------------------------------------------
-- Reviews: admin scores and feedback per application
-- (used in the admin review phase)
-- ------------------------------------------------------------
CREATE TABLE reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  application_id INT NOT NULL,
  admin_id INT NOT NULL,
  score DECIMAL(5,2) DEFAULT NULL,
  decision ENUM('pending','shortlisted','approved','rejected') DEFAULT 'pending',
  feedback TEXT NULL,
  reviewed_at TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE,
  FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE
);
