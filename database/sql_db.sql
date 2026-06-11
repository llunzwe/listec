-- ==========================================
-- LISTEC Student Registration Database Schema (v4 - WITH FACULTIES)
-- Limpopo Institute of Science & Technology
-- ==========================================
--
-- This version includes the 'faculties' table and links programs to faculties.
-- All data is stored in the database; PHP pages will read from here.
--
-- ==========================================

CREATE DATABASE IF NOT EXISTS listec_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE listec_db;

-- ==========================================
-- TABLE: faculties
-- ==========================================
CREATE TABLE IF NOT EXISTS faculties (
                                         id INT AUTO_INCREMENT PRIMARY KEY,
                                         name VARCHAR(255) NOT NULL UNIQUE,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    image VARCHAR(255),
    reverse_order TINYINT(1) DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_active (is_active)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- TABLE: programs (modified to include faculty_id)
-- ==========================================
CREATE TABLE IF NOT EXISTS programs (
                                        id INT AUTO_INCREMENT PRIMARY KEY,
                                        program_name VARCHAR(255) NOT NULL UNIQUE,
    program_code VARCHAR(50) DEFAULT NULL,
    department VARCHAR(100) DEFAULT NULL,
    duration_months INT DEFAULT 12,
    description TEXT DEFAULT NULL,
    faculty_id INT DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (faculty_id) REFERENCES faculties(id) ON DELETE SET NULL,
    INDEX idx_active (is_active),
    INDEX idx_faculty (faculty_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- TABLE: students (no change)
-- ==========================================
CREATE TABLE IF NOT EXISTS students (
                                        id INT AUTO_INCREMENT PRIMARY KEY,
                                        first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    gender ENUM('Male','Female','Other') NOT NULL,
    marital_status ENUM('Single','Married','Divorced','Widowed') NOT NULL,
    ethnic_group VARCHAR(100) DEFAULT NULL,
    home_language VARCHAR(100) DEFAULT NULL,
    id_number VARCHAR(20) NOT NULL UNIQUE,
    dob DATE NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    phone VARCHAR(50) NOT NULL,
    guardian_name VARCHAR(255) DEFAULT NULL,
    guardian_phone VARCHAR(50) DEFAULT NULL,
    address TEXT DEFAULT NULL,
    city VARCHAR(100) DEFAULT NULL,
    province VARCHAR(100) DEFAULT NULL,
    postal_code VARCHAR(20) DEFAULT NULL,
    program_id INT NOT NULL,
    study_mode ENUM('Full Time','Part Time','Online') NOT NULL,
    citizenship ENUM('South African','International') NOT NULL,
    accommodation ENUM('Yes','No') NOT NULL DEFAULT 'No',
    student_number VARCHAR(20) DEFAULT NULL UNIQUE,
    status ENUM('Pending','Active','Suspended','Graduated','Withdrawn') NOT NULL DEFAULT 'Pending',
    enrollment_date DATE DEFAULT NULL,
    popi_agreement TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (program_id) REFERENCES programs(id) ON DELETE RESTRICT,
    INDEX idx_program (program_id),
    INDEX idx_status (status)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- TABLE: student_documents (no change)
-- ==========================================
CREATE TABLE IF NOT EXISTS student_documents (
                                                 id INT AUTO_INCREMENT PRIMARY KEY,
                                                 student_id INT NOT NULL,
                                                 file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size INT DEFAULT NULL,
    file_type VARCHAR(100) DEFAULT NULL,
    document_category ENUM('ID','Matric','Transcript','Photo','Other') DEFAULT 'Other',
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    INDEX idx_student_id (student_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- TABLE: users (no change)
-- ==========================================
CREATE TABLE IF NOT EXISTS users (
                                     id INT AUTO_INCREMENT PRIMARY KEY,
                                     username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    role ENUM('Admin','Registrar','Finance','Lecturer') NOT NULL DEFAULT 'Registrar',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    last_login DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- TABLE: email_log (no change)
-- ==========================================
CREATE TABLE IF NOT EXISTS email_log (
                                         id INT AUTO_INCREMENT PRIMARY KEY,
                                         recipient_email VARCHAR(255) NOT NULL,
    recipient_name VARCHAR(255) DEFAULT NULL,
    subject VARCHAR(255) NOT NULL,
    template VARCHAR(100) DEFAULT NULL,
    status ENUM('Sent','Failed','Pending') NOT NULL DEFAULT 'Pending',
    error_message TEXT DEFAULT NULL,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_recipient (recipient_email)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- TABLE: email_settings (no change)
-- ==========================================
CREATE TABLE IF NOT EXISTS email_settings (
                                              id INT AUTO_INCREMENT PRIMARY KEY,
                                              smtp_host VARCHAR(255) DEFAULT 'localhost',
    smtp_port INT DEFAULT 587,
    smtp_username VARCHAR(255) DEFAULT NULL,
    smtp_password VARCHAR(255) DEFAULT NULL,
    smtp_encryption ENUM('tls','ssl','none') DEFAULT 'tls',
    from_email VARCHAR(255) DEFAULT 'noreply@listec.co.za',
    from_name VARCHAR(255) DEFAULT 'LISTEC Admissions',
    reply_to_email VARCHAR(255) DEFAULT 'info@listec.co.za',
    reply_to_name VARCHAR(255) DEFAULT 'LISTEC Support',
    use_smtp TINYINT(1) NOT NULL DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- SEED DATA
-- ==========================================

-- Default email settings
INSERT INTO email_settings (smtp_host, smtp_port, smtp_username, smtp_password, smtp_encryption, from_email, from_name, reply_to_email, reply_to_name, use_smtp)
VALUES ('localhost', 587, NULL, NULL, 'tls', 'noreply@listec.co.za', 'LISTEC Admissions', 'info@listec.co.za', 'LISTEC Support', 0)
    ON DUPLICATE KEY UPDATE id=id;

-- ==========================================
-- FACULTIES (Dynamic data for faculty pages)
-- ==========================================
INSERT INTO faculties (name, slug, description, image, reverse_order) VALUES
                                                                          ('Economic & Management Sciences', 'economic-management-sciences', 'Develop practical business, finance, and leadership skills for today’s competitive economy.', 'assets/images/DSC_5285.jpg', 0),
                                                                          ('Engineering Sciences', 'engineering-sciences', 'Prepare for innovation-driven careers through practical engineering education.', 'assets/images/WhatsApp-Image-2024-10-09-at-13.02.43_fb2f491d.jpg', 1),
                                                                          ('Health Sciences', 'health-sciences', 'Train for impactful careers in healthcare, wellness, and medical support services.', 'assets/images/DSC_1755.jpg', 0),
                                                                          ('Social Sciences', 'social-sciences', 'Explore human behaviour, communication, and social development systems.', 'assets/images/DSC_5453.jpg', 1),
                                                                          ('Information Technology', 'information-technology', 'Build digital, networking, software, and computer literacy skills for the tech industry.', 'assets/images/WhatsApp-Image-2024-10-09-at-13.02.43_fb2f491d.jpg', 0),
                                                                          ('Somatology', 'somatology', 'Develop professional beauty, haircare, wellness, and personal care skills.', 'assets/images/beauty.jpg', 0)
    ON DUPLICATE KEY UPDATE id=id;

-- ==========================================
-- PROGRAMS (Linked to faculties)
-- ==========================================
INSERT INTO programs (program_name, program_code, department, duration_months, description, faculty_id) VALUES
                                                                                                            ('Business Management', 'BUS-MGMT-01', 'Business', 36, 'Gain strategic leadership, entrepreneurship, and operational management skills.', 1),
                                                                                                            ('Financial Accounting', 'FIN-ACC-01', 'Finance', 36, 'Learn financial reporting, auditing, taxation, and accounting systems.', 1),
                                                                                                            ('Human Resource Management', 'HR-MGMT-01', 'HR', 36, 'Build expertise in recruitment, labour relations, and employee development.', 1),
                                                                                                            ('Civil Engineering', 'CIV-ENG-01', 'Engineering', 36, 'Infrastructure development, construction methods and structures.', 2),
                                                                                                            ('Electrical Engineering', 'ELE-ENG-01', 'Engineering', 36, 'Power systems, electronics and automation.', 2),
                                                                                                            ('Mechanical Engineering', 'MEC-ENG-01', 'Engineering', 36, 'Machines, manufacturing and design systems.', 2),
                                                                                                            ('Health Promotion Officer', 'HEP-OFF-01', 'Health', 24, 'Health promotion, disease prevention, and community wellness.', 3),
                                                                                                            ('Occupational Health & Safety', 'OHS-01', 'Health', 24, 'Workplace safety, risk management, and health compliance.', 3),
                                                                                                            ('Early Childhood Development', 'ECD-01', 'Social', 24, 'Child development, early learning, and caregiving.', 4),
                                                                                                            ('Paralegal', 'PARA-01', 'Social', 24, 'Legal support, paralegal procedures, and human rights.', 4),
                                                                                                            ('Information Technology', 'IT-01', 'IT', 36, 'Software development, networking, and systems administration.', 5),
                                                                                                            ('Cyber Security', 'CYB-01', 'IT', 36, 'Network security, ethical hacking, and data protection.', 5),
                                                                                                            ('Beauty Therapy', 'BEAUTY-01', 'Somatology', 24, 'Facial treatments, skincare, body therapies, and professional beauty techniques.', 6),
                                                                                                            ('Hairdressing', 'HAIR-01', 'Somatology', 24, 'Cutting, styling, colouring, and salon management.', 6),
                                                                                                            ('Bookkeeper L5', 'BK-L5-18', 'Business', 18, 'Bookkeeping, financial records, and accounting support.', 1),
                                                                                                            ('Computer Technician L5', 'CT-L5-13', 'Technology', 24, 'Computer hardware, software installation, and troubleshooting.', 5)
    ON DUPLICATE KEY UPDATE id=id;

-- ==========================================
-- DEFAULT ADMIN USER (Password: listec_admin_2026)
-- ==========================================
INSERT INTO users (username, email, password_hash, full_name, role) VALUES
    ('admin', 'admin@listec.co.za', '$2b$10$lP/0zlGYYhZX7hA4msxaxuXrGnmTfHY8wLGFRly2ZPlTQd5vZq9IC', 'System Administrator', 'Admin')
    ON DUPLICATE KEY UPDATE password_hash='$2b$10$lP/0zlGYYhZX7hA4msxaxuXrGnmTfHY8wLGFRly2ZPlTQd5vZq9IC';

-- ==========================================
-- SAMPLE STUDENTS (for testing)
-- ==========================================
INSERT INTO students (first_name, last_name, gender, marital_status, ethnic_group, home_language, id_number, dob, email, phone, guardian_name, guardian_phone, address, city, province, postal_code, program_id, study_mode, citizenship, accommodation, popi_agreement, student_number, status, enrollment_date) VALUES
                                                                                                                                                                                                                                                                                                                      ('Thabo', 'Mokwena', 'Male', 'Single', 'Black African', 'Sepedi', '9901015800081', '1999-01-01', 'thabo.mokwena@email.co.za', '0712345678', 'Mr. Mokwena', '0723456789', '123 Main Street', 'Polokwane', 'Limpopo', '0699', 1, 'Full Time', 'South African', 'No', 1, 'LISTEC-2026-0001', 'Active', '2026-01-15'),
                                                                                                                                                                                                                                                                                                                      ('Lerato', 'Mabunda', 'Female', 'Single', 'Black African', 'Xitsonga', '0002155800082', '2000-02-15', 'lerato.mabunda@email.co.za', '0734567890', 'Mrs. Mabunda', '0745678901', '45 Grobler Street', 'Polokwane', 'Limpopo', '0700', 11, 'Full Time', 'South African', 'Yes', 1, 'LISTEC-2026-0002', 'Active', '2026-01-15'),
                                                                                                                                                                                                                                                                                                                      ('John', 'Smith', 'Male', 'Married', 'White', 'English', '8506305800083', '1985-06-30', 'john.smith@email.co.za', '0821234567', NULL, NULL, '78 Hans van Rensburg', 'Polokwane', 'Limpopo', '0699', 4, 'Part Time', 'South African', 'No', 1, 'LISTEC-2026-0003', 'Active', '2026-02-01'),
                                                                                                                                                                                                                                                                                                                      ('Precious', 'Ndlovu', 'Female', 'Single', 'Black African', 'Tshivenda', '0108105800084', '2001-08-10', 'precious.ndlovu@email.co.za', '0767890123', 'Mr. Ndlovu', '0778901234', '12 Palm Centre', 'Polokwane', 'Limpopo', '0699', 7, 'Full Time', 'South African', 'Yes', 1, 'LISTEC-2026-0004', 'Pending', NULL),
                                                                                                                                                                                                                                                                                                                      ('Michael', 'Johnson', 'Male', 'Single', 'Coloured', 'English', '9204155800085', '1992-04-15', 'michael.j@email.co.za', '0812345678', NULL, NULL, '25 Market Street', 'Johannesburg', 'Gauteng', '2000', 2, 'Online', 'South African', 'No', 1, 'LISTEC-2026-0005', 'Active', '2026-01-20')
    ON DUPLICATE KEY UPDATE id=id;

-- ==========================================
-- FINAL COMMANDS
-- ==========================================
ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY '016510';
FLUSH PRIVILEGES;