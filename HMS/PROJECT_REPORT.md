# Hospital Management System Project Report

## 1. Project Overview

The Hospital Management System (HMS) is a web-based application designed to manage core hospital operations from a single admin interface. The project supports patient records, doctor management, appointments, billing, medical records, prescriptions, lab tests, room allocation, staff management, audit features, and notification workflows.

The system is built as a lightweight PHP and MySQL application with HTML, CSS, and JavaScript on the frontend. It is intended for local deployment on environments such as XAMPP and can be adapted for shared hosting or standard Apache/PHP servers.

## 2. Project Objectives

The main objectives of this project are:

- centralize hospital administration workflows
- reduce manual record handling
- improve tracking of patients, appointments, billing, and staff
- provide quick operational visibility through the dashboard
- support patient communication through SMS and email notifications
- maintain a simple deployment model for local hospital/admin use

## 3. Technology Stack

Frontend:
- HTML5
- CSS3
- JavaScript
- Font Awesome

Backend:
- PHP

Database:
- MySQL

Deployment Environment:
- XAMPP / Apache
- phpMyAdmin or MySQL CLI for database setup

## 4. Project Structure

Main files and folders:

- [`index.html`](/c:/Users/dhrub/HMS/index.html): login page
- [`dashboard.html`](/c:/Users/dhrub/HMS/dashboard.html): dashboard and control center
- [`patients.html`](/c:/Users/dhrub/HMS/patients.html): patient management
- [`doctors.html`](/c:/Users/dhrub/HMS/doctors.html): doctor management
- [`appointments.html`](/c:/Users/dhrub/HMS/appointments.html): appointment management
- [`billing.html`](/c:/Users/dhrub/HMS/billing.html): billing management
- [`medical-records.html`](/c:/Users/dhrub/HMS/medical-records.html): patient medical records
- [`prescriptions.html`](/c:/Users/dhrub/HMS/prescriptions.html): prescription management
- [`lab-tests.html`](/c:/Users/dhrub/HMS/lab-tests.html): lab test management
- [`rooms.html`](/c:/Users/dhrub/HMS/rooms.html): room and bed allocation
- [`staff.html`](/c:/Users/dhrub/HMS/staff.html): staff management
- [`staff-shifts.html`](/c:/Users/dhrub/HMS/staff-shifts.html): staff shift related page
- [`admin-panel.html`](/c:/Users/dhrub/HMS/admin-panel.html): admin settings and notification configuration
- [`audit-logs.html`](/c:/Users/dhrub/HMS/audit-logs.html): audit and activity logs
- [`css/style.css`](/c:/Users/dhrub/HMS/css/style.css): shared application styles
- [`js/script.js`](/c:/Users/dhrub/HMS/js/script.js): shared frontend logic
- [`php/config.php`](/c:/Users/dhrub/HMS/php/config.php): DB config and utility/notification logic
- [`php/api.php`](/c:/Users/dhrub/HMS/php/api.php): backend API and business logic
- [`database.sql`](/c:/Users/dhrub/HMS/database.sql): main schema and initial data

## 5. Functional Modules

### 5.1 Authentication

The application includes an admin login system with backend session handling. It protects administrative functions and routes users into the system after authentication.

Main functions:
- admin login
- logout
- session-based access handling

### 5.2 Dashboard

The dashboard provides a summary of operational metrics and acts as a navigation hub for the rest of the system.

Main functions:
- patient, doctor, appointment, and revenue statistics
- control center shortcuts
- quick access to core modules

### 5.3 Patient Management

The patient module stores demographic and medical-identification details.

Main functions:
- add patient
- edit patient
- delete patient
- search and filter patients
- store blood group, admission details, and medical history-related information

### 5.4 Doctor Management

The doctor module manages doctors and their professional information.

Main functions:
- add doctor
- edit doctor
- delete doctor
- track specialization
- store license number and availability

### 5.5 Appointment Management

The appointment module supports booking and tracking patient visits.

Main functions:
- create appointment
- assign patient and doctor
- set date, time, and reason
- manage status such as Scheduled, Completed, Cancelled, and No-show

### 5.6 Medical Records

The medical records module stores clinical records connected to patients and doctors.

Main functions:
- create medical record
- store diagnosis and treatment
- add notes and prescription text
- link records to patients and doctors

### 5.7 Billing

The billing module handles bill generation and payment tracking.

Main functions:
- create bill
- assign patient
- optionally link to appointment
- define amount, service type, due date, and payment status
- mark bills as paid

### 5.8 Prescriptions

The prescriptions module supports medicine and dosage tracking.

Main functions:
- create prescription entries
- link prescriptions to patient/doctor context
- store medicine, dosage, instructions, and duration details

### 5.9 Lab Tests

The lab test module supports test orders and result tracking.

Main functions:
- create lab test orders
- track status
- record test result details

### 5.10 Rooms and Beds

This module manages patient allocation to rooms/beds.

Main functions:
- room creation
- bed count management
- room type management
- allocation and occupancy tracking

### 5.11 Staff Management

