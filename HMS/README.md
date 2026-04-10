# Hospital Management System (HMS)

A complete web-based Hospital Management System built with HTML, CSS, JavaScript, PHP, and MySQL.

## Features

- **Dashboard**: Overview of key metrics (total patients, doctors, appointments, revenue)
- **Patient Management**: Add, edit, view, and delete patient records
- **Doctor Management**: Manage doctor profiles, specializations, and availability
- **Appointment Management**: Schedule, view, and manage patient appointments
- **Medical Records**: Maintain detailed medical history and visit notes
- **Billing System**: Create and track patient bills and payments
- **User Authentication**: Secure admin login system
- **Prescription Management**: Track and manage medications prescribed to patients ✨ NEW
- **Lab Tests Management**: Order and track laboratory test results ✨ NEW
- **Emergency Contacts**: Maintain emergency contact information for patients ✨ NEW
- **Hospital Staff Management**: Manage nurses, technicians, and other staff ✨ NEW
- **Room & Bed Allocation**: Track hospital rooms and patient bed assignments ✨ NEW
- **Patient Registration Notifications**: Send SMS/WhatsApp confirmation after patient registration when configured ✨ NEW

## Project Structure

```
HMS/
├── index.html              # Login page
├── dashboard.html          # Main dashboard
├── patients.html           # Patients management page
├── doctors.html            # Doctors management page
├── appointments.html       # Appointments management page
├── medical-records.html    # Medical records page
├── billing.html            # Billing management page
├── prescriptions.html      # Prescriptions management page ✨ NEW
├── lab-tests.html          # Lab tests management page ✨ NEW
├── staff.html              # Staff management page ✨ NEW
├── rooms.html              # Room & bed allocation page ✨ NEW
├── css/
│   └── style.css          # Main stylesheet
├── js/
│   └── script.js          # JavaScript functionality
├── php/
│   ├── config.php         # Database configuration
│   └── api.php            # API endpoints and business logic
├── database.sql           # Database schema and sample data
└── NEW_FEATURES.md        # Documentation of new features ✨ NEW
```

## Database Setup

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)

### Installation Steps

1. **Create Database**:
   - Open phpMyAdmin or MySQL command line
   - Run the SQL commands from `database.sql`
   ```bash
   mysql -u root -p < database.sql
   ```

2. **Configure Database Connection**:
   - Edit `php/config.php`
   - Update database credentials:
     ```php
     define('DB_SERVER', 'localhost');
     define('DB_USERNAME', 'root');
     define('DB_PASSWORD', 'your_password');
     define('DB_NAME', 'hms_db');
     ```

3. **Optional: Configure SMS/WhatsApp Registration Alerts**:
   - In `php/config.php`, set:
     ```php
     define('PATIENT_REGISTRATION_NOTIFY_ENABLED', true);
     define('PATIENT_REGISTRATION_NOTIFY_PROVIDER', 'twilio');
     define('PATIENT_REGISTRATION_NOTIFY_CHANNEL', 'sms'); // sms, whatsapp, both
     define('TWILIO_ACCOUNT_SID', 'your_sid');
     define('TWILIO_AUTH_TOKEN', 'your_token');
     define('TWILIO_SMS_FROM', '+1234567890');
     define('TWILIO_WHATSAPP_FROM', 'whatsapp:+14155238886');
     ```
   - If this is left disabled, patient registration still works normally.

3. **Place Files on Web Server**:
   - Copy all files to your web server directory (e.g., `/var/www/html/HMS` or `C:\xampp\htdocs\HMS`)

4. **Access the Application**:
   - Open browser and navigate to: `http://localhost/HMS/index.html`

## Login Credentials

**Default Admin Login:**
- Username: `admin`
- Password: `admin`

