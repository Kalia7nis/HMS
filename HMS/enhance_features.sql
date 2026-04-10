-- Enhanced Hospital Management System - Advanced Features
-- Add roles and audit logging

USE hms_db;

-- 1. Add user_role column to admin table (if not exists)
ALTER TABLE admin ADD COLUMN IF NOT EXISTS user_role ENUM('Admin', 'Doctor', 'Nurse', 'Receptionist') DEFAULT 'Admin';
ALTER TABLE admin ADD COLUMN IF NOT EXISTS is_active BOOLEAN DEFAULT TRUE;

-- 2. Create Audit Logs Table
CREATE TABLE IF NOT EXISTS audit_logs (
    log_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(50),
    table_name VARCHAR(50),
    record_id INT,
    old_values JSON,
    new_values JSON,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES admin(admin_id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_timestamp (timestamp),
    INDEX idx_table_name (table_name)
);

-- 3. Create Staff Shifts Table
CREATE TABLE IF NOT EXISTS staff_shifts (
    shift_id INT PRIMARY KEY AUTO_INCREMENT,
    staff_id INT NOT NULL,
    shift_name VARCHAR(50),
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    shift_date DATE NOT NULL,
    is_assigned BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (staff_id) REFERENCES hospital_staff(staff_id) ON DELETE CASCADE,
    INDEX idx_staff_id (staff_id),
    INDEX idx_shift_date (shift_date)
);

-- 4. Create Export Jobs Table for async exports
CREATE TABLE IF NOT EXISTS export_jobs (
    job_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    export_type VARCHAR(50),
    table_name VARCHAR(50),
    file_path VARCHAR(255),
    status ENUM('Pending', 'Processing', 'Completed', 'Failed') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    completed_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES admin(admin_id) ON DELETE SET NULL,
    INDEX idx_status (status)
);

-- 5. Create User Permissions Table
CREATE TABLE IF NOT EXISTS user_permissions (
    permission_id INT PRIMARY KEY AUTO_INCREMENT,
    user_role VARCHAR(50),
    module VARCHAR(50),
    can_create BOOLEAN DEFAULT FALSE,
    can_read BOOLEAN DEFAULT TRUE,
    can_update BOOLEAN DEFAULT FALSE,
    can_delete BOOLEAN DEFAULT FALSE,
    UNIQUE KEY unique_role_module (user_role, module)
);

-- 6. Insert default permissions
INSERT IGNORE INTO user_permissions (user_role, module, can_create, can_read, can_update, can_delete) VALUES
('Admin', 'Patients', TRUE, TRUE, TRUE, TRUE),
('Admin', 'Doctors', TRUE, TRUE, TRUE, TRUE),
('Admin', 'Appointments', TRUE, TRUE, TRUE, TRUE),
('Admin', 'Staff', TRUE, TRUE, TRUE, TRUE),
('Doctor', 'Patients', FALSE, TRUE, FALSE, FALSE),
('Doctor', 'Appointments', TRUE, TRUE, TRUE, FALSE),
('Doctor', 'Prescriptions', TRUE, TRUE, TRUE, FALSE),
('Nurse', 'Patients', FALSE, TRUE, TRUE, FALSE),
('Nurse', 'Appointments', FALSE, TRUE, FALSE, FALSE),
('Receptionist', 'Appointments', TRUE, TRUE, TRUE, FALSE),
('Receptionist', 'Patients', FALSE, TRUE, FALSE, FALSE);

-- 7. Add pagination support (indexes for performance)
ALTER TABLE patients ADD INDEX idx_created_at (admission_date);
ALTER TABLE appointments ADD INDEX idx_appointment_date (appointment_date);
ALTER TABLE medical_records ADD INDEX idx_visit_date (visit_date);
ALTER TABLE prescriptions ADD INDEX idx_issue_date (issue_date);
ALTER TABLE lab_tests ADD INDEX idx_order_date (order_date);

-- 8. Update admin user with role
UPDATE admin SET user_role = 'Admin', is_active = TRUE WHERE username = 'admin';