The staff module manages nurses, technicians, receptionists, and admin staff.

Main functions:
- add staff member
- edit staff member
- delete staff member
- assign department
- manage shift timings
- manage availability such as Available, On Leave, and Off Duty

### 5.12 Admin Panel and Audit

The admin area contains notification settings and operational controls. Audit-related views are present for activity visibility.

Main functions:
- notification settings
- SMS/email sender configuration
- test email support
- audit log viewing

## 6. Notification System

The project supports patient notifications in multiple channels.

Implemented channels:
- SMS
- email

Notification coverage includes:
- patient registration
- patient updates
- patient event notifications
- status-related updates in supported workflows

Email support includes:
- sender email configuration
- sender name configuration
- SMTP host
- SMTP port
- encryption type
- SMTP username
- SMTP password or app password
- test email action from the admin panel

## 7. Database Design

Core tables included in the project:

- `admin`
- `patients`
- `doctors`
- `appointments`
- `departments`
- `medical_records`
- `billing`
- `prescriptions`
- `lab_tests`
- `hospital_staff`
- room-related tables from the provided schema

The database uses relational links between major operational entities such as:
- patients to appointments
- doctors to appointments
- patients to medical records
- patients to billing
- appointments to billing
- departments to staff

## 8. API and Backend Logic

The backend is organized around `action`-based API requests handled through [`php/api.php`](/c:/Users/dhrub/HMS/php/api.php).

Examples of backend responsibilities:
- CRUD operations for major modules
- form data validation
- JSON response generation
- notification triggering
- billing status updates
- session/login handling

Shared utilities live in [`php/config.php`](/c:/Users/dhrub/HMS/php/config.php), including:
- database connection
- sanitization helpers
- logging/utility helpers
- SMS/email notification support

## 9. UI and Frontend Behavior

The frontend is built as module-specific pages with shared CSS and shared JavaScript utilities.

UI features include:
- form-based CRUD workflows
- search and filters
- modal-based add/edit actions
- dark mode support
- status badges
- responsive layouts

## 10. Major Improvements and Fixes Completed

Recent project work includes the following practical improvements:

### 10.1 Billing Fixes

- fixed billing submission failures
- handled empty appointment references correctly
- improved frontend form submission handling
- improved server-side validation and error reporting
- converted appointment selection to a dropdown of scheduled appointments
- fixed mark-as-paid JSON error handling

### 10.2 Notification Improvements

- added email notifications alongside SMS
- added SMTP-based email configuration
- added admin-panel test email support
- fixed patient add/update email notification flow
- improved user-facing notification result messages

### 10.3 Dashboard Improvements

- improved control center usefulness
- compacted oversized dashboard sections
- improved dark mode contrast

### 10.4 Dark Mode Fixes

- fixed low-contrast text in dark mode
- improved badge/status visibility in dark mode
- improved readability across shared modules

### 10.5 Staff Module Fixes

- fixed broken API usage caused by inconsistent table references
- standardized staff operations on `hospital_staff`
- added department loading from the database
- fixed staff add/edit/delete flows
- fixed staff page action conflicts with legacy shared JavaScript
- compacted the staff summary display

## 11. Deployment and Setup Notes

The project is intended to run in a local XAMPP environment.

Typical deployment path:
- `C:\xampp\htdocs\HMS`

Setup steps:
1. import [`database.sql`](/c:/Users/dhrub/HMS/database.sql) into MySQL
2. configure database credentials in [`php/config.php`](/c:/Users/dhrub/HMS/php/config.php)
3. place the project under Apache document root
4. access the app through `http://localhost/HMS/index.html`

Optional configuration:
- SMTP for email notifications
- SMS provider configuration where applicable

## 12. Strengths of the Project

- covers multiple hospital workflows in one system
- simple technology stack and easy local deployment
- clear modular page structure
- practical admin-oriented interface
- notification support across SMS and email
- supports operational data tracking beyond basic CRUD

## 13. Limitations

Current limitations that may be improved later:

- single-admin style architecture rather than multi-role access control
- action-based PHP API in one main file can become harder to maintain as scope grows
- some pages still rely on inline page scripts
- notification delivery depends on correct external SMTP/SMS configuration
- audit/logging depends on database schema consistency

## 14. Future Enhancement Suggestions

Recommended next improvements:

- role-based access control for admin, receptionist, doctor, and billing staff
- stronger reporting and analytics
- printable invoices and discharge summaries
- export to PDF/Excel
- patient portal access
- doctor-side portal
- calendar-style appointment views
- inventory/pharmacy management
- stronger validation and test coverage
- modularize backend API into separate files/controllers

## 15. Conclusion

The Hospital Management System project delivers a broad set of hospital administration features in a simple deployable web application. It supports essential clinical and administrative workflows such as patient registration, doctor management, appointments, medical records, billing, staff management, room allocation, and notifications.

The recent work on the project focused on making the application more reliable in practical use, especially in billing, staff management, notification delivery, dashboard usability, and dark mode readability. As a result, the system is better aligned with real operational usage and is in a stronger state for local deployment and demonstration.
