-- Hospital Management System Database
-- Create Database
CREATE DATABASE IF NOT EXISTS hms_db;
USE hms_db;

-- Admin Table
CREATE TABLE IF NOT EXISTS admin (
    admin_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Doctors Table
CREATE TABLE IF NOT EXISTS doctors (
    doctor_id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15) NOT NULL,
    specialization VARCHAR(100) NOT NULL,
    license_number VARCHAR(50) UNIQUE NOT NULL,
    availability VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Patients Table
CREATE TABLE IF NOT EXISTS patients (
    patient_id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15) NOT NULL,
    date_of_birth DATE NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    blood_group VARCHAR(5),
    address TEXT,
    admission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Appointments Table
CREATE TABLE IF NOT EXISTS appointments (
    appointment_id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    reason TEXT,
    status ENUM('Scheduled', 'Completed', 'Cancelled', 'No-show') DEFAULT 'Scheduled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(doctor_id) ON DELETE CASCADE
);

-- Departments Table
CREATE TABLE IF NOT EXISTS departments (
    dept_id INT PRIMARY KEY AUTO_INCREMENT,
    dept_name VARCHAR(100) NOT NULL,
    dept_head VARCHAR(100),
    phone VARCHAR(15),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Medical Records Table
CREATE TABLE IF NOT EXISTS medical_records (
    record_id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    visit_date DATE NOT NULL,
    diagnosis TEXT,
    treatment TEXT,
    prescription TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(doctor_id) ON DELETE CASCADE
);

-- Billing Table
CREATE TABLE IF NOT EXISTS billing (
    bill_id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    appointment_id INT,
    amount DECIMAL(10, 2) NOT NULL,
    service_type VARCHAR(100),
    payment_status ENUM('Pending', 'Paid', 'Overdue') DEFAULT 'Pending',
    due_date DATE,
    paid_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id) ON DELETE CASCADE,
    FOREIGN KEY (appointment_id) REFERENCES appointments(appointment_id) ON DELETE SET NULL
);

-- Emergency Contacts Table
CREATE TABLE IF NOT EXISTS emergency_contacts (
    contact_id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    contact_name VARCHAR(100) NOT NULL,
    relationship VARCHAR(50) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    email VARCHAR(100),
    address TEXT,
    is_primary BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id) ON DELETE CASCADE
);

-- Prescriptions Table
CREATE TABLE IF NOT EXISTS prescriptions (
    prescription_id INT PRIMARY KEY AUTO_INCREMENT,
    medical_record_id INT NOT NULL,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    medication_name VARCHAR(255) NOT NULL,
    dosage VARCHAR(50) NOT NULL,
    frequency VARCHAR(100) NOT NULL,
    duration VARCHAR(50) NOT NULL,
    instructions TEXT,
    issue_date DATE NOT NULL,
    expiry_date DATE,
    status ENUM('Active', 'Completed', 'Expired', 'Cancelled') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (medical_record_id) REFERENCES medical_records(record_id) ON DELETE CASCADE,
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(doctor_id) ON DELETE CASCADE
);

-- Lab Tests Table
CREATE TABLE IF NOT EXISTS lab_tests (
    test_id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    test_name VARCHAR(255) NOT NULL,
    test_type VARCHAR(100) NOT NULL,
    order_date DATE NOT NULL,
    sample_collected_date DATE,
    result_date DATE,
    status ENUM('Pending', 'In Progress', 'Completed', 'Cancelled') DEFAULT 'Pending',
    result_value VARCHAR(255),
    reference_range VARCHAR(255),
    result_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(doctor_id) ON DELETE CASCADE
);

-- Hospital Staff Table
CREATE TABLE IF NOT EXISTS hospital_staff (
    staff_id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15) NOT NULL,
    staff_type ENUM('Nurse', 'Technician', 'Receptionist', 'Admin Staff', 'Other') NOT NULL,
    department_id INT,
    shift_timings VARCHAR(100),
    availability VARCHAR(20) DEFAULT 'Available',
    hire_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(dept_id) ON DELETE SET NULL
);

-- Rooms/Beds Table
CREATE TABLE IF NOT EXISTS hospital_rooms (
    room_id INT PRIMARY KEY AUTO_INCREMENT,
    room_number VARCHAR(50) UNIQUE NOT NULL,
    floor_number INT NOT NULL,
    department_id INT,
    room_type ENUM('General', 'ICU', 'Isolation', 'Operation Theater') NOT NULL,
    bed_count INT NOT NULL,
    occupied_beds INT DEFAULT 0,
    status ENUM('Available', 'Partially Occupied', 'Full', 'Maintenance') DEFAULT 'Available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(dept_id) ON DELETE SET NULL
);

