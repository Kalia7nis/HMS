<?php
include '../php/config.php';

ob_start();
header('Content-Type: application/json');

$action = isset($_GET['action']) ? sanitize_input($_GET['action']) : '';

switch($action) {
    case 'login':
        login();
        break;
    case 'logout':
        logout();
        break;
    case 'get_doctors':
        get_doctors();
        break;
    case 'get_patients':
        get_patients();
        break;
    case 'get_departments':
        get_departments();
        break;
    case 'add_appointment':
        add_appointment();
        break;
    case 'get_appointments':
        get_appointments();
        break;
    case 'get_appointment':
        getAppointment();
        break;
    case 'update_appointment':
        update_appointment();
        break;
    case 'delete_appointment':
        delete_appointment();
        break;
    case 'add_patient':
        add_patient();
        break;
    case 'update_patient':
        update_patient();
        break;
    case 'delete_patient':
        delete_patient();
        break;
    case 'add_doctor':
        add_doctor();
        break;
    case 'update_doctor':
        update_doctor();
        break;
    case 'delete_doctor':
        delete_doctor();
        break;
    case 'add_medical_record':
        add_medical_record();
        break;
    case 'get_medical_records':
        get_medical_records();
        break;
    case 'get_medical_record':
        getMedicalRecord();
        break;
    case 'update_medical_record':
        updateMedicalRecord();
        break;
    case 'get_billing':
        get_billing();
        break;
    case 'add_billing':
        add_billing();
        break;
    case 'get_dashboard_stats':
        get_dashboard_stats();
        break;
    case 'add_emergency_contact':
        add_emergency_contact();
        break;
    case 'get_emergency_contacts':
        get_emergency_contacts();
        break;
    case 'update_emergency_contact':
        update_emergency_contact();
        break;
    case 'delete_emergency_contact':
        delete_emergency_contact();
        break;
    case 'add_prescription':
        add_prescription();
        break;
    case 'get_prescriptions':
        get_prescriptions();
        break;
    case 'update_prescription':
        update_prescription();
        break;
    case 'delete_prescription':
        delete_prescription();
        break;
    case 'add_lab_test':
        add_lab_test();
        break;
    case 'get_lab_tests':
        get_lab_tests();
        break;
    case 'update_lab_test':
        update_lab_test();
        break;
    case 'add_staff':
        add_staff();
        break;
    case 'get_staff':
        get_staff();
        break;
    case 'update_staff':
        update_staff();
        break;
    case 'delete_staff':
        delete_staff();
        break;
    case 'add_room':
        add_room();
        break;
    case 'get_rooms':
        get_rooms();
        break;
    case 'update_room':
        update_room();
        break;
    case 'allocate_room':
        allocate_room();
        break;
    case 'get_room_allocations':
        get_room_allocations();
        break;
    case 'discharge_patient':
        discharge_patient();
        break;
    case 'get_patients_paginated':
        getPatientsWithPagination();
        break;
    case 'get_appointments_paginated':
        getAppointmentsWithPagination();
        break;
    case 'search_patients':
        searchPatients();
        break;
    case 'export_to_csv':
        exportToCSV();
        break;
    case 'get_staff_shifts':
        getStaffShifts();
        break;
    case 'add_staff_shift':
        addStaffShift();
        break;
    case 'get_audit_logs':
        getAuditLogs();
        break;
    case 'log_action':
        logAuditAction();
        break;
    case 'get_patient':
        getPatient();
        break;
    case 'get_doctor':
        getDoctor();
        break;
    case 'get_staff_member':
        getStaffMember();
        break;
    case 'update_billing_status':
        updateBillingStatus();
        break;
    case 'get_admin_activity_logs':
        getAdminActivityLogs();
        break;
    case 'get_login_attempts':
        getLoginAttempts();
        break;
    case 'get_security_dashboard':
        getSecurityDashboard();
        break;
    case 'get_notification_settings':
        getNotificationSettings();
        break;
    case 'save_notification_settings':
        saveNotificationSettings();
        break;
    case 'send_test_email':
        sendTestEmail();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

function get_request_data() {
    $data = json_decode(file_get_contents("php://input"), true);
    return is_array($data) ? $data : [];
}

function validation_error($message) {
    echo json_encode(['success' => false, 'message' => $message]);
    return false;
}

function clean_text($value, $maxLength = null) {
    $value = sanitize_input((string)($value ?? ''));
    if ($maxLength !== null) {
        $value = substr($value, 0, $maxLength);
    }
    return trim($value);
}

function valid_name($value) {
    return preg_match("/^[A-Za-z][A-Za-z\\s.'-]{1,49}$/", $value) === 1;
}

function valid_phone($value) {
    $normalized = preg_replace('/[\s()+-]/', '', (string)$value);
    return preg_match('/^\d{7,15}$/', $normalized) === 1;
}

function valid_date($value) {
    if ($value === '') {
        return false;
    }

    $date = DateTime::createFromFormat('Y-m-d', $value);
    return $date && $date->format('Y-m-d') === $value;
}

function valid_time_value($value) {
    return preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/', (string)$value) === 1;
}

function is_future_date($value) {
    if (!valid_date($value)) {
        return false;
    }

    $today = new DateTime('today');
    $date = new DateTime($value);
    return $date > $today;
}

function is_past_date($value) {
    if (!valid_date($value)) {
        return false;
    }

    $today = new DateTime('today');
    $date = new DateTime($value);
    return $date < $today;
}

function is_past_datetime($dateValue, $timeValue) {
    if (!valid_date($dateValue) || !valid_time_value($timeValue)) {
        return false;
    }

    $dateTime = new DateTime($dateValue . ' ' . substr($timeValue, 0, 5));
    return $dateTime < new DateTime();
}

function valid_enum($value, $allowed) {
    return in_array($value, $allowed, true);
}

function record_exists($table, $column, $id) {
    global $conn;

    $id = (int)$id;
    if ($id <= 0) {
        return false;
    }

    $sql = "SELECT {$column} FROM {$table} WHERE {$column} = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return false;
    }

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $exists = $result && $result->num_rows > 0;
    $stmt->close();
    return $exists;
}

function validate_person_fields($first_name, $last_name, $email, $phone, $entityLabel) {
    if ($first_name === '' || $last_name === '' || $email === '' || $phone === '') {
        return validation_error("Please fill in all required {$entityLabel} fields");
    }

    if (!valid_name($first_name) || !valid_name($last_name)) {
        return validation_error("Please enter valid {$entityLabel} names");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return validation_error('Invalid email address');
    }

    if (!valid_phone($phone)) {
        return validation_error('Invalid phone number');
    }

    return true;
}

function login() {
    global $conn;
    
    $data = get_request_data();
    $username = clean_text($data['username'] ?? '', 50);
    $rawPassword = (string)($data['password'] ?? '');

    if ($username === '' || trim($rawPassword) === '') {
        echo json_encode(['success' => false, 'message' => 'Username and password are required']);
        return;
    }

    $password = md5($rawPassword);
    
    $sql = "SELECT * FROM admin WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['user_id'] = $row['admin_id'];
        $_SESSION['user_type'] = 'admin';
        $_SESSION['username'] = $username;
        echo json_encode(['success' => true, 'message' => 'Login successful']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
    }
}

function logout() {
    session_destroy();
    echo json_encode(['success' => true, 'message' => 'Logout successful']);
}

function get_doctors() {
    global $conn;
    
    $sql = "SELECT * FROM doctors ORDER BY doctor_id DESC";
    $result = $conn->query($sql);
    $doctors = [];
    
    while ($row = $result->fetch_assoc()) {
        $doctors[] = $row;
    }
    
    echo json_encode(['success' => true, 'data' => $doctors]);
}

function get_patients() {
    global $conn;
    
    $sql = "SELECT * FROM patients ORDER BY patient_id DESC";
    $result = $conn->query($sql);
    $patients = [];
    
    while ($row = $result->fetch_assoc()) {
        $patients[] = $row;
    }
    
    echo json_encode(['success' => true, 'data' => $patients]);
}

function add_appointment() {
    global $conn;
    
    $data = get_request_data();
    $patient_id = isset($data['patient_id']) ? (int)$data['patient_id'] : 0;
    $doctor_id = isset($data['doctor_id']) ? (int)$data['doctor_id'] : 0;
    $appointment_date = clean_text($data['appointment_date'] ?? '', 10);
    $appointment_time = clean_text($data['appointment_time'] ?? '', 8);
    $reason = clean_text($data['reason'] ?? '', 1000);

    if ($patient_id <= 0 || $doctor_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Please select a valid patient and doctor']);
        return;
    }

    if (!record_exists('patients', 'patient_id', $patient_id) || !record_exists('doctors', 'doctor_id', $doctor_id)) {
        echo json_encode(['success' => false, 'message' => 'Selected patient or doctor does not exist']);
        return;
    }

    if (!valid_date($appointment_date) || !valid_time_value($appointment_time)) {
        echo json_encode(['success' => false, 'message' => 'Please provide a valid appointment date and time']);
        return;
    }

    if (is_past_datetime($appointment_date, $appointment_time)) {
        echo json_encode(['success' => false, 'message' => 'Appointment date and time cannot be in the past']);
        return;
    }
    
    $sql = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, reason) 
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iisss", $patient_id, $doctor_id, $appointment_date, $appointment_time, $reason);
    
    if ($stmt->execute()) {
        $notification = send_patient_event_notification(
            $patient_id,
            "Your appointment has been scheduled for {$appointment_date} at {$appointment_time}."
        );
        echo json_encode([
            'success' => true,
            'message' => build_notification_aware_message('Appointment added successfully', $notification),
            'notification' => $notification
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding appointment']);
    }
}

function get_appointments() {
    global $conn;
    
    $sql = "SELECT a.*, p.first_name AS patient_first_name, p.last_name AS patient_last_name, 
            d.first_name AS doctor_first_name, d.last_name AS doctor_last_name 
            FROM appointments a 
            JOIN patients p ON a.patient_id = p.patient_id 
            JOIN doctors d ON a.doctor_id = d.doctor_id 
            ORDER BY a.appointment_date DESC";
    $result = $conn->query($sql);
    $appointments = [];
    
    while ($row = $result->fetch_assoc()) {
        $appointments[] = $row;
    }
    
    echo json_encode(['success' => true, 'data' => $appointments]);
}

function getAppointment() {
    global $conn;

    $appointment_id = isset($_GET['appointment_id']) ? (int)$_GET['appointment_id'] : 0;

    $sql = "SELECT * FROM appointments WHERE appointment_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $appointment_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(['success' => true, 'data' => $result->fetch_assoc()]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Appointment not found']);
    }
}