> **Resetting the admin password**
>
> If you need to change the login password later, you can run a simple SQL command
> against the `hms_db` database. Open phpMyAdmin or a MySQL shell and execute:
>
> ```sql
> UPDATE admin
> SET password = MD5('newpassword')
> WHERE username = 'admin';
> ```
>
> Replace `newpassword` with the desired value. Alternatively, rerun the
> `database.sql` script (it resets the password to `admin`) or use the full path
> to `mysql.exe` if you're on Windows and the client is not on your PATH.

> To explicitly reset the password back to the default `admin`, run:
>
> ```sql
> UPDATE admin
> SET password = MD5('admin')
> WHERE username = 'admin';
> ```

## Usage

### 1. Dashboard
- View summary statistics
- Quick overview of system data

### 2. Patients Management
- Add new patient records with personal details
- Edit patient information
- Delete patient records
- Search and filter patients
- Store blood group and medical history

### 3. Doctors Management
- Add doctor profiles with qualifications
- Manage doctor availability
- Track specializations and license numbers
- Update doctor contact information

### 4. Appointments
- Schedule patient appointments
- Select available doctors and time slots
- Track appointment status (Scheduled, Completed, Cancelled, No-show)
- Delete appointments

### 5. Medical Records
- Create and store patient medical history
- Record diagnoses and treatments
- Store prescriptions and notes
- Link records to doctors and patients

### 6. Billing
- Create patient bills
- Track payment status
- Set due dates
- Mark payments as paid

## API Endpoints

All API calls are made to `php/api.php` with action parameters:

### Authentication
- `?action=login` - Login user
- `?action=logout` - Logout user

### Patients
- `?action=get_patients` - Retrieve all patients
- `?action=add_patient` - Add new patient
- `?action=update_patient` - Update patient
- `?action=delete_patient` - Delete patient

### Doctors
- `?action=get_doctors` - Retrieve all doctors
- `?action=add_doctor` - Add new doctor
- `?action=update_doctor` - Update doctor
- `?action=delete_doctor` - Delete doctor

### Appointments
- `?action=get_appointments` - Retrieve all appointments
- `?action=add_appointment` - Schedule appointment
- `?action=update_appointment` - Update appointment
- `?action=delete_appointment` - Delete appointment

### Medical Records
- `?action=get_medical_records` - Retrieve medical records
- `?action=add_medical_record` - Add medical record

### Billing
- `?action=get_billing` - Retrieve all bills
- `?action=add_billing` - Add new bill

### Dashboard
- `?action=get_dashboard_stats` - Get dashboard statistics

## Database Schema

### Tables

**admin** - Admin user accounts
- admin_id, username, password, email, created_at

**doctors** - Doctor information
- doctor_id, first_name, last_name, email, phone, specialization, license_number, availability, created_at

**patients** - Patient information
- patient_id, first_name, last_name, email, phone, date_of_birth, gender, blood_group, address, admission_date

**appointments** - Appointment records
- appointment_id, patient_id, doctor_id, appointment_date, appointment_time, reason, status, created_at

**departments** - Hospital departments
- dept_id, dept_name, dept_head, phone, created_at

**medical_records** - Medical history
- record_id, patient_id, doctor_id, visit_date, diagnosis, treatment, prescription, notes, created_at

**billing** - Billing information
- bill_id, patient_id, appointment_id, amount, service_type, payment_status, due_date, paid_date, created_at

## Security Features

- Password hashing (MD5 - consider upgrading to bcrypt in production)
- SQL Prepared statements to prevent SQL injection
- Session management for authentication
- Input validation and sanitization
- CSRF protection ready

## Future Enhancements

- Two-factor authentication
- Role-based access control (Admin, Doctor, Patient, Receptionist)
- Email notifications
- Advanced reporting and analytics
- Prescription printing
- Integration with payment gateways
- Mobile application
- Real-time appointment status updates
- Document upload capabilities

## Browser Compatibility

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

## Support

For issues or feature requests, please contact the development team.

## License

This project is licensed under the MIT License.