-- Room Allocations Table
CREATE TABLE IF NOT EXISTS room_allocations (
    allocation_id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    room_id INT NOT NULL,
    bed_number INT,
    admission_date DATETIME NOT NULL,
    discharge_date DATETIME,
    status ENUM('Active', 'Discharged', 'Transferred') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id) ON DELETE CASCADE,
    FOREIGN KEY (room_id) REFERENCES hospital_rooms(room_id) ON DELETE CASCADE
);

-- Sample Data
-- Insert a default administrator account. When re-importing the SQL file
-- MySQL will complain about a duplicate key if the row already exists.
-- To avoid that error you can either drop the database before re-importing
-- or use `INSERT IGNORE` (as shown) which skips the row if the username
-- already exists. Alternately you can use `REPLACE` or handle the row manually.
INSERT IGNORE INTO admin (username, password, email) VALUES 
('admin', '5f4dcc3b5aa765d61d8327deb882cf99', 'admin@hms.com');

-- If you need to reset the admin password at any time, run the following SQL
-- (replace 'newpassword' with the desired password):
--
-- UPDATE admin
-- SET password = MD5('newpassword')
-- WHERE username = 'admin';

INSERT INTO doctors (first_name, last_name, email, phone, specialization, license_number, availability) VALUES 
('John', 'Smith', 'john@hms.com', '1234567890', 'Cardiology', 'DOC001', 'Available'),
('Sarah', 'Johnson', 'sarah@hms.com', '9876543210', 'Neurology', 'DOC002', 'Available'),
('Michael', 'Williams', 'michael@hms.com', '5555555555', 'Orthopedics', 'DOC003', 'Available');

INSERT INTO departments (dept_name, dept_head, phone) VALUES 
('Cardiology', 'Dr. John Smith', '1234567890'),
('Neurology', 'Dr. Sarah Johnson', '9876543210'),
('Orthopedics', 'Dr. Michael Williams', '5555555555');

-- Sample Patients (needed for related records)
INSERT INTO patients (first_name, last_name, email, phone, date_of_birth, gender, blood_group, address) VALUES 
('Alice', 'Brown', 'alice@hms.com', '5554444444', '1985-06-12', 'Female', 'O+', '123 Main St'),
('Bob', 'Green', 'bob@hms.com', '5555555555', '1978-09-23', 'Male', 'A-', '456 Elm St');

-- Sample Medical Records (referenced by prescriptions)
INSERT INTO medical_records (patient_id, doctor_id, visit_date, diagnosis, treatment, prescription, notes) VALUES 
(1, 1, '2024-02-10', 'Flu', 'Bed rest', 'Aspirin', 'Follow up in one week');

-- Sample Emergency Contacts
INSERT INTO emergency_contacts (patient_id, contact_name, relationship, phone, email, is_primary) VALUES 
(1, 'Jane Doe', 'Spouse', '5551234567', 'jane@email.com', TRUE),
(2, 'Robert Brown', 'Son', '5559876543', 'robert@email.com', TRUE);

-- Sample Hospital Staff
INSERT INTO hospital_staff (first_name, last_name, email, phone, staff_type, department_id, shift_timings, hire_date) VALUES 
('Emily', 'Davis', 'emily@hms.com', '5551111111', 'Nurse', 1, 'Morning 6AM-2PM', '2024-01-15'),
('James', 'Miller', 'james@hms.com', '5552222222', 'Technician', 2, 'Evening 2PM-10PM', '2024-02-01'),
('Lisa', 'Anderson', 'lisa@hms.com', '5553333333', 'Receptionist', NULL, 'Morning 8AM-4PM', '2024-01-10');

-- Sample Hospital Rooms
INSERT INTO hospital_rooms (room_number, floor_number, department_id, room_type, bed_count, occupied_beds, status) VALUES 
('101', 1, 1, 'General', 2, 1, 'Partially Occupied'),
('202', 2, 2, 'ICU', 1, 0, 'Available'),
('303', 3, 3, 'General', 3, 2, 'Partially Occupied'),
('401', 4, 1, 'Operation Theater', 1, 0, 'Available');

-- Sample Lab Tests
INSERT INTO lab_tests (patient_id, doctor_id, test_name, test_type, order_date, status) VALUES 
(1, 1, 'Blood Test', 'Hematology', '2024-02-10', 'Completed'),
(2, 2, 'CT Scan', 'Imaging', '2024-02-11', 'In Progress');

-- Sample Prescriptions (assuming medical records exist)
INSERT INTO prescriptions (medical_record_id, patient_id, doctor_id, medication_name, dosage, frequency, duration, status, issue_date) VALUES 
(1, 1, 1, 'Aspirin', '100mg', 'Twice daily', '7 days', 'Active', '2024-02-10');

USE hms_db;
UPDATE admin
SET password = MD5('newpassword')
WHERE username = 'admin';
SELECT username, email FROM admin WHERE username='admin';

USE hms_db;
INSERT IGNORE INTO admin (username, password, email)
VALUES ('admin', '5f4dcc3b5aa765d61d8327deb882cf99', 'admin@hms.com');
SELECT * FROM admin LIMIT 10;