function update_appointment() {
    global $conn;
    
    $data = get_request_data();
    $appointment_id = isset($data['appointment_id']) ? (int)$data['appointment_id'] : 0;
    $patient_id = isset($data['patient_id']) ? (int)$data['patient_id'] : 0;
    $doctor_id = isset($data['doctor_id']) ? (int)$data['doctor_id'] : 0;
    $appointment_date = clean_text($data['appointment_date'] ?? '', 10);
    $appointment_time = clean_text($data['appointment_time'] ?? '', 8);
    $reason = clean_text($data['reason'] ?? '', 1000);
    $status = clean_text($data['status'] ?? '', 20);

    if ($appointment_id <= 0 || $patient_id <= 0 || $doctor_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Please provide valid appointment details']);
        return;
    }

    if (!record_exists('appointments', 'appointment_id', $appointment_id) || !record_exists('patients', 'patient_id', $patient_id) || !record_exists('doctors', 'doctor_id', $doctor_id)) {
        echo json_encode(['success' => false, 'message' => 'Selected appointment, patient, or doctor does not exist']);
        return;
    }

    if (!valid_date($appointment_date) || !valid_time_value($appointment_time)) {
        echo json_encode(['success' => false, 'message' => 'Please provide a valid appointment date and time']);
        return;
    }

    if (is_past_datetime($appointment_date, $appointment_time)) {
        echo json_encode(['success' => false, 'message' => 'Appointment date and time cannot be in the past']);
        return;
    }

    if ($status === '') {
        $status_sql = "SELECT status FROM appointments WHERE appointment_id = ?";
        $status_stmt = $conn->prepare($status_sql);
        $status_stmt->bind_param("i", $appointment_id);
        $status_stmt->execute();
        $status_result = $status_stmt->get_result();
        $status_row = $status_result->fetch_assoc();
        $status = $status_row['status'] ?? 'Scheduled';
    }

    if (!valid_enum($status, ['Scheduled', 'Completed', 'Cancelled', 'No-show'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid appointment status']);
        return;
    }

    $sql = "UPDATE appointments
            SET patient_id = ?, doctor_id = ?, appointment_date = ?, appointment_time = ?, reason = ?, status = ?
            WHERE appointment_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iissssi", $patient_id, $doctor_id, $appointment_date, $appointment_time, $reason, $status, $appointment_id);
    
    if ($stmt->execute()) {
        $notification = send_patient_event_notification(
            $patient_id,
            "Your appointment has been updated. Date: {$appointment_date}, Time: {$appointment_time}, Status: {$status}."
        );
        echo json_encode([
            'success' => true,
            'message' => build_notification_aware_message('Appointment updated successfully', $notification),
            'notification' => $notification
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating appointment']);
    }
}

function delete_appointment() {
    global $conn;
    
    $data = json_decode(file_get_contents("php://input"), true);
    $appointment_id = $data['appointment_id'] ?? 0;
    
    $sql = "DELETE FROM appointments WHERE appointment_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $appointment_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Appointment deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error deleting appointment']);
    }
}

function add_patient() {
    global $conn;
    
    $data = get_request_data();
    $first_name = clean_text($data['first_name'] ?? '', 50);
    $last_name = clean_text($data['last_name'] ?? '', 50);
    $email = clean_text($data['email'] ?? '', 100);
    $phone = clean_text($data['phone'] ?? '', 20);
    $dob = clean_text($data['date_of_birth'] ?? '', 10);
    $gender = clean_text($data['gender'] ?? '', 10);
    $blood_group = clean_text($data['blood_group'] ?? '', 5);
    $address = clean_text($data['address'] ?? '', 255);

    if (!validate_person_fields($first_name, $last_name, $email, $phone, 'patient')) {
        return;
    }

    if (!valid_date($dob) || is_future_date($dob)) {
        echo json_encode(['success' => false, 'message' => 'Invalid date of birth']);
        return;
    }

    if (!valid_enum($gender, ['Male', 'Female', 'Other'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid gender']);
        return;
    }

    if ($blood_group !== '' && !valid_enum($blood_group, ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid blood group']);
        return;
    }
    
    $sql = "INSERT INTO patients (first_name, last_name, email, phone, date_of_birth, gender, blood_group, address) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Database prepare failed: ' . $conn->error]);
        return;
    }

    $stmt->bind_param("ssssssss", $first_name, $last_name, $email, $phone, $dob, $gender, $blood_group, $address);
    
    if ($stmt->execute()) {
        $patient_id = $stmt->insert_id;
        $patient = [
            'patient_id' => $patient_id,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'phone' => $phone,
            'email' => $email
        ];
        $notification = ['success' => false, 'message' => 'Notifications disabled'];
        try {
            $notification = send_patient_registration_notification($patient);
        } catch (Throwable $e) {
            log_notification_event('Patient ' . $patient_id . ' notification exception: ' . $e->getMessage());
            $notification = ['success' => false, 'message' => 'Notification error'];
        }

        $response = [
            'success' => true,
            'message' => 'Patient added successfully',
            'patient_id' => $patient_id,
            'notification' => $notification
        ];

        $response['message'] = build_notification_aware_message('Patient added successfully', $notification);

        if (ob_get_length()) {
            ob_clean();
        }
        echo json_encode($response);
    } else {
        if (ob_get_length()) {
            ob_clean();
        }
        $message = 'Error adding patient: ' . $stmt->error;
        if ((int) $stmt->errno === 1062) {
            $message = 'A patient with this email already exists';
        }
        echo json_encode(['success' => false, 'message' => $message]);
    }
}

function update_patient() {
    global $conn;
    
    $data = get_request_data();
    $patient_id = isset($data['patient_id']) ? (int)$data['patient_id'] : 0;
    $first_name = clean_text($data['first_name'] ?? '', 50);
    $last_name = clean_text($data['last_name'] ?? '', 50);
    $email = clean_text($data['email'] ?? '', 100);
    $phone = clean_text($data['phone'] ?? '', 20);
    $dob = clean_text($data['date_of_birth'] ?? '', 10);
    $gender = clean_text($data['gender'] ?? '', 10);
    $blood_group = clean_text($data['blood_group'] ?? '', 5);
    $address = clean_text($data['address'] ?? '', 255);

    if ($patient_id <= 0 || !record_exists('patients', 'patient_id', $patient_id)) {
        echo json_encode(['success' => false, 'message' => 'Invalid patient selected']);
        return;
    }

    if (!validate_person_fields($first_name, $last_name, $email, $phone, 'patient')) {
        return;
    }

    if (!valid_date($dob) || is_future_date($dob)) {
        echo json_encode(['success' => false, 'message' => 'Invalid date of birth']);
        return;
    }

    if (!valid_enum($gender, ['Male', 'Female', 'Other'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid gender']);
        return;
    }

    if ($blood_group !== '' && !valid_enum($blood_group, ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid blood group']);
        return;
    }
    
    $sql = "UPDATE patients SET first_name = ?, last_name = ?, email = ?, phone = ?, date_of_birth = ?, gender = ?, blood_group = ?, address = ? 
            WHERE patient_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssi", $first_name, $last_name, $email, $phone, $dob, $gender, $blood_group, $address, $patient_id);
    
    if ($stmt->execute()) {
        $notification = ['success' => false, 'message' => 'Notifications disabled'];
        try {
            $notification = send_patient_event_notification(
                $patient_id,
                "Your patient profile has been updated. Name: {$first_name} {$last_name}, Phone: {$phone}, Email: {$email}."
            );
        } catch (Throwable $e) {
            log_notification_event('Patient ' . $patient_id . ' update notification exception: ' . $e->getMessage());
            $notification = ['success' => false, 'message' => 'Notification error'];
        }

        echo json_encode([
            'success' => true,
            'message' => build_notification_aware_message('Patient updated successfully', $notification),
            'notification' => $notification
        ]);
    } else {
        $message = 'Error updating patient: ' . $stmt->error;
        if ((int) $stmt->errno === 1062) {
            $message = 'A patient with this email already exists';
        }
        echo json_encode(['success' => false, 'message' => $message]);
    }
}

function delete_patient() {
    global $conn;
    
    $data = json_decode(file_get_contents("php://input"), true);
    $patient_id = $data['patient_id'] ?? 0;
    
    $sql = "DELETE FROM patients WHERE patient_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $patient_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Patient deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error deleting patient']);
    }
}

function add_doctor() {
    global $conn;
    
    $data = get_request_data();
    $first_name = clean_text($data['first_name'] ?? '', 50);
    $last_name = clean_text($data['last_name'] ?? '', 50);
    $email = clean_text($data['email'] ?? '', 100);
    $phone = clean_text($data['phone'] ?? '', 20);
    $specialization = clean_text($data['specialization'] ?? '', 100);
    $license_number = clean_text($data['license_number'] ?? '', 50);
    $availability = clean_text($data['availability'] ?? 'Available', 20);

    if (!validate_person_fields($first_name, $last_name, $email, $phone, 'doctor')) {
        return;
    }

    if ($specialization === '' || $license_number === '') {
        echo json_encode(['success' => false, 'message' => 'Specialization and license number are required']);
        return;
    }

    if (!valid_enum($availability, ['Available', 'On Leave', 'Unavailable'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid doctor availability']);
        return;
    }
    
    $sql = "INSERT INTO doctors (first_name, last_name, email, phone, specialization, license_number, availability) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $first_name, $last_name, $email, $phone, $specialization, $license_number, $availability);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Doctor added successfully']);
    } else {
        $message = 'Error adding doctor';
        if ((int)$stmt->errno === 1062) {
            $message = 'A doctor with this email or license number already exists';
        }
        echo json_encode(['success' => false, 'message' => $message]);
    }
}

function update_doctor() {
    global $conn;
    
    $data = get_request_data();
    $doctor_id = isset($data['doctor_id']) ? (int)$data['doctor_id'] : 0;
    $first_name = clean_text($data['first_name'] ?? '', 50);
    $last_name = clean_text($data['last_name'] ?? '', 50);
    $email = clean_text($data['email'] ?? '', 100);
    $phone = clean_text($data['phone'] ?? '', 20);
    $specialization = clean_text($data['specialization'] ?? '', 100);
    $license_number = clean_text($data['license_number'] ?? '', 50);
    $availability = clean_text($data['availability'] ?? '', 20);

    if ($doctor_id <= 0 || !record_exists('doctors', 'doctor_id', $doctor_id)) {
        echo json_encode(['success' => false, 'message' => 'Invalid doctor selected']);
        return;
    }

    if (!validate_person_fields($first_name, $last_name, $email, $phone, 'doctor')) {
        return;
    }

    if ($specialization === '' || $license_number === '') {
        echo json_encode(['success' => false, 'message' => 'Specialization and license number are required']);
        return;
    }

    if (!valid_enum($availability, ['Available', 'On Leave', 'Unavailable'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid doctor availability']);
        return;
    }
    
    $sql = "UPDATE doctors SET first_name = ?, last_name = ?, email = ?, phone = ?, specialization = ?, license_number = ?, availability = ? WHERE doctor_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssi", $first_name, $last_name, $email, $phone, $specialization, $license_number, $availability, $doctor_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Doctor updated successfully']);
    } else {
        $message = 'Error updating doctor';
        if ((int)$stmt->errno === 1062) {
            $message = 'A doctor with this email or license number already exists';
        }
        echo json_encode(['success' => false, 'message' => $message]);
    }
}

function delete_doctor() {
    global $conn;
    
    $data = json_decode(file_get_contents("php://input"), true);
    $doctor_id = $data['doctor_id'] ?? 0;
    
    $sql = "DELETE FROM doctors WHERE doctor_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $doctor_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Doctor deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error deleting doctor']);
    }
}

function add_medical_record() {
    global $conn;
    
    $data = get_request_data();
    $patient_id = isset($data['patient_id']) ? (int)$data['patient_id'] : 0;
    $doctor_id = isset($data['doctor_id']) ? (int)$data['doctor_id'] : 0;
    $visit_date = clean_text($data['visit_date'] ?? '', 10);
    $diagnosis = clean_text($data['diagnosis'] ?? '', 255);
    $treatment = clean_text($data['treatment'] ?? '', 1000);
    $prescription = clean_text($data['prescription'] ?? '', 1000);
    $notes = clean_text($data['notes'] ?? '', 1000);

    if ($patient_id <= 0 || $doctor_id <= 0 || $diagnosis === '' || $treatment === '' || $visit_date === '') {
        echo json_encode(['success' => false, 'message' => 'Please complete the required medical record fields']);
        return;
    }

    if (!record_exists('patients', 'patient_id', $patient_id) || !record_exists('doctors', 'doctor_id', $doctor_id)) {
        echo json_encode(['success' => false, 'message' => 'Selected patient or doctor does not exist']);
        return;
    }

    if (!valid_date($visit_date) || is_future_date($visit_date)) {
        echo json_encode(['success' => false, 'message' => 'Visit date cannot be in the future']);
        return;
    }
    
    $sql = "INSERT INTO medical_records (patient_id, doctor_id, visit_date, diagnosis, treatment, prescription, notes) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iisssss", $patient_id, $doctor_id, $visit_date, $diagnosis, $treatment, $prescription, $notes);
    
    if ($stmt->execute()) {
        $notification = send_patient_event_notification(
            $patient_id,
            "A new medical record was added for your visit on {$visit_date}. Diagnosis: {$diagnosis}."
        );
        echo json_encode([
            'success' => true,
            'message' => build_notification_aware_message('Medical record added successfully', $notification),
            'notification' => $notification
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding medical record']);
    }
}

function get_medical_records() {
    global $conn;
    
    $patient_id = isset($_GET['patient_id']) ? intval($_GET['patient_id']) : 0;
    
    $sql = "SELECT mr.*, p.first_name AS patient_first_name, p.last_name AS patient_last_name, 
            d.first_name AS doctor_first_name, d.last_name AS doctor_last_name 
            FROM medical_records mr 
            JOIN patients p ON mr.patient_id = p.patient_id 
            JOIN doctors d ON mr.doctor_id = d.doctor_id";
    
    if ($patient_id > 0) {
        $sql .= " WHERE mr.patient_id = " . $patient_id;
    }
    
    $sql .= " ORDER BY mr.visit_date DESC";
    $result = $conn->query($sql);
    $records = [];
    
    while ($row = $result->fetch_assoc()) {
        $records[] = $row;
    }
    
    echo json_encode(['success' => true, 'data' => $records]);
}

function getMedicalRecord() {
    global $conn;

    $record_id = isset($_GET['record_id']) ? (int)$_GET['record_id'] : 0;

    $sql = "SELECT * FROM medical_records WHERE record_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $record_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(['success' => true, 'data' => $result->fetch_assoc()]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Medical record not found']);
    }
}

function updateMedicalRecord() {
    global $conn;

    $data = get_request_data();
    $record_id = isset($data['record_id']) ? (int)$data['record_id'] : 0;
    $patient_id = isset($data['patient_id']) ? (int)$data['patient_id'] : 0;
    $doctor_id = isset($data['doctor_id']) ? (int)$data['doctor_id'] : 0;
    $visit_date = clean_text($data['visit_date'] ?? '', 10);
    $diagnosis = clean_text($data['diagnosis'] ?? '', 255);
    $treatment = clean_text($data['treatment'] ?? '', 1000);
    $prescription = clean_text($data['prescription'] ?? '', 1000);
    $notes = clean_text($data['notes'] ?? '', 1000);

    if ($record_id <= 0 || !record_exists('medical_records', 'record_id', $record_id)) {
        echo json_encode(['success' => false, 'message' => 'Invalid medical record selected']);
        return;
    }

    if ($patient_id <= 0 || $doctor_id <= 0 || $diagnosis === '' || $treatment === '' || $visit_date === '') {
        echo json_encode(['success' => false, 'message' => 'Please complete the required medical record fields']);
        return;
    }

    if (!record_exists('patients', 'patient_id', $patient_id) || !record_exists('doctors', 'doctor_id', $doctor_id)) {
        echo json_encode(['success' => false, 'message' => 'Selected patient or doctor does not exist']);
        return;
    }

    if (!valid_date($visit_date) || is_future_date($visit_date)) {
        echo json_encode(['success' => false, 'message' => 'Visit date cannot be in the future']);
        return;
    }

    $sql = "UPDATE medical_records
            SET patient_id = ?, doctor_id = ?, visit_date = ?, diagnosis = ?, treatment = ?, prescription = ?, notes = ?
            WHERE record_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iisssssi", $patient_id, $doctor_id, $visit_date, $diagnosis, $treatment, $prescription, $notes, $record_id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Medical record updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating medical record']);
    }
}

function get_billing() {
    global $conn;
    
    $sql = "SELECT b.*, p.first_name AS patient_first_name, p.last_name AS patient_last_name 
            FROM billing b 
            JOIN patients p ON b.patient_id = p.patient_id 
            ORDER BY b.bill_id DESC";
    $result = $conn->query($sql);
    $bills = [];
    
    while ($row = $result->fetch_assoc()) {
        $bills[] = $row;
    }
    
    echo json_encode(['success' => true, 'data' => $bills]);
}

function add_billing() {
    global $conn;
    
    $data = get_request_data();
    $patient_id = isset($data['patient_id']) ? (int)$data['patient_id'] : 0;
    $appointment_id = isset($data['appointment_id']) && $data['appointment_id'] !== '' ? (int)$data['appointment_id'] : 0;
    $amount = isset($data['amount']) ? (float)$data['amount'] : 0;
    $service_type = clean_text($data['service_type'] ?? '', 100);
    $due_date = clean_text($data['due_date'] ?? '', 10);

    if ($patient_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Please select a valid patient']);
        return;
    }

    if (!record_exists('patients', 'patient_id', $patient_id)) {
        echo json_encode(['success' => false, 'message' => 'Selected patient does not exist']);
        return;
    }

    if ($amount <= 0) {
        echo json_encode(['success' => false, 'message' => 'Please enter a valid billing amount']);
        return;
    }

    if ($service_type === '' || $due_date === '') {
        echo json_encode(['success' => false, 'message' => 'Service type and due date are required']);
        return;
    }

    if (!valid_date($due_date) || is_past_date($due_date)) {
        echo json_encode(['success' => false, 'message' => 'Due date must be today or later']);
        return;
    }

    if ($appointment_id > 0) {
        $appointmentCheck = $conn->prepare("SELECT appointment_id FROM appointments WHERE appointment_id = ?");
        if (!$appointmentCheck) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
            return;
        }

        $appointmentCheck->bind_param("i", $appointment_id);
        $appointmentCheck->execute();
        $appointmentResult = $appointmentCheck->get_result();

        if ($appointmentResult->num_rows === 0) {
            $appointmentCheck->close();
            echo json_encode(['success' => false, 'message' => 'Selected appointment does not exist. Leave it blank or enter a valid appointment ID.']);
            return;
        }

        $appointmentCheck->close();
    }
    
    $sql = "INSERT INTO billing (patient_id, appointment_id, amount, service_type, due_date) 
            VALUES (?, NULLIF(?, 0), ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
        return;
    }

    $stmt->bind_param("iidss", $patient_id, $appointment_id, $amount, $service_type, $due_date);

    try {
        $executed = $stmt->execute();
    } catch (mysqli_sql_exception $e) {
        $stmt->close();
        echo json_encode(['success' => false, 'message' => 'Error adding bill: ' . $e->getMessage()]);
        return;
    }

    if ($executed) {
        $formattedAmount = number_format((float)$amount, 2);
        $notification = send_patient_event_notification(
            $patient_id,
            "A new bill of Rs. {$formattedAmount} has been generated for {$service_type}. Due date: {$due_date}."
        );
        echo json_encode([
            'success' => true,
            'message' => build_notification_aware_message('Bill added successfully', $notification),
            'notification' => $notification
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding bill: ' . $stmt->error]);
    }

    $stmt->close();
}

function get_dashboard_stats() {
    global $conn;
    
    $total_patients = $conn->query("SELECT COUNT(*) as count FROM patients")->fetch_assoc()['count'];
    $total_doctors = $conn->query("SELECT COUNT(*) as count FROM doctors")->fetch_assoc()['count'];
    $total_appointments = $conn->query("SELECT COUNT(*) as count FROM appointments")->fetch_assoc()['count'];
    $total_revenue = $conn->query("SELECT COALESCE(SUM(amount), 0) as total FROM billing WHERE payment_status = 'Paid'")->fetch_assoc()['total'];
    
    echo json_encode([
        'success' => true,
        'data' => [
            'total_patients' => $total_patients,
            'total_doctors' => $total_doctors,
            'total_appointments' => $total_appointments,
            'total_revenue' => $total_revenue
        ]
    ]);
}

// Emergency Contacts Functions
function add_emergency_contact() {
    global $conn;
    
    $data = json_decode(file_get_contents("php://input"), true);
    $patient_id = $data['patient_id'] ?? 0;
    $contact_name = $data['contact_name'] ?? '';
    $relationship = $data['relationship'] ?? '';
    $phone = $data['phone'] ?? '';
    $email = $data['email'] ?? '';
    $address = $data['address'] ?? '';
    $is_primary = $data['is_primary'] ?? FALSE;
    
    $sql = "INSERT INTO emergency_contacts (patient_id, contact_name, relationship, phone, email, address, is_primary) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssssl", $patient_id, $contact_name, $relationship, $phone, $email, $address, $is_primary);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Emergency contact added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding emergency contact']);
    }
}

function get_emergency_contacts() {
    global $conn;
    
    $patient_id = isset($_GET['patient_id']) ? intval($_GET['patient_id']) : 0;
    $sql = "SELECT * FROM emergency_contacts";
    
    if ($patient_id > 0) {
        $sql .= " WHERE patient_id = " . $patient_id;
    }
    
    $sql .= " ORDER BY is_primary DESC, contact_id DESC";
    $result = $conn->query($sql);
    $contacts = [];
    
    while ($row = $result->fetch_assoc()) {
        $contacts[] = $row;
    }
    
    echo json_encode(['success' => true, 'data' => $contacts]);
}

function update_emergency_contact() {
    global $conn;
    
    $data = json_decode(file_get_contents("php://input"), true);
    $contact_id = $data['contact_id'] ?? 0;
    $contact_name = $data['contact_name'] ?? '';
    $relationship = $data['relationship'] ?? '';
    $phone = $data['phone'] ?? '';
    $email = $data['email'] ?? '';
    $address = $data['address'] ?? '';
    
    $sql = "UPDATE emergency_contacts SET contact_name = ?, relationship = ?, phone = ?, email = ?, address = ? 
            WHERE contact_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", $contact_name, $relationship, $phone, $email, $address, $contact_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Emergency contact updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating emergency contact']);
    }
}

function delete_emergency_contact() {
    global $conn;
    
    $data = json_decode(file_get_contents("php://input"), true);
    $contact_id = $data['contact_id'] ?? 0;
    
    $sql = "DELETE FROM emergency_contacts WHERE contact_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $contact_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Emergency contact deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error deleting emergency contact']);
    }
}

// Prescription Functions
function add_prescription() {
    global $conn;
    
    $data = get_request_data();
    $medical_record_id = isset($data['medical_record_id']) && $data['medical_record_id'] !== '' ? (int)$data['medical_record_id'] : 0;
    $patient_id = isset($data['patient_id']) ? (int)$data['patient_id'] : 0;
    $doctor_id = isset($data['doctor_id']) ? (int)$data['doctor_id'] : 0;
    $medication_name = clean_text($data['medication_name'] ?? '', 100);
    $dosage = clean_text($data['dosage'] ?? '', 100);
    $frequency = clean_text($data['frequency'] ?? '', 100);
    $duration = clean_text($data['duration'] ?? '', 100);
    $instructions = clean_text($data['instructions'] ?? '', 1000);
    $issue_date = clean_text($data['issue_date'] ?? date('Y-m-d'), 10);
    $expiry_date = clean_text($data['expiry_date'] ?? '', 10);

    if ($patient_id <= 0 || $doctor_id <= 0 || $medication_name === '' || $dosage === '' || $frequency === '' || $duration === '' || !valid_date($issue_date) || is_future_date($issue_date)) {
        echo json_encode(['success' => false, 'message' => 'Please complete the required prescription fields with valid values']);
        return;
    }

    if (!record_exists('patients', 'patient_id', $patient_id) || !record_exists('doctors', 'doctor_id', $doctor_id)) {
        echo json_encode(['success' => false, 'message' => 'Selected patient or doctor does not exist']);
        return;
    }

    if ($medical_record_id > 0 && !record_exists('medical_records', 'record_id', $medical_record_id)) {
        echo json_encode(['success' => false, 'message' => 'Selected medical record does not exist']);
        return;
    }

    if ($expiry_date !== '' && (!valid_date($expiry_date) || $expiry_date < $issue_date)) {
        echo json_encode(['success' => false, 'message' => 'Expiry date must be on or after the issue date']);
        return;
    }
    
    $sql = "INSERT INTO prescriptions (medical_record_id, patient_id, doctor_id, medication_name, dosage, frequency, duration, instructions, issue_date, expiry_date) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iissssssss", $medical_record_id, $patient_id, $doctor_id, $medication_name, $dosage, $frequency, $duration, $instructions, $issue_date, $expiry_date);
    
    if ($stmt->execute()) {
        $notification = send_patient_event_notification(
            $patient_id,
            "A new prescription has been added: {$medication_name}, {$dosage}, {$frequency} for {$duration}."
        );
        echo json_encode([
            'success' => true,
            'message' => build_notification_aware_message('Prescription added successfully', $notification),
            'notification' => $notification
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding prescription']);
    }
}

function get_prescriptions() {
    global $conn;
    
    $patient_id = isset($_GET['patient_id']) ? intval($_GET['patient_id']) : 0;
    
    $sql = "SELECT pr.*, p.first_name AS patient_first_name, p.last_name AS patient_last_name, 
            d.first_name AS doctor_first_name, d.last_name AS doctor_last_name 
            FROM prescriptions pr 
            JOIN patients p ON pr.patient_id = p.patient_id 
            JOIN doctors d ON pr.doctor_id = d.doctor_id";
    
    if ($patient_id > 0) {
        $sql .= " WHERE pr.patient_id = " . $patient_id;
    }
    
    $sql .= " ORDER BY pr.issue_date DESC";
    $result = $conn->query($sql);
    $prescriptions = [];
    
    while ($row = $result->fetch_assoc()) {
        $prescriptions[] = $row;
    }
    
    echo json_encode(['success' => true, 'data' => $prescriptions]);
}

function update_prescription() {
    global $conn;
    
    $data = get_request_data();
    $prescription_id = isset($data['prescription_id']) ? (int)$data['prescription_id'] : 0;

    if ($prescription_id <= 0 || !record_exists('prescriptions', 'prescription_id', $prescription_id)) {
        echo json_encode(['success' => false, 'message' => 'Invalid prescription selected']);
        return;
    }

    $status = clean_text($data['status'] ?? '', 20);

    if ($status !== '' && count($data) <= 2) {
        if (!valid_enum($status, ['Active', 'Completed', 'Expired', 'Cancelled'])) {
            echo json_encode(['success' => false, 'message' => 'Invalid prescription status']);
            return;
        }

        $sql = "UPDATE prescriptions SET status = ? WHERE prescription_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $status, $prescription_id);
    } else {
        $medical_record_id = isset($data['medical_record_id']) && $data['medical_record_id'] !== '' ? (int)$data['medical_record_id'] : 0;
        $patient_id = isset($data['patient_id']) ? (int)$data['patient_id'] : 0;
        $doctor_id = isset($data['doctor_id']) ? (int)$data['doctor_id'] : 0;
        $medication_name = clean_text($data['medication_name'] ?? '', 100);
        $dosage = clean_text($data['dosage'] ?? '', 100);
        $frequency = clean_text($data['frequency'] ?? '', 100);
        $duration = clean_text($data['duration'] ?? '', 100);
        $instructions = clean_text($data['instructions'] ?? '', 1000);
        $issue_date = clean_text($data['issue_date'] ?? '', 10);
        $expiry_date = clean_text($data['expiry_date'] ?? '', 10);

        if ($patient_id <= 0 || $doctor_id <= 0 || $medication_name === '' || $dosage === '' || $frequency === '' || $duration === '' || !valid_date($issue_date) || is_future_date($issue_date)) {
            echo json_encode(['success' => false, 'message' => 'Please complete the required prescription fields with valid values']);
            return;
        }

        if (!record_exists('patients', 'patient_id', $patient_id) || !record_exists('doctors', 'doctor_id', $doctor_id)) {
            echo json_encode(['success' => false, 'message' => 'Selected patient or doctor does not exist']);
            return;
        }

        if ($medical_record_id > 0 && !record_exists('medical_records', 'record_id', $medical_record_id)) {
            echo json_encode(['success' => false, 'message' => 'Selected medical record does not exist']);
            return;
        }

        if ($expiry_date !== '' && (!valid_date($expiry_date) || $expiry_date < $issue_date)) {
            echo json_encode(['success' => false, 'message' => 'Expiry date must be on or after the issue date']);
            return;
        }

        $sql = "UPDATE prescriptions
                SET medical_record_id = ?, patient_id = ?, doctor_id = ?, medication_name = ?, dosage = ?, frequency = ?, duration = ?, instructions = ?, issue_date = ?, expiry_date = ?
                WHERE prescription_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiisssssssi", $medical_record_id, $patient_id, $doctor_id, $medication_name, $dosage, $frequency, $duration, $instructions, $issue_date, $expiry_date, $prescription_id);
    }
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Prescription updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating prescription']);
    }
}

function delete_prescription() {
    global $conn;
    
    $data = json_decode(file_get_contents("php://input"), true);
    $prescription_id = $data['prescription_id'] ?? 0;
    
    $sql = "DELETE FROM prescriptions WHERE prescription_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $prescription_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Prescription deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error deleting prescription']);
    }
}

// Lab Tests Functions
function add_lab_test() {
    global $conn;
    
    $data = get_request_data();
    $patient_id = isset($data['patient_id']) ? (int)$data['patient_id'] : 0;
    $doctor_id = isset($data['doctor_id']) ? (int)$data['doctor_id'] : 0;
    $test_name = clean_text($data['test_name'] ?? '', 100);
    $test_type = clean_text($data['test_type'] ?? '', 50);
    $order_date = clean_text($data['order_date'] ?? date('Y-m-d'), 10);

    if ($patient_id <= 0 || $doctor_id <= 0 || $test_name === '' || $test_type === '') {
        echo json_encode(['success' => false, 'message' => 'Please complete the required lab test fields']);
        return;
    }

    if (!record_exists('patients', 'patient_id', $patient_id) || !record_exists('doctors', 'doctor_id', $doctor_id)) {
        echo json_encode(['success' => false, 'message' => 'Selected patient or doctor does not exist']);
        return;
    }

    if (!valid_date($order_date) || is_future_date($order_date)) {
        echo json_encode(['success' => false, 'message' => 'Order date cannot be in the future']);
        return;
    }
    
    $sql = "INSERT INTO lab_tests (patient_id, doctor_id, test_name, test_type, order_date) 
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iisss", $patient_id, $doctor_id, $test_name, $test_type, $order_date);
    
    if ($stmt->execute()) {
        $notification = send_patient_event_notification(
            $patient_id,
            "A lab test has been ordered for you: {$test_name} ({$test_type}) on {$order_date}."
        );
        echo json_encode([
            'success' => true,
            'message' => build_notification_aware_message('Lab test added successfully', $notification),
            'notification' => $notification
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding lab test']);
    }
}

function get_lab_tests() {
    global $conn;
    
    $patient_id = isset($_GET['patient_id']) ? intval($_GET['patient_id']) : 0;
    
    $sql = "SELECT lt.*, p.first_name AS patient_first_name, p.last_name AS patient_last_name, 
            d.first_name AS doctor_first_name, d.last_name AS doctor_last_name 
            FROM lab_tests lt 
            JOIN patients p ON lt.patient_id = p.patient_id 
            JOIN doctors d ON lt.doctor_id = d.doctor_id";
    
    if ($patient_id > 0) {
        $sql .= " WHERE lt.patient_id = " . $patient_id;
    }
    
    $sql .= " ORDER BY lt.order_date DESC";
    $result = $conn->query($sql);
    $tests = [];
    
    while ($row = $result->fetch_assoc()) {
        $tests[] = $row;
    }
    
    echo json_encode(['success' => true, 'data' => $tests]);
}

function update_lab_test() {
    global $conn;
    
    $data = get_request_data();
    $test_id = isset($data['test_id']) ? (int)$data['test_id'] : 0;

    if ($test_id <= 0 || !record_exists('lab_tests', 'test_id', $test_id)) {
        echo json_encode(['success' => false, 'message' => 'Invalid lab test selected']);
        return;
    }

    if (isset($data['patient_id']) || isset($data['doctor_id']) || isset($data['test_name'])) {
        $patient_id = isset($data['patient_id']) ? (int)$data['patient_id'] : 0;
        $doctor_id = isset($data['doctor_id']) ? (int)$data['doctor_id'] : 0;
        $test_name = clean_text($data['test_name'] ?? '', 100);
        $test_type = clean_text($data['test_type'] ?? '', 50);
        $order_date = clean_text($data['order_date'] ?? '', 10);
        $status = clean_text($data['status'] ?? 'Pending', 20);
        $sample_collected_date = clean_text($data['sample_collected_date'] ?? '', 10);
        $result_date = clean_text($data['result_date'] ?? '', 10);
        $result_value = clean_text($data['result_value'] ?? '', 255);
        $reference_range = clean_text($data['reference_range'] ?? '', 255);
        $result_notes = clean_text($data['result_notes'] ?? '', 1000);

        if ($patient_id <= 0 || $doctor_id <= 0 || $test_name === '' || $test_type === '' || !valid_date($order_date) || is_future_date($order_date)) {
            echo json_encode(['success' => false, 'message' => 'Please complete the required lab test fields']);
            return;
        }

        if (!record_exists('patients', 'patient_id', $patient_id) || !record_exists('doctors', 'doctor_id', $doctor_id)) {
            echo json_encode(['success' => false, 'message' => 'Selected patient or doctor does not exist']);
            return;
        }

        if (!valid_enum($status, ['Pending', 'In Progress', 'Completed', 'Cancelled'])) {
            echo json_encode(['success' => false, 'message' => 'Invalid lab test status']);
            return;
        }

        if ($sample_collected_date !== '' && (!valid_date($sample_collected_date) || $sample_collected_date < $order_date)) {
            echo json_encode(['success' => false, 'message' => 'Sample collected date must be on or after the order date']);
            return;
        }

        if ($result_date !== '' && (!valid_date($result_date) || $result_date < $order_date)) {
            echo json_encode(['success' => false, 'message' => 'Result date must be on or after the order date']);
            return;
        }

        $sql = "UPDATE lab_tests
                SET patient_id = ?, doctor_id = ?, test_name = ?, test_type = ?, order_date = ?, sample_collected_date = NULLIF(?, ''), result_date = NULLIF(?, ''), result_value = NULLIF(?, ''), reference_range = NULLIF(?, ''), result_notes = NULLIF(?, ''), status = ?
                WHERE test_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iisssssssssi", $patient_id, $doctor_id, $test_name, $test_type, $order_date, $sample_collected_date, $result_date, $result_value, $reference_range, $result_notes, $status, $test_id);
    } else {
        $status = clean_text($data['status'] ?? '', 20);
        $result_value = clean_text($data['result_value'] ?? '', 255);
        $reference_range = clean_text($data['reference_range'] ?? '', 255);
        $result_notes = clean_text($data['result_notes'] ?? '', 1000);

        if (!valid_enum($status, ['Pending', 'In Progress', 'Completed', 'Cancelled'])) {
            echo json_encode(['success' => false, 'message' => 'Invalid lab test status']);
            return;
        }

        $sql = "UPDATE lab_tests SET status = ?, result_value = ?, reference_range = ?, result_notes = ?, result_date = NOW() 
                WHERE test_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $status, $result_value, $reference_range, $result_notes, $test_id);
    }
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Lab test updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating lab test']);
    }
}

// Hospital Staff Functions
function add_staff() {
    global $conn;
    
    $data = get_request_data();
    $first_name = clean_text($data['first_name'] ?? '', 50);
    $last_name = clean_text($data['last_name'] ?? '', 50);
    $email = clean_text($data['email'] ?? '', 100);
    $phone = clean_text($data['phone'] ?? '', 20);
    $staff_type = clean_text($data['staff_type'] ?? '', 50);
    $department_id = isset($data['department_id']) && $data['department_id'] !== '' ? (int)$data['department_id'] : 0;
    $shift_timings = clean_text($data['shift_timings'] ?? '', 100);
    $hire_date = clean_text($data['hire_date'] ?? date('Y-m-d'), 10);

    if (!validate_person_fields($first_name, $last_name, $email, $phone, 'staff')) {
        return;
    }

    if ($staff_type === '' || !valid_date($hire_date) || is_future_date($hire_date)) {
        echo json_encode(['success' => false, 'message' => 'Please provide valid staff type and hire date']);
        return;
    }

    if ($department_id > 0 && !record_exists('departments', 'dept_id', $department_id)) {
        echo json_encode(['success' => false, 'message' => 'Selected department does not exist']);
        return;
    }
    
    $sql = "INSERT INTO hospital_staff (first_name, last_name, email, phone, staff_type, department_id, shift_timings, hire_date) 
            VALUES (?, ?, ?, ?, ?, NULLIF(?, 0), ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssiss", $first_name, $last_name, $email, $phone, $staff_type, $department_id, $shift_timings, $hire_date);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Staff member added successfully']);
    } else {
        $message = 'Error adding staff member: ' . $stmt->error;
        if ((int)$stmt->errno === 1062) {
            $message = 'A staff member with this email already exists';
        }
        echo json_encode(['success' => false, 'message' => $message]);
    }
}

function get_staff() {
    global $conn;
    
    $sql = "SELECT hs.*, d.dept_name FROM hospital_staff hs 
            LEFT JOIN departments d ON hs.department_id = d.dept_id 
            ORDER BY hs.staff_id DESC";
    $result = $conn->query($sql);
    $staff = [];
    
    while ($row = $result->fetch_assoc()) {
        $staff[] = $row;
    }
    
    echo json_encode(['success' => true, 'data' => $staff]);
}

function get_departments() {
    global $conn;

    $sql = "SELECT dept_id, dept_name FROM departments ORDER BY dept_name ASC";
    $result = $conn->query($sql);
    $departments = [];

    while ($row = $result->fetch_assoc()) {
        $departments[] = $row;
    }

    echo json_encode(['success' => true, 'data' => $departments]);
}

function update_staff() {
    global $conn;
    
    $data = get_request_data();
    $staff_id = isset($data['staff_id']) ? (int)$data['staff_id'] : 0;
    $first_name = clean_text($data['first_name'] ?? '', 50);
    $last_name = clean_text($data['last_name'] ?? '', 50);
    $email = clean_text($data['email'] ?? '', 100);
    $phone = clean_text($data['phone'] ?? '', 20);
    $staff_type = clean_text($data['staff_type'] ?? '', 50);
    $department_id = isset($data['department_id']) && $data['department_id'] !== '' ? (int)$data['department_id'] : 0;
    $shift_timings = clean_text($data['shift_timings'] ?? '', 100);
    $availability = clean_text($data['availability'] ?? 'Available', 20);

    if ($staff_id <= 0 || !record_exists('hospital_staff', 'staff_id', $staff_id)) {
        echo json_encode(['success' => false, 'message' => 'Invalid staff member selected']);
        return;
    }

    if (!validate_person_fields($first_name, $last_name, $email, $phone, 'staff')) {
        return;
    }

    if ($staff_type === '' || !valid_enum($availability, ['Available', 'On Leave', 'Off Duty'])) {
        echo json_encode(['success' => false, 'message' => 'Please provide valid staff details']);
        return;
    }

    if ($department_id > 0 && !record_exists('departments', 'dept_id', $department_id)) {
        echo json_encode(['success' => false, 'message' => 'Selected department does not exist']);
        return;
    }
    
    $sql = "UPDATE hospital_staff
            SET first_name = ?, last_name = ?, email = ?, phone = ?, staff_type = ?, department_id = NULLIF(?, 0), shift_timings = ?, availability = ?
            WHERE staff_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssissi", $first_name, $last_name, $email, $phone, $staff_type, $department_id, $shift_timings, $availability, $staff_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Staff member updated successfully']);
    } else {
        $message = 'Error updating staff member: ' . $stmt->error;
        if ((int)$stmt->errno === 1062) {
            $message = 'A staff member with this email already exists';
        }
        echo json_encode(['success' => false, 'message' => $message]);
    }
}

function delete_staff() {
    global $conn;
    
    $data = json_decode(file_get_contents("php://input"), true);
    $staff_id = $data['staff_id'] ?? 0;
    
    $sql = "DELETE FROM hospital_staff WHERE staff_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $staff_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Staff member deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error deleting staff member']);
    }
}

// Room Management Functions
function add_room() {
    global $conn;
    
    $data = get_request_data();
    $room_number = clean_text($data['room_number'] ?? '', 20);
    $floor_number = isset($data['floor_number']) ? (int)$data['floor_number'] : 0;
    $department_id = isset($data['department_id']) && $data['department_id'] !== '' ? (int)$data['department_id'] : null;
    $room_type = clean_text($data['room_type'] ?? '', 50);
    $bed_count = isset($data['bed_count']) ? (int)$data['bed_count'] : 0;

    if ($room_number === '' || !preg_match('/^[A-Za-z0-9-]{1,20}$/', $room_number) || $floor_number <= 0 || $bed_count <= 0 || $room_type === '') {
        echo json_encode(['success' => false, 'message' => 'Please provide valid room details']);
        return;
    }

    if ($department_id !== null && $department_id > 0 && !record_exists('departments', 'dept_id', $department_id)) {
        echo json_encode(['success' => false, 'message' => 'Selected department does not exist']);
        return;
    }
    
    $sql = "INSERT INTO hospital_rooms (room_number, floor_number, department_id, room_type, bed_count) 
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssisi", $room_number, $floor_number, $department_id, $room_type, $bed_count);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Room added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding room']);
    }
}

function get_rooms() {
    global $conn;
    
    $sql = "SELECT hr.*, d.dept_name FROM hospital_rooms hr 
            LEFT JOIN departments d ON hr.department_id = d.dept_id 
            ORDER BY hr.floor_number, hr.room_number";
    $result = $conn->query($sql);
    $rooms = [];
    
    while ($row = $result->fetch_assoc()) {
        $rooms[] = $row;
    }
    
    echo json_encode(['success' => true, 'data' => $rooms]);
}

function update_room() {
    global $conn;
    
    $data = get_request_data();
    $room_id = isset($data['room_id']) ? (int)$data['room_id'] : 0;
    $room_number = clean_text($data['room_number'] ?? '', 20);
    $floor_number = isset($data['floor_number']) ? (int)$data['floor_number'] : 0;
    $department_id = isset($data['department_id']) && $data['department_id'] !== '' ? (int)$data['department_id'] : null;
    $room_type = clean_text($data['room_type'] ?? '', 50);
    $bed_count = isset($data['bed_count']) ? (int)$data['bed_count'] : 0;
    $occupied_beds = isset($data['occupied_beds']) ? (int)$data['occupied_beds'] : 0;
    $status = clean_text($data['status'] ?? 'Available', 20);

    if ($room_id <= 0 || !record_exists('hospital_rooms', 'room_id', $room_id)) {
        echo json_encode(['success' => false, 'message' => 'Invalid room selected']);
        return;
    }

    if ($room_number === '' || !preg_match('/^[A-Za-z0-9-]{1,20}$/', $room_number) || $floor_number <= 0 || $bed_count <= 0 || $occupied_beds < 0 || $occupied_beds > $bed_count || $room_type === '') {
        echo json_encode(['success' => false, 'message' => 'Please provide valid room details']);
        return;
    }

    if (!valid_enum($status, ['Available', 'Partially Occupied', 'Full', 'Maintenance'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid room status']);
        return;
    }

    if ($department_id !== null && $department_id > 0 && !record_exists('departments', 'dept_id', $department_id)) {
        echo json_encode(['success' => false, 'message' => 'Selected department does not exist']);
        return;
    }

    $sql = "UPDATE hospital_rooms
            SET room_number = ?, floor_number = ?, department_id = ?, room_type = ?, bed_count = ?, occupied_beds = ?, status = ?
            WHERE room_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siisiisi", $room_number, $floor_number, $department_id, $room_type, $bed_count, $occupied_beds, $status, $room_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Room updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating room']);
    }
}

function allocate_room() {
    global $conn;
    
    $data = json_decode(file_get_contents("php://input"), true);
    $patient_id = $data['patient_id'] ?? 0;
    $room_id = $data['room_id'] ?? 0;
    $bed_number = $data['bed_number'] ?? 0;
    
    $sql = "INSERT INTO room_allocations (patient_id, room_id, bed_number, admission_date) 
            VALUES (?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iii", $patient_id, $room_id, $bed_number);
    
    if ($stmt->execute()) {
        // Update room occupancy
        $conn->query("UPDATE hospital_rooms SET occupied_beds = occupied_beds + 1 WHERE room_id = " . $room_id);
        $room_result = $conn->query("SELECT room_number FROM hospital_rooms WHERE room_id = " . $room_id);
        $room = $room_result ? $room_result->fetch_assoc() : null;
        $roomNumber = $room['room_number'] ?? $room_id;
        $notification = send_patient_event_notification(
            $patient_id,
            "You have been admitted to room {$roomNumber}, bed {$bed_number}."
        );
        echo json_encode([
            'success' => true,
            'message' => build_notification_aware_message('Room allocated successfully', $notification),
            'notification' => $notification
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error allocating room']);
    }
}

function get_room_allocations() {
    global $conn;
    
    $patient_id = isset($_GET['patient_id']) ? intval($_GET['patient_id']) : 0;
    
    $sql = "SELECT ra.*, p.first_name AS patient_first_name, p.last_name AS patient_last_name, 
            hr.room_number, hr.floor_number, hr.room_type 
            FROM room_allocations ra 
            JOIN patients p ON ra.patient_id = p.patient_id 
            JOIN hospital_rooms hr ON ra.room_id = hr.room_id";
    
    if ($patient_id > 0) {
        $sql .= " WHERE ra.patient_id = " . $patient_id;
    }
    
    $sql .= " ORDER BY ra.admission_date DESC";
    $result = $conn->query($sql);
    $allocations = [];
    
    while ($row = $result->fetch_assoc()) {
        $allocations[] = $row;
    }
    
    echo json_encode(['success' => true, 'data' => $allocations]);
}

// Pagination: Get Patients with limit and offset
function getPatientsWithPagination() {
    global $conn;
    
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
    $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
    
    // Get total count
    $countResult = $conn->query("SELECT COUNT(*) as total FROM patients");
    $countRow = $countResult->fetch_assoc();
    $total = $countRow['total'];
    
    $sql = "SELECT * FROM patients ORDER BY patient_id DESC LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $patients = [];
    while ($row = $result->fetch_assoc()) {
        $patients[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'data' => $patients,
        'pagination' => [
            'total' => $total,
            'limit' => $limit,
            'offset' => $offset,
            'pages' => ceil($total / $limit)
        ]
    ]);
}

// Pagination: Get Appointments with pagination
function getAppointmentsWithPagination() {
    global $conn;
    
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
    $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
    
    $countResult = $conn->query("SELECT COUNT(*) as total FROM appointments");
    $countRow = $countResult->fetch_assoc();
    $total = $countRow['total'];
    
    $sql = "SELECT a.*, p.first_name AS patient_first_name, p.last_name AS patient_last_name, 
            d.first_name AS doctor_first_name, d.last_name AS doctor_last_name 
            FROM appointments a 
            JOIN patients p ON a.patient_id = p.patient_id 
            JOIN doctors d ON a.doctor_id = d.doctor_id 
            ORDER BY a.appointment_date DESC LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $appointments = [];
    while ($row = $result->fetch_assoc()) {
        $appointments[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'data' => $appointments,
        'pagination' => [
            'total' => $total,
            'limit' => $limit,
            'offset' => $offset,
            'pages' => ceil($total / $limit)
        ]
    ]);
}

// Advanced Search: Search patients by multiple criteria
function searchPatients() {
    global $conn;
    
    $search = isset($_GET['q']) ? sanitize_input($_GET['q']) : '';
    $filter = isset($_GET['filter']) ? sanitize_input($_GET['filter']) : '';
    
    $sql = "SELECT * FROM patients WHERE 
            (first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR phone LIKE ?)";
    
    $searchTerm = "%$search%";
    
    if ($filter && in_array($filter, ['Male', 'Female', 'Other'])) {
        $sql .= " AND gender = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $searchTerm, $searchTerm, $searchTerm, $searchTerm, $filter);
    } else {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $searchTerm, $searchTerm, $searchTerm, $searchTerm);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $patients = [];
    while ($row = $result->fetch_assoc()) {
        $patients[] = $row;
    }
    
    echo json_encode(['success' => true, 'data' => $patients]);
}

// Export to CSV
function exportToCSV() {
    global $conn;
    
    $table = isset($_GET['table']) ? sanitize_input($_GET['table']) : 'patients';
    
    // Validate table name
    $allowed_tables = ['patients', 'doctors', 'appointments', 'medical_records', 'billing', 'prescriptions'];
    if (!in_array($table, $allowed_tables)) {
        echo json_encode(['success' => false, 'message' => 'Invalid table']);
        return;
    }
    
    $sql = "SELECT * FROM $table";
    $result = $conn->query($sql);
    
    if (!$result) {
        echo json_encode(['success' => false, 'message' => 'Query error']);
        return;
    }
    
    $filename = $table . '_export_' . date('Y-m-d_H-i-s') . '.csv';
    
    // Create CSV data
    $csv_data = '';
    
    // Add headers
    $fields = $result->fetch_fields();
    $headers = [];
    foreach ($fields as $field) {
        $headers[] = $field->name;
    }
    $csv_data .= implode(",", $headers) . "\n";
    
    // Add data rows
    while ($row = $result->fetch_assoc()) {
        $values = [];
        foreach ($row as $value) {
            $values[] = '"' . str_replace('"', '""', $value) . '"';
        }
        $csv_data .= implode(",", $values) . "\n";
    }
    
    // Return CSV for download
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    echo $csv_data;
    exit;
}

// Staff Shifts: Get shifts for a staff member
function getStaffShifts() {
    global $conn;
    
    $staff_id = isset($_GET['staff_id']) ? (int)$_GET['staff_id'] : 0;
    
    $sql = "SELECT * FROM staff_shifts WHERE staff_id = ? ORDER BY shift_date DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $staff_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $shifts = [];
    while ($row = $result->fetch_assoc()) {
        $shifts[] = $row;
    }
    
    echo json_encode(['success' => true, 'data' => $shifts]);
}

// Staff Shifts: Add a new shift
function addStaffShift() {
    global $conn;
    
    $data = json_decode(file_get_contents("php://input"), true);
    $staff_id = $data['staff_id'] ?? 0;
    $shift_name = $data['shift_name'] ?? '';
    $start_time = $data['start_time'] ?? '';
    $end_time = $data['end_time'] ?? '';
    $shift_date = $data['shift_date'] ?? '';
    
    $sql = "INSERT INTO staff_shifts (staff_id, shift_name, start_time, end_time, shift_date) 
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issss", $staff_id, $shift_name, $start_time, $end_time, $shift_date);
    
    if ($stmt->execute()) {
        logAuditAction('INSERT', 'staff_shifts', $stmt->insert_id, null, json_encode($data));
        echo json_encode(['success' => true, 'message' => 'Shift added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding shift']);
    }
}

// Audit Logs: Get audit logs
function getAuditLogs() {
    global $conn;
    
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
    
    $sql = "SELECT * FROM audit_logs ORDER BY timestamp DESC LIMIT ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $logs = [];
    while ($row = $result->fetch_assoc()) {
        $logs[] = $row;
    }
    
    echo json_encode(['success' => true, 'data' => $logs]);
}

// Audit Logs: Log an action
function logAuditAction($action = '', $table_name = '', $record_id = 0, $old_values = null, $new_values = null) {
    global $conn;
    
    $data = json_decode(file_get_contents("php://input"), true);
    $action = $action ?: ($data['action'] ?? '');
    $table_name = $table_name ?: ($data['table_name'] ?? '');
    $record_id = $record_id ?: ($data['record_id'] ?? 0);
    $new_values = $new_values ?: json_encode($data['new_values'] ?? []);
    $old_values = $old_values ?: json_encode($data['old_values'] ?? []);
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    
    if ($action && $table_name) {
        $sql = "INSERT INTO audit_logs (user_id, action, table_name, record_id, old_values, new_values) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issis", $user_id, $action, $table_name, $record_id, $old_values);
        $stmt->bind_param("issis", $user_id, $action, $table_name, $record_id, $old_values);
        $stmt->execute();
        
        if ($_GET['action'] ?? false === 'log_action') {
            echo json_encode(['success' => true, 'message' => 'Action logged']);
        }
    }
}

function discharge_patient() {
    global $conn;
    
    $data = json_decode(file_get_contents("php://input"), true);
    $allocation_id = $data['allocation_id'] ?? 0;
    
    // Get the allocation details
    $result = $conn->query("SELECT patient_id, room_id FROM room_allocations WHERE allocation_id = " . $allocation_id);
    $allocation = $result->fetch_assoc();
    
    $sql = "UPDATE room_allocations SET status = 'Discharged', discharge_date = NOW() WHERE allocation_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $allocation_id);
    
    if ($stmt->execute()) {
        // Update room occupancy
        $conn->query("UPDATE hospital_rooms SET occupied_beds = occupied_beds - 1 WHERE room_id = " . $allocation['room_id']);
        $notification = send_patient_event_notification(
            $allocation['patient_id'] ?? 0,
            "You have been discharged successfully. We wish you a speedy recovery."
        );
        echo json_encode([
            'success' => true,
            'message' => build_notification_aware_message('Patient discharged successfully', $notification),
            'notification' => $notification
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error discharging patient']);
    }
}

// Get single patient
function getPatient() {
    global $conn;
    $patient_id = isset($_GET['patient_id']) ? (int)$_GET['patient_id'] : 0;
    
    $sql = "SELECT * FROM patients WHERE patient_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $patient_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $patient = $result->fetch_assoc();
        echo json_encode(['success' => true, 'data' => $patient]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Patient not found']);
    }
}

// Get single doctor
function getDoctor() {
    global $conn;
    $doctor_id = isset($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : 0;
    
    $sql = "SELECT * FROM doctors WHERE doctor_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $doctor_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $doctor = $result->fetch_assoc();
        echo json_encode(['success' => true, 'data' => $doctor]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Doctor not found']);
    }
}

// Get single staff member
function getStaffMember() {
    global $conn;
    $staff_id = isset($_GET['staff_id']) ? (int)$_GET['staff_id'] : 0;
    
    $sql = "SELECT hs.*, d.dept_name
            FROM hospital_staff hs
            LEFT JOIN departments d ON hs.department_id = d.dept_id
            WHERE hs.staff_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $staff_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $staff = $result->fetch_assoc();
        echo json_encode(['success' => true, 'data' => $staff]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Staff member not found']);
    }
}

// Update billing status to paid
function updateBillingStatus() {
    global $conn;
    
    $data = get_request_data();
    $bill_id = isset($data['bill_id']) ? (int)$data['bill_id'] : 0;
    $payment_status = isset($data['payment_status']) ? clean_text($data['payment_status'], 20) : 'Paid';
    $payment_date = isset($data['payment_date']) ? clean_text($data['payment_date'], 10) : date('Y-m-d');
    
    if ($bill_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid bill ID']);
        return;
    }

    if (!valid_enum($payment_status, ['Paid', 'Pending', 'Overdue'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid payment status']);
        return;
    }

    if (!valid_date($payment_date)) {
        echo json_encode(['success' => false, 'message' => 'Invalid payment date']);
        return;
    }
    
    // First, verify the bill exists
    $verify_sql = "SELECT bill_id FROM billing WHERE bill_id = ?";
    $verify_stmt = $conn->prepare($verify_sql);
    $verify_stmt->bind_param("i", $bill_id);
    $verify_stmt->execute();
    $verify_result = $verify_stmt->get_result();
    
    if ($verify_result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Bill not found']);
        return;
    }
    
    // Update the billing status
    $sql = "UPDATE billing SET payment_status = ?, paid_date = ? WHERE bill_id = ?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
        return;
    }
    
    $stmt->bind_param("ssi", $payment_status, $payment_date, $bill_id);
    
    try {
        $executed = $stmt->execute();
    } catch (mysqli_sql_exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error updating bill: ' . $e->getMessage()]);
        $stmt->close();
        return;
    }

    if ($executed) {
        // Activity logging must not break the billing update flow if the audit table is missing.
        try {
            log_admin_activity('UPDATE_BILLING', "Updated billing status for bill ID: $bill_id to $payment_status", $bill_id);
        } catch (Throwable $e) {
            error_log('Billing activity log skipped: ' . $e->getMessage());
        }

        $patient_result = $conn->query("SELECT patient_id, amount FROM billing WHERE bill_id = " . $bill_id);
        $bill = $patient_result ? $patient_result->fetch_assoc() : null;
        $formattedPaymentDate = $payment_date;
        $formattedAmount = number_format((float)($bill['amount'] ?? 0), 2);
        $notification = send_patient_event_notification(
            $bill['patient_id'] ?? 0,
            "Your bill payment status is now {$payment_status}. Amount: Rs. {$formattedAmount}. Date: {$formattedPaymentDate}."
        );
        echo json_encode([
            'success' => true,
            'message' => build_notification_aware_message('Bill status updated successfully', $notification),
            'bill_id' => $bill_id,
            'notification' => $notification
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating bill: ' . $conn->error]);
    }
    
    $stmt->close();
}

// ========== ADMIN SECURITY FUNCTIONS ==========

// Get admin activity logs
function getAdminActivityLogs() {
    global $conn;
    
    if (!verify_admin_session()) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        return;
    }
    
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;
    $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
    
    $sql = "SELECT * FROM admin_activity_logs ORDER BY timestamp DESC LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $logs = [];
    while ($row = $result->fetch_assoc()) {
        $logs[] = $row;
    }
    
    echo json_encode(['success' => true, 'data' => $logs]);
}

// Get login attempts
function getLoginAttempts() {
    global $conn;
    
    if (!verify_admin_session()) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        return;
    }
    
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;
    $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
    
    $sql = "SELECT * FROM login_attempts ORDER BY attempt_time DESC LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $attempts = [];
    while ($row = $result->fetch_assoc()) {
        $attempts[] = $row;
    }
    
    echo json_encode(['success' => true, 'data' => $attempts]);
}

// Get security dashboard data
function getSecurityDashboard() {
    global $conn;
    
    if (!verify_admin_session()) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        return;
    }
    
    // Get failed login attempts last 24 hours
    $sql = "SELECT COUNT(*) as failed_logins FROM login_attempts 
            WHERE status = 'failed' AND attempt_time > DATE_SUB(NOW(), INTERVAL 24 HOUR)";
    $result = $conn->query($sql);
    $failed_logins = $result->fetch_assoc()['failed_logins'] ?? 0;
    
    // Get admin activities last 24 hours
    $sql = "SELECT COUNT(*) as admin_actions FROM admin_activity_logs 
            WHERE timestamp > DATE_SUB(NOW(), INTERVAL 24 HOUR)";
    $result = $conn->query($sql);
    $admin_actions = $result->fetch_assoc()['admin_actions'] ?? 0;
    
    // Get unique IPs last 24 hours
    $sql = "SELECT COUNT(DISTINCT ip_address) as unique_ips FROM login_attempts 
            WHERE attempt_time > DATE_SUB(NOW(), INTERVAL 24 HOUR)";
    $result = $conn->query($sql);
    $unique_ips = $result->fetch_assoc()['unique_ips'] ?? 0;
    
    // Get blocked IPs
    $sql = "SELECT COUNT(*) as blocked_count FROM login_attempts 
            WHERE status = 'blocked' AND attempt_time > DATE_SUB(NOW(), INTERVAL 24 HOUR)";
    $result = $conn->query($sql);
    $blocked_ips = $result->fetch_assoc()['blocked_count'] ?? 0;
    
    echo json_encode([
        'success' => true,
        'data' => [
            'failed_logins' => $failed_logins,
            'admin_actions' => $admin_actions,
            'unique_ips' => $unique_ips,
            'blocked_ips' => $blocked_ips
        ]
    ]);
}

function getNotificationSettings() {
    if (!verify_admin_session() && !is_local_request()) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        return;
    }

    echo json_encode(['success' => true, 'data' => get_public_notification_settings()]);
}

function saveNotificationSettings() {
    if (!verify_admin_session() && !is_local_request()) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        return;
    }

    $data = json_decode(file_get_contents("php://input"), true);
    $existing = get_notification_settings();
    $settings = [
        'enabled' => !empty($data['enabled']),
        'provider' => sanitize_input($data['provider'] ?? 'twilio'),
        'channel' => sanitize_input($data['channel'] ?? 'sms'),
        'email_enabled' => !empty($data['email_enabled']),
        'email_from_address' => trim($data['email_from_address'] ?? '') !== '' ? trim($data['email_from_address']) : ($existing['email_from_address'] ?? EMAIL_FROM_ADDRESS),
        'email_from_name' => trim($data['email_from_name'] ?? '') !== '' ? trim($data['email_from_name']) : ($existing['email_from_name'] ?? EMAIL_FROM_NAME),
        'email_smtp_host' => trim($data['email_smtp_host'] ?? ''),
        'email_smtp_port' => (int)($data['email_smtp_port'] ?? ($existing['email_smtp_port'] ?? EMAIL_SMTP_PORT)),
        'email_smtp_username' => trim($data['email_smtp_username'] ?? ''),
        'email_smtp_password' => trim($data['email_smtp_password'] ?? '') !== '' ? trim($data['email_smtp_password']) : ($existing['email_smtp_password'] ?? EMAIL_SMTP_PASSWORD),
        'email_smtp_encryption' => trim($data['email_smtp_encryption'] ?? '') !== '' ? trim($data['email_smtp_encryption']) : ($existing['email_smtp_encryption'] ?? EMAIL_SMTP_ENCRYPTION),
        'twilio_account_sid' => trim($data['twilio_account_sid'] ?? ''),
        'twilio_auth_token' => trim($data['twilio_auth_token'] ?? '') !== '' ? trim($data['twilio_auth_token']) : ($existing['twilio_auth_token'] ?? ''),
        'twilio_sms_from' => trim($data['twilio_sms_from'] ?? ''),
        'twilio_whatsapp_from' => trim($data['twilio_whatsapp_from'] ?? ''),
        'sim_gateway_url' => trim($data['sim_gateway_url'] ?? '') !== '' ? trim($data['sim_gateway_url']) : ($existing['sim_gateway_url'] ?? SIM_GATEWAY_URL),
        'sim_gateway_api_key' => trim($data['sim_gateway_api_key'] ?? '') !== '' ? trim($data['sim_gateway_api_key']) : ($existing['sim_gateway_api_key'] ?? ''),
        'sim_gateway_device_id' => trim($data['sim_gateway_device_id'] ?? '')
    ];

    if (save_notification_settings($settings)) {
        log_admin_activity('SAVE_NOTIFICATION_SETTINGS', 'Updated patient registration notification settings');
        echo json_encode(['success' => true, 'message' => 'Notification settings saved successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to save notification settings']);
    }
}

function sendTestEmail() {
    if (!verify_admin_session() && !is_local_request()) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        return;
    }

    $settings = get_notification_settings();
    if (empty($settings['email_enabled'])) {
        echo json_encode(['success' => false, 'message' => 'Email notifications are disabled']);
        return;
    }

    $recipient = trim((string)($settings['email_from_address'] ?? ''));
    if ($recipient === '' || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Configure a valid sender email address first']);
        return;
    }

    $subject = 'HMS Test Email';
    $body = "This is a test email from HMS.\n\n"
        . 'Time: ' . date('Y-m-d H:i:s') . "\n"
        . 'SMTP Host: ' . trim((string)($settings['email_smtp_host'] ?? 'PHP mail()')) . "\n"
        . 'From: ' . $recipient . "\n";

    $result = send_email_message($recipient, $subject, $body);

    if (!empty($result['success'])) {
        echo json_encode(['success' => true, 'message' => 'Test email sent to ' . $recipient]);
    } else {
        echo json_encode(['success' => false, 'message' => $result['message'] ?? 'Failed to send test email', 'details' => $result]);
    }
}
?>
