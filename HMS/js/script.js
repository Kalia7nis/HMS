// API Base URL
const API_BASE = './php/api.php';

// Initialize dark mode on page load
function initializeDarkMode() {
    const isDarkMode = localStorage.getItem('darkMode') === 'true';
    if (isDarkMode) {
        document.body.classList.add('dark-mode');
    }
    updateDarkModeToggleText(isDarkMode);
}

function updateDarkModeToggleText(isDarkMode) {
    const label = isDarkMode ? 'Light Mode' : 'Dark Mode';
    document.querySelectorAll('[id*="darkModeToggle"], [class*="dark-mode-btn"]').forEach(toggle => {
        toggle.textContent = label;
    });
}

function getElementByIds(ids) {
    const list = Array.isArray(ids) ? ids : [ids];
    return list.map(id => document.getElementById(id)).find(Boolean) || null;
}

function getFieldValue(ids, trim = true) {
    const element = getElementByIds(ids);
    if (!element) return '';

    const value = element.value == null ? '' : String(element.value);
    return trim ? value.trim() : value;
}

function focusField(ids) {
    const element = getElementByIds(ids);
    if (element && typeof element.focus === 'function') {
        element.focus();
    }
}

function reportFormValidity(formIds) {
    const form = getElementByIds(formIds);
    if (!form || typeof form.reportValidity !== 'function') {
        return true;
    }

    return form.reportValidity();
}

function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function normalizePhone(phone) {
    return phone.replace(/[\s()+-]/g, '');
}

function isValidPhone(phone) {
    return /^\d{7,15}$/.test(normalizePhone(phone));
}

function isValidName(name) {
    return /^[A-Za-z][A-Za-z\s.'-]{1,49}$/.test(name);
}

function isValidDateValue(value) {
    if (!value) return false;
    const date = new Date(`${value}T00:00:00`);
    return !Number.isNaN(date.getTime());
}

function isFutureDate(value) {
    if (!isValidDateValue(value)) return false;

    const selectedDate = new Date(`${value}T00:00:00`);
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    return selectedDate > today;
}

function isPastDate(value) {
    if (!isValidDateValue(value)) return false;

    const selectedDate = new Date(`${value}T00:00:00`);
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    return selectedDate < today;
}

function isPastAppointment(dateValue, timeValue) {
    if (!dateValue || !timeValue) return false;
    const appointmentDate = new Date(`${dateValue}T${timeValue}`);
    return !Number.isNaN(appointmentDate.getTime()) && appointmentDate < new Date();
}

function showValidationError(message, fieldIds) {
    showAlert(message, 'error');
    focusField(fieldIds);
}

function applyInputValidationRules() {
    const assignAttributes = (ids, attributes) => {
        const element = getElementByIds(ids);
        if (!element) return;

        Object.entries(attributes).forEach(([key, value]) => {
            if (value !== null && value !== undefined) {
                element.setAttribute(key, value);
            }
        });
    };

    const today = new Date().toISOString().split('T')[0];

    [
        'patientFirstName', 'patientLastName', 'doctorFirstName', 'doctorLastName',
        'staffFirstName', 'staffLastName', 'firstName', 'lastName'
    ].forEach(id => assignAttributes(id, {
        maxlength: '50',
        pattern: "[A-Za-z][A-Za-z\\s.'-]{1,49}",
        title: 'Use 2-50 letters and common name characters only'
    }));

    [
        'patientPhone', 'doctorPhone', 'staffPhone', 'phone'
    ].forEach(id => assignAttributes(id, {
        maxlength: '20',
        pattern: '[0-9+()\\s-]{7,20}',
        title: 'Enter a valid phone number'
    }));

    [
        'patientDOB', 'medicalRecordDate', 'orderDate', 'labOrderDate', 'issueDate',
        'prescIssueDate', 'staffHireDate', 'hireDate'
    ].forEach(id => assignAttributes(id, { max: today }));

    assignAttributes('billingDueDate', { min: today });
    assignAttributes('appointmentDate', { min: today });
    assignAttributes(['billingAmount'], { min: '0.01', step: '0.01' });
    assignAttributes(['bedCount', 'bedNumberInput'], { min: '1', step: '1' });
    assignAttributes(['floorNumber'], { min: '1', step: '1' });
    assignAttributes(['roomNumber'], { maxlength: '20' });
    assignAttributes(['doctorLicense'], { maxlength: '50' });
    assignAttributes(['billingServiceType', 'medicationName', 'testName'], { maxlength: '100' });
}

// Toggle dark mode
function toggleDarkMode() {
    const body = document.body;
    const isDarkMode = !body.classList.contains('dark-mode');
    
    if (isDarkMode) {
        body.classList.add('dark-mode');
        localStorage.setItem('darkMode', 'true');
    } else {
        body.classList.remove('dark-mode');
        localStorage.setItem('darkMode', 'false');
    }
    
    updateDarkModeToggleText(isDarkMode);
}

// Initialize the application
document.addEventListener('DOMContentLoaded', function() {
    initializeDarkMode();
    applyInputValidationRules();
    
    const currentPage = document.body.getAttribute('data-page');
    
    if (currentPage === 'login') {
        initLoginPage();
    } else if (currentPage === 'dashboard') {
        loadDashboardStats();
    } else if (currentPage === 'patients') {
        loadPatients();
    } else if (currentPage === 'doctors') {
        loadDoctors();
    } else if (currentPage === 'appointments') {
        loadAppointments();
    } else if (currentPage === 'medical-records') {
        loadMedicalRecords();
    } else if (currentPage === 'billing') {
        initBillingPage();
    } else if (currentPage === 'prescriptions') {
        loadPrescriptions();
    } else if (currentPage === 'lab-tests') {
        loadLabTests();
    } else if (currentPage === 'staff') {
        loadStaff();
    } else if (currentPage === 'rooms') {
        loadRooms();
    }
});

// Login Page
function initLoginPage() {
    const form = document.getElementById('loginForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            handleLogin();
        });
    }
}

function handleLogin() {
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value.trim();

    if (!username || !password) {
        showAlert('Please enter username and password', 'error');
        return;
    }

    const data = {
        username: username,
        password: password
    };

    fetch(`${API_BASE}?action=login`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Login successful!', 'success');
            setTimeout(() => {
                window.location.href = 'dashboard.html';
            }, 1000);
        } else {
            showAlert(data.message || 'Login failed', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('An error occurred during login', 'error');
    });
}

// Logout
function handleLogout() {
    fetch(`${API_BASE}?action=logout`, {
        method: 'POST'
    })
    .then(() => {
        window.location.href = 'index.html';
    })
    .catch(error => console.error('Error:', error));
}

// Dashboard
function loadDashboardStats() {
    fetch(`${API_BASE}?action=get_dashboard_stats`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const stats = data.data;
                // Update stat cards with smooth animation
                const totalPatientsEl = document.getElementById('totalPatients');
                const totalDoctorsEl = document.getElementById('totalDoctors');
                const totalAppointmentsEl = document.getElementById('totalAppointments');
                const totalRevenueEl = document.getElementById('totalRevenue');
                const controlCenterPatientsEl = document.getElementById('controlCenterPatients');
                const controlCenterDoctorsEl = document.getElementById('controlCenterDoctors');
                const controlCenterAppointmentsEl = document.getElementById('controlCenterAppointments');
                const controlCenterRevenueEl = document.getElementById('controlCenterRevenue');
                
                if (totalPatientsEl) totalPatientsEl.textContent = stats.total_patients || 0;
                if (totalDoctorsEl) totalDoctorsEl.textContent = stats.total_doctors || 0;
                if (totalAppointmentsEl) totalAppointmentsEl.textContent = stats.total_appointments || 0;
                if (totalRevenueEl) totalRevenueEl.textContent = parseFloat(stats.total_revenue || 0).toFixed(2);
                if (controlCenterPatientsEl) controlCenterPatientsEl.textContent = stats.total_patients || 0;
                if (controlCenterDoctorsEl) controlCenterDoctorsEl.textContent = stats.total_doctors || 0;
                if (controlCenterAppointmentsEl) controlCenterAppointmentsEl.textContent = stats.total_appointments || 0;
                if (controlCenterRevenueEl) controlCenterRevenueEl.textContent = parseFloat(stats.total_revenue || 0).toFixed(0);
            }
        })
        .catch(error => console.error('Error loading dashboard stats:', error));
}

// Patients Management
function loadPatients() {
    fetch(`${API_BASE}?action=get_patients`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayPatients(data.data);
            }
        })
        .catch(error => console.error('Error:', error));
}

function displayPatients(patients) {
    const tbody = document.getElementById('patientTableBody');
    if (!tbody) return;

    tbody.innerHTML = '';

    if (patients.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center">No patients found</td></tr>';
        return;
    }

    patients.forEach(patient => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${patient.patient_id}</td>
            <td>${patient.first_name} ${patient.last_name}</td>
            <td>${patient.email}</td>
            <td>${patient.phone}</td>
            <td>${patient.gender}</td>
            <td>${patient.blood_group || 'N/A'}</td>
            <td>
                <div class="action-buttons">
                    <button class="btn btn-info btn-sm" onclick="editPatient(${patient.patient_id})">Edit</button>
                    <button class="btn btn-danger btn-sm" onclick="deletePatient(${patient.patient_id})">Delete</button>
                </div>
            </td>
        `;
        tbody.appendChild(row);
    });
}

function addPatient() {
    const modal = document.getElementById('patientModal');
    if (modal) {
        document.getElementById('patientForm').reset();
        document.getElementById('patientId').value = '';
        document.getElementById('modalTitle').textContent = 'Add New Patient';
        modal.classList.add('show');
    }
}

function editPatient(patientId) {
    // Fetch patient data and populate form
    fetch(`${API_BASE}?action=get_patient&patient_id=${patientId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const patient = data.data;
                document.getElementById('patientId').value = patient.patient_id;
                if (document.getElementById('patientFirstName')) document.getElementById('patientFirstName').value = patient.first_name;
                if (document.getElementById('patientLastName')) document.getElementById('patientLastName').value = patient.last_name;
                if (document.getElementById('patientEmail')) document.getElementById('patientEmail').value = patient.email;
                if (document.getElementById('patientPhone')) document.getElementById('patientPhone').value = patient.phone;
                if (document.getElementById('patientDOB')) document.getElementById('patientDOB').value = patient.date_of_birth;
                if (document.getElementById('patientGender')) document.getElementById('patientGender').value = patient.gender;
                if (document.getElementById('patientBloodGroup')) document.getElementById('patientBloodGroup').value = patient.blood_group;
                if (document.getElementById('patientAddress')) document.getElementById('patientAddress').value = patient.address;
                if (document.getElementById('modalTitle')) document.getElementById('modalTitle').textContent = 'Edit Patient';
                const modal = document.getElementById('patientModal');
                if (modal) modal.classList.add('show');
            }
        })
        .catch(error => console.error('Error fetching patient:', error));
}

function deletePatient(patientId) {
    if (confirm('Are you sure you want to delete this patient?')) {
        const data = { patient_id: patientId };

        fetch(`${API_BASE}?action=delete_patient`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Patient deleted successfully', 'success');
                loadPatients();
            } else {
                showAlert(data.message || 'Error deleting patient', 'error');
            }
        })
        .catch(error => console.error('Error:', error));
    }
}

function savePatient() {
    if (!reportFormValidity('patientForm')) {
        return;
    }

    const patientId = document.getElementById('patientId').value;
    const firstName = getFieldValue('patientFirstName');
    const lastName = getFieldValue('patientLastName');
    const email = getFieldValue('patientEmail');
    const phone = getFieldValue('patientPhone');
    const dateOfBirth = getFieldValue('patientDOB', false);
    const gender = getFieldValue('patientGender', false);
    const bloodGroup = getFieldValue('patientBloodGroup', false);
    const address = getFieldValue('patientAddress');

    if (!firstName || !lastName || !email || !phone || !dateOfBirth || !gender) {
        showValidationError('Please fill in all required patient fields', 'patientFirstName');
        return;
    }

    if (!isValidName(firstName) || !isValidName(lastName)) {
        showValidationError('Please enter valid patient names', ['patientFirstName', 'patientLastName']);
        return;
    }

    if (!isValidEmail(email)) {
        showValidationError('Please enter a valid email address', 'patientEmail');
        return;
    }

    if (!isValidPhone(phone)) {
        showValidationError('Please enter a valid phone number', 'patientPhone');
        return;
    }

    if (!isValidDateValue(dateOfBirth) || isFutureDate(dateOfBirth)) {
        showValidationError('Date of birth cannot be in the future', 'patientDOB');
        return;
    }

    const data = {
        first_name: firstName,
        last_name: lastName,
        email: email,
        phone: phone,
        date_of_birth: dateOfBirth,
        gender: gender,
        blood_group: bloodGroup,
        address: address
    };

    const action = patientId ? 'update_patient' : 'add_patient';
    if (patientId) data.patient_id = patientId;

    fetch(`${API_BASE}?action=${action}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(async response => {
        const raw = await response.text();
        let parsed;
        try {
            parsed = JSON.parse(raw);
        } catch (error) {
            throw new Error(raw || `Unexpected server response (${response.status})`);
        }

        if (!response.ok) {
            throw new Error(parsed.message || `Request failed (${response.status})`);
        }

        return parsed;
    })
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');
            closePatientModal();
            loadPatients();
        } else {
            showAlert(data.message || 'Error saving patient', 'error');
        }
    })
    .catch(error => {
        console.error('Error saving patient:', error);
        showAlert(error.message || 'Error saving patient', 'error');
    });
}

function closePatientModal() {
    const modal = document.getElementById('patientModal');
    if (modal) modal.classList.remove('show');
}

// Doctors Management
function loadDoctors() {
    fetch(`${API_BASE}?action=get_doctors`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayDoctors(data.data);
            }
        })
        .catch(error => console.error('Error:', error));
}

function displayDoctors(doctors) {
    const tbody = document.getElementById('doctorTableBody');
    if (!tbody) return;

    tbody.innerHTML = '';

    if (doctors.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center">No doctors found</td></tr>';
        return;
    }

    doctors.forEach(doctor => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${doctor.doctor_id}</td>
            <td>${doctor.first_name} ${doctor.last_name}</td>
            <td>${doctor.email}</td>
            <td>${doctor.phone}</td>
            <td>${doctor.specialization}</td>
            <td><span class="badge badge-${doctor.availability === 'Available' ? 'success' : 'warning'}">${doctor.availability}</span></td>
            <td>
                <div class="action-buttons">
                    <button class="btn btn-info btn-sm" onclick="editDoctor(${doctor.doctor_id})">Edit</button>
                    <button class="btn btn-danger btn-sm" onclick="deleteDoctor(${doctor.doctor_id})">Delete</button>
                </div>
            </td>
        `;
        tbody.appendChild(row);
    });
}

function addDoctor() {
    const modal = document.getElementById('doctorModal');
    if (modal) {
        document.getElementById('doctorForm').reset();
        document.getElementById('doctorId').value = '';
        document.getElementById('doctorModalTitle').textContent = 'Add New Doctor';
        modal.classList.add('show');
    }
}

function editDoctor(doctorId) {
    // Fetch doctor data and populate form
    fetch(`${API_BASE}?action=get_doctor&doctor_id=${doctorId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const doctor = data.data;
                document.getElementById('doctorId').value = doctor.doctor_id;
                if (document.getElementById('doctorFirstName')) document.getElementById('doctorFirstName').value = doctor.first_name;
                if (document.getElementById('doctorLastName')) document.getElementById('doctorLastName').value = doctor.last_name;
                if (document.getElementById('doctorEmail')) document.getElementById('doctorEmail').value = doctor.email;
                if (document.getElementById('doctorPhone')) document.getElementById('doctorPhone').value = doctor.phone;
                if (document.getElementById('doctorSpecialization')) document.getElementById('doctorSpecialization').value = doctor.specialization;
                if (document.getElementById('doctorAvailability')) document.getElementById('doctorAvailability').value = doctor.availability;
                if (document.getElementById('doctorModalTitle')) document.getElementById('doctorModalTitle').textContent = 'Edit Doctor';
                const modal = document.getElementById('doctorModal');
                if (modal) modal.classList.add('show');
            }
        })
        .catch(error => console.error('Error fetching doctor:', error));
}

function deleteDoctor(doctorId) {
    if (confirm('Are you sure you want to delete this doctor?')) {
        const data = { doctor_id: doctorId };

        fetch(`${API_BASE}?action=delete_doctor`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Doctor deleted successfully', 'success');
                loadDoctors();
            } else {
                showAlert(data.message || 'Error deleting doctor', 'error');
            }
        })
        .catch(error => console.error('Error:', error));
    }
}

function saveDoctor() {
    if (!reportFormValidity('doctorForm')) {
        return;
    }

    const doctorId = document.getElementById('doctorId').value;
    const data = {
        first_name: getFieldValue('doctorFirstName'),
        last_name: getFieldValue('doctorLastName'),
        email: getFieldValue('doctorEmail'),
        phone: getFieldValue('doctorPhone'),
        specialization: getFieldValue('doctorSpecialization', false),
        license_number: getFieldValue('doctorLicense'),
        availability: getFieldValue('doctorAvailability', false)
    };

    if (!data.first_name || !data.last_name || !data.email || !data.phone || !data.specialization || !data.license_number || !data.availability) {
        showValidationError('Please fill in all required doctor fields', 'doctorFirstName');
        return;
    }

    if (!isValidName(data.first_name) || !isValidName(data.last_name)) {
        showValidationError('Please enter valid doctor names', ['doctorFirstName', 'doctorLastName']);
        return;
    }

    if (!isValidEmail(data.email)) {
        showValidationError('Please enter a valid email address', 'doctorEmail');
        return;
    }

    if (!isValidPhone(data.phone)) {
        showValidationError('Please enter a valid phone number', 'doctorPhone');
        return;
    }

    const action = doctorId ? 'update_doctor' : 'add_doctor';
    if (doctorId) data.doctor_id = doctorId;

    fetch(`${API_BASE}?action=${action}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');
            closeDoctorModal();
            loadDoctors();
        } else {
            showAlert(data.message || 'Error saving doctor', 'error');
        }
    })
    .catch(error => console.error('Error:', error));
}

function closeDoctorModal() {
    const modal = document.getElementById('doctorModal');
    if (modal) modal.classList.remove('show');
}

// Appointments Management
function loadAppointments() {
    fetch(`${API_BASE}?action=get_appointments`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayAppointments(data.data);
            }
        })
        .catch(error => console.error('Error:', error));
}

function displayAppointments(appointments) {
    const tbody = document.getElementById('appointmentTableBody');
    if (!tbody) return;

    tbody.innerHTML = '';

    if (appointments.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center">No appointments found</td></tr>';
        return;
    }

    appointments.forEach(appointment => {
        const row = document.createElement('tr');
        const statusClass = {
            'Scheduled': 'info',
            'Completed': 'success',
            'Cancelled': 'danger',
            'No-show': 'warning'
        }[appointment.status] || 'primary';

        row.innerHTML = `
            <td>${appointment.appointment_id}</td>
            <td>${appointment.patient_first_name} ${appointment.patient_last_name}</td>
            <td>${appointment.doctor_first_name} ${appointment.doctor_last_name}</td>
            <td>${appointment.appointment_date}</td>
            <td>${appointment.appointment_time}</td>
            <td><span class="badge badge-${statusClass}">${appointment.status}</span></td>
            <td>
                <div class="action-buttons">
                    <button class="btn btn-info btn-sm" onclick="editAppointment(${appointment.appointment_id})">Edit</button>
                    <button class="btn btn-danger btn-sm" onclick="deleteAppointment(${appointment.appointment_id})">Delete</button>
                </div>
            </td>
        `;
        tbody.appendChild(row);
    });
}

function addAppointment() {
    const modal = document.getElementById('appointmentModal');
    if (modal) {
        document.getElementById('appointmentForm').reset();
        document.getElementById('appointmentId').value = '';
        document.getElementById('appointmentModalTitle').textContent = 'Add New Appointment';
        const primaryButton = modal.querySelector('.modal-footer .btn-primary');
        if (primaryButton) primaryButton.textContent = 'Schedule';
        Promise.all([loadPatientsForDropdown(), loadDoctorsForDropdown()]).finally(() => {
            modal.classList.add('show');
        });
    }
}

function loadPatientsForDropdown() {
    return fetch(`${API_BASE}?action=get_patients`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update all patient dropdowns
                const patientSelects = ['appointmentPatient', 'billingPatient', 'medicalRecordPatient'];
                patientSelects.forEach(selectId => {
                    const select = document.getElementById(selectId);
                    if (select) {
                        select.innerHTML = '<option value="">Select Patient</option>';
                        data.data.forEach(patient => {
                            const option = document.createElement('option');
                            option.value = patient.patient_id;
                            let name = '';
                            if (patient.first_name && patient.last_name) {
                                name = `${patient.first_name} ${patient.last_name}`;
                            } else if (patient.first_name) {
                                name = patient.first_name;
                            } else if (patient.last_name) {
                                name = patient.last_name;
                            } else if (patient.email) {
                                name = patient.email;
                            } else {
                                name = 'Unknown';
                            }
                            option.textContent = name;
                            select.appendChild(option);
                        });
                    }
                });
            }
        })
        .catch(error => console.error('Error loading patients:', error));
}

function loadDoctorsForDropdown() {
    return fetch(`${API_BASE}?action=get_doctors`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update all doctor dropdowns
                const doctorSelects = ['appointmentDoctor', 'medicalRecordDoctor'];
                
                doctorSelects.forEach(selectId => {
                    const select = document.getElementById(selectId);
                    if (select) {
                        select.innerHTML = '<option value="">Select Doctor</option>';
                        data.data.forEach(doctor => {
                            const option = document.createElement('option');
                            option.value = doctor.doctor_id;
                            option.textContent = `${doctor.first_name} ${doctor.last_name} (${doctor.specialization})`;
                            select.appendChild(option);
                        });
                    }
                });
            }
        })
        .catch(error => console.error('Error loading doctors:', error));
}

function editAppointment(appointmentId) {
    fetch(`${API_BASE}?action=get_appointment&appointment_id=${appointmentId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const appointment = data.data;
                Promise.all([loadPatientsForDropdown(), loadDoctorsForDropdown()]).then(() => {
                    document.getElementById('appointmentId').value = appointment.appointment_id;
                    if (document.getElementById('appointmentPatient')) document.getElementById('appointmentPatient').value = appointment.patient_id;
                    if (document.getElementById('appointmentDoctor')) document.getElementById('appointmentDoctor').value = appointment.doctor_id;
                    if (document.getElementById('appointmentDate')) document.getElementById('appointmentDate').value = appointment.appointment_date;
                    if (document.getElementById('appointmentTime')) document.getElementById('appointmentTime').value = appointment.appointment_time;
                    if (document.getElementById('appointmentReason')) document.getElementById('appointmentReason').value = appointment.reason || '';
                    if (document.getElementById('appointmentModalTitle')) document.getElementById('appointmentModalTitle').textContent = 'Edit Appointment';

                    const modal = document.getElementById('appointmentModal');
                    if (modal) {
                        const primaryButton = modal.querySelector('.modal-footer .btn-primary');
                        if (primaryButton) primaryButton.textContent = 'Update';
                        modal.classList.add('show');
                    }
                });
            } else {
                showAlert(data.message || 'Unable to load appointment', 'error');
            }
        })
        .catch(error => {
            console.error('Error fetching appointment:', error);
            showAlert('Error loading appointment', 'error');
        });
}

function deleteAppointment(appointmentId) {
    if (confirm('Are you sure you want to delete this appointment?')) {
        const data = { appointment_id: appointmentId };

        fetch(`${API_BASE}?action=delete_appointment`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Appointment deleted successfully', 'success');
                loadAppointments();
            } else {
                showAlert(data.message || 'Error deleting appointment', 'error');
            }
        })
        .catch(error => console.error('Error:', error));
    }
}

function saveAppointment() {
    if (!reportFormValidity('appointmentForm')) {
        return;
    }

    const appointmentId = document.getElementById('appointmentId').value;
    const data = {
        patient_id: getFieldValue('appointmentPatient', false),
        doctor_id: getFieldValue('appointmentDoctor', false),
        appointment_date: getFieldValue('appointmentDate', false),
        appointment_time: getFieldValue('appointmentTime', false),
        reason: getFieldValue('appointmentReason')
    };

    if (!data.patient_id || !data.doctor_id) {
        showValidationError('Please select both a patient and a doctor', 'appointmentPatient');
        return;
    }

    if (!isValidDateValue(data.appointment_date)) {
        showValidationError('Please choose a valid appointment date', 'appointmentDate');
        return;
    }

    if (!data.appointment_time) {
        showValidationError('Please choose a valid appointment time', 'appointmentTime');
        return;
    }

    if (isPastAppointment(data.appointment_date, data.appointment_time)) {
        showValidationError('Appointment date and time cannot be in the past', 'appointmentDate');
        return;
    }

    const action = appointmentId ? 'update_appointment' : 'add_appointment';
    if (appointmentId) data.appointment_id = appointmentId;

    fetch(`${API_BASE}?action=${action}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');
            closeAppointmentModal();
            loadAppointments();
        } else {
            showAlert(data.message || 'Error saving appointment', 'error');
        }
    })
    .catch(error => console.error('Error:', error));
}

function closeAppointmentModal() {
    const modal = document.getElementById('appointmentModal');
    if (modal) {
        modal.classList.remove('show');
        const primaryButton = modal.querySelector('.modal-footer .btn-primary');
        if (primaryButton) primaryButton.textContent = 'Schedule';
    }
}

// Medical Records
function loadMedicalRecords() {
    fetch(`${API_BASE}?action=get_medical_records`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayMedicalRecords(data.data);
            }
        })
        .catch(error => console.error('Error:', error));
}

function displayMedicalRecords(records) {
    const tbody = document.getElementById('medicalRecordTableBody');
    if (!tbody) return;

    tbody.innerHTML = '';

    if (records.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center">No medical records found</td></tr>';
        return;
    }

    records.forEach(record => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${record.record_id}</td>
            <td>${record.patient_first_name} ${record.patient_last_name}</td>
            <td>${record.doctor_first_name} ${record.doctor_last_name}</td>
            <td>${record.visit_date}</td>
            <td>${record.diagnosis || 'N/A'}</td>
            <td>
                <div class="action-buttons">
                    <button class="btn btn-info btn-sm" onclick="viewRecord(${record.record_id})">View</button>
                    <button class="btn btn-warning btn-sm" onclick="editMedicalRecord(${record.record_id})">Edit</button>
                </div>
            </td>
        `;
        tbody.appendChild(row);
    });
}

function addMedicalRecord() {
    const modal = document.getElementById('medicalRecordModal');
    if (modal) {
        document.getElementById('medicalRecordForm').reset();
        document.getElementById('medicalRecordId').value = '';
        document.getElementById('medicalRecordModalTitle').textContent = 'Add Medical Record';
        loadPatientsForDropdown();
        loadDoctorsForDropdown();
        modal.classList.add('show');
    }
}

function saveMedicalRecord() {
    if (!reportFormValidity('medicalRecordForm')) {
        return;
    }

    const medicalRecordId = document.getElementById('medicalRecordId').value;
    const data = {
        patient_id: getFieldValue('medicalRecordPatient', false),
        doctor_id: getFieldValue('medicalRecordDoctor', false),
        visit_date: getFieldValue('medicalRecordDate', false),
        diagnosis: getFieldValue('medicalRecordDiagnosis'),
        treatment: getFieldValue('medicalRecordTreatment'),
        prescription: getFieldValue('medicalRecordPrescription'),
        notes: getFieldValue('medicalRecordNotes')
    };

    if (!data.patient_id || !data.doctor_id || !data.visit_date || !data.diagnosis || !data.treatment) {
        showValidationError('Please complete the required medical record fields', 'medicalRecordPatient');
        return;
    }

    if (!isValidDateValue(data.visit_date) || isFutureDate(data.visit_date)) {
        showValidationError('Visit date cannot be in the future', 'medicalRecordDate');
        return;
    }

    const action = medicalRecordId ? 'update_medical_record' : 'add_medical_record';
    if (medicalRecordId) data.record_id = medicalRecordId;

    fetch(`${API_BASE}?action=${action}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');
            closeMedicalRecordModal();
            loadMedicalRecords();
        } else {
            showAlert(data.message || 'Error saving medical record', 'error');
        }
    })
    .catch(error => console.error('Error:', error));
}

function closeMedicalRecordModal() {
    const modal = document.getElementById('medicalRecordModal');
    if (modal) modal.classList.remove('show');
}

function viewRecord(recordId) {
    fetch(`${API_BASE}?action=get_medical_record&record_id=${recordId}`)
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                showAlert(data.message || 'Unable to load medical record', 'error');
                return;
            }

            const record = data.data;
            const details = document.getElementById('medicalRecordViewDetails');
            const modal = document.getElementById('medicalRecordViewModal');
            if (!details || !modal) return;

            details.innerHTML = `
                <div class="details-container">
                    <p><strong>Visit Date:</strong> ${record.visit_date || 'N/A'}</p>
                    <p><strong>Diagnosis:</strong> ${record.diagnosis || 'N/A'}</p>
                    <p><strong>Treatment:</strong> ${record.treatment || 'N/A'}</p>
                    <p><strong>Prescription:</strong> ${record.prescription || 'N/A'}</p>
                    <p><strong>Notes:</strong> ${record.notes || 'N/A'}</p>
                </div>
            `;
            modal.classList.add('show');
        })
        .catch(error => {
            console.error('Error fetching medical record:', error);
            showAlert('Error loading medical record', 'error');
        });
}

function editMedicalRecord(recordId) {
    Promise.all([loadPatientsForDropdown(), loadDoctorsForDropdown()]).then(() => {
        fetch(`${API_BASE}?action=get_medical_record&record_id=${recordId}`)
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    showAlert(data.message || 'Unable to load medical record', 'error');
                    return;
                }

                const record = data.data;
                document.getElementById('medicalRecordId').value = record.record_id;
                document.getElementById('medicalRecordPatient').value = record.patient_id;
                document.getElementById('medicalRecordDoctor').value = record.doctor_id;
                document.getElementById('medicalRecordDate').value = record.visit_date || '';
                document.getElementById('medicalRecordDiagnosis').value = record.diagnosis || '';
                document.getElementById('medicalRecordTreatment').value = record.treatment || '';
                document.getElementById('medicalRecordPrescription').value = record.prescription || '';
                document.getElementById('medicalRecordNotes').value = record.notes || '';
                document.getElementById('medicalRecordModalTitle').textContent = 'Edit Medical Record';
                const modal = document.getElementById('medicalRecordModal');
                if (modal) modal.classList.add('show');
            })
            .catch(error => {
                console.error('Error fetching medical record:', error);
                showAlert('Error loading medical record', 'error');
            });
    });
}

function closeMedicalRecordViewModal() {
    const modal = document.getElementById('medicalRecordViewModal');
    if (modal) modal.classList.remove('show');
}

let scheduledBillingAppointments = [];

// Billing
function initBillingPage() {
    loadBilling();

    const billingForm = document.getElementById('billingForm');
    if (billingForm && !billingForm.dataset.bound) {
        billingForm.addEventListener('submit', saveBilling);
        billingForm.dataset.bound = 'true';
    }

    const patientSelect = document.getElementById('billingPatient');
    if (patientSelect && !patientSelect.dataset.appointmentBound) {
        patientSelect.addEventListener('change', () => {
            populateBillingAppointmentDropdown(patientSelect.value);
        });
        patientSelect.dataset.appointmentBound = 'true';
    }
}

function loadScheduledAppointmentsForDropdown(selectedPatientId = '') {
    const appointmentSelect = document.getElementById('billingAppointment');
    if (appointmentSelect) {
        appointmentSelect.innerHTML = '<option value="">Loading scheduled appointments...</option>';
    }

    return fetch(`${API_BASE}?action=get_appointments`)
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                throw new Error(data.message || 'Unable to load appointments');
            }

            scheduledBillingAppointments = (data.data || []).filter(appointment => appointment.status === 'Scheduled');
            populateBillingAppointmentDropdown(selectedPatientId);
        })
        .catch(error => {
            console.error('Error loading appointments:', error);
            scheduledBillingAppointments = [];
            populateBillingAppointmentDropdown(selectedPatientId, 'Unable to load appointments');
        });
}

function populateBillingAppointmentDropdown(selectedPatientId = '', fallbackMessage = '') {
    const appointmentSelect = document.getElementById('billingAppointment');
    if (!appointmentSelect) return;

    const patientId = String(selectedPatientId || '');
    const filteredAppointments = scheduledBillingAppointments.filter(appointment => {
        if (!patientId) return true;
        return String(appointment.patient_id) === patientId;
    });

    appointmentSelect.innerHTML = '<option value="">No appointment</option>';

    if (fallbackMessage) {
        appointmentSelect.innerHTML = `<option value="">${fallbackMessage}</option>`;
        return;
    }

    if (filteredAppointments.length === 0) {
        const emptyOption = document.createElement('option');
        emptyOption.value = '';
        emptyOption.textContent = patientId ? 'No scheduled appointments for this patient' : 'No scheduled appointments available';
        appointmentSelect.appendChild(emptyOption);
        return;
    }

    filteredAppointments
        .sort((a, b) => `${a.appointment_date} ${a.appointment_time}`.localeCompare(`${b.appointment_date} ${b.appointment_time}`))
        .forEach(appointment => {
            const option = document.createElement('option');
            option.value = appointment.appointment_id;
            option.textContent = `#${appointment.appointment_id} - ${appointment.patient_first_name} ${appointment.patient_last_name} - ${appointment.appointment_date} ${appointment.appointment_time}`;
            appointmentSelect.appendChild(option);
        });
}

function loadBilling() {
    fetch(`${API_BASE}?action=get_billing`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayBilling(data.data);
            }
        })
        .catch(error => console.error('Error:', error));
}

function displayBilling(bills) {
    const tbody = document.getElementById('billingTableBody');
    if (!tbody) return;

    tbody.innerHTML = '';

    if (bills.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center">No bills found</td></tr>';
        return;
    }

    bills.forEach(bill => {
        const row = document.createElement('tr');
        const statusClass = {
            'Paid': 'success',
            'Pending': 'warning',
            'Overdue': 'danger'
        }[bill.payment_status] || 'primary';

        row.innerHTML = `
            <td>${bill.bill_id}</td>
            <td>${bill.patient_first_name} ${bill.patient_last_name}</td>
            <td>${bill.service_type || 'N/A'}</td>
            <td>$${parseFloat(bill.amount).toFixed(2)}</td>
            <td><span class="badge badge-${statusClass}">${bill.payment_status}</span></td>
            <td>${bill.due_date || 'N/A'}</td>
            <td>
                <button class="btn btn-success btn-sm" onclick="markAsPaid(${bill.bill_id})">Mark Paid</button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

function addBill() {
    const modal = document.getElementById('billingModal');
    if (modal) {
        document.getElementById('billingForm').reset();
        document.getElementById('billingId').value = '';
        document.getElementById('billingModalTitle').textContent = 'Add New Bill';
        Promise.all([
            loadPatientsForDropdown(),
            loadScheduledAppointmentsForDropdown()
        ]).finally(() => {
            modal.classList.add('show');
        });
    }
}

function saveBilling(event) {
    if (event) {
        event.preventDefault();
    }

    const form = document.getElementById('billingForm');
    if (form && !form.reportValidity()) {
        return;
    }

    const submitButton = document.querySelector('#billingModal .modal-footer .btn-primary');
    const data = {
        patient_id: parseInt(document.getElementById('billingPatient').value, 10) || 0,
        appointment_id: getFieldValue('billingAppointment', false),
        amount: getFieldValue('billingAmount'),
        service_type: getFieldValue('billingServiceType'),
        due_date: getFieldValue('billingDueDate', false)
    };

    if (data.patient_id <= 0) {
        showValidationError('Please select a patient', 'billingPatient');
        return;
    }

    if (Number.parseFloat(data.amount) <= 0) {
        showValidationError('Please enter a valid billing amount', 'billingAmount');
        return;
    }

    if (!data.service_type) {
        showValidationError('Please enter a service type', 'billingServiceType');
        return;
    }

    if (!isValidDateValue(data.due_date) || isPastDate(data.due_date)) {
        showValidationError('Due date cannot be in the past', 'billingDueDate');
        return;
    }

    if (submitButton) {
        submitButton.disabled = true;
        submitButton.textContent = 'Saving...';
    }

    fetch(`${API_BASE}?action=add_billing`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(async response => {
        const raw = await response.text();
        let parsed;

        try {
            parsed = JSON.parse(raw);
        } catch (error) {
            throw new Error(raw || `Unexpected server response (${response.status})`);
        }

        if (!response.ok) {
            throw new Error(parsed.message || `HTTP error ${response.status}`);
        }

        return parsed;
    })
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');
            closeBillingModal();
            loadBilling();
        } else {
            showAlert(data.message || 'Error adding bill', 'error');
        }
    })
    .catch(error => {
        console.error('Error saving bill:', error);
        showAlert(error.message || 'Error adding bill', 'error');
    })
    .finally(() => {
        if (submitButton) {
            submitButton.disabled = false;
            submitButton.textContent = 'Add Bill';
        }
    });
}

function closeBillingModal() {
    const modal = document.getElementById('billingModal');
    if (modal) modal.classList.remove('show');
}

function markAsPaid(billId) {
    if (!billId || billId <= 0) {
        showAlert('Invalid bill ID', 'error');
        return;
    }
    
    if (confirm('Mark this bill as paid?')) {
        const data = {
            bill_id: parseInt(billId),
            payment_status: 'Paid',
            payment_date: new Date().toISOString().split('T')[0]
        };
        
        console.log('Marking bill as paid:', data);
        
        fetch(`${API_BASE}?action=update_billing_status`, {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(data)
        })
        .then(async response => {
            const raw = await response.text();
            let parsed;

            try {
                parsed = JSON.parse(raw);
            } catch (error) {
                throw new Error(raw || `Unexpected server response (${response.status})`);
            }

            if (!response.ok) {
                throw new Error(parsed.message || `HTTP error ${response.status}`);
            }

            return parsed;
        })
        .then(result => {
            console.log('Update result:', result);
            if (result.success) {
                showAlert('✓ Bill marked as paid successfully!', 'success');
                // Reload billing data after 1 second to show updated status
                setTimeout(() => {
                    loadBilling();
                }, 1000);
            } else {
                showAlert(result.message || 'Error updating bill status', 'error');
            }
        })
        .catch(error => {
            console.error('Error marking bill as paid:', error);
            showAlert(error.message || 'Error updating bill status', 'error');
        });
    }
}

// Utility Functions
function showAlert(message, type = 'info') {
    const alert = document.getElementById('alert');
    if (alert) {
        alert.textContent = message;
        alert.className = `alert alert-${type} show`;
        setTimeout(() => {
            alert.classList.remove('show');
        }, 4000);
    }
}

// Close modals when clicking outside
window.addEventListener('click', function(event) {
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        if (event.target === modal) {
            modal.classList.remove('show');
        }
    });
});

// Search functionality
function searchTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const filter = input.value.toUpperCase();
    const table = document.getElementById(tableId);
    const tr = table.getElementsByTagName('tr');

    for (let i = 0; i < tr.length; i++) {
        const td = tr[i].getElementsByTagName('td');
        let match = false;
        for (let j = 0; j < td.length; j++) {
            if (td[j].textContent.toUpperCase().indexOf(filter) > -1) {
                match = true;
                break;
            }
        }
        tr[i].style.display = match ? '' : 'none';
    }
}

// Prescriptions Page
function loadPrescriptions() {
    fetch(`${API_BASE}?action=get_prescriptions`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayPrescriptions(data.data);
            }
        })
        .catch(error => console.error('Error:', error));
}

function displayPrescriptions(prescriptions) {
    const tbody = document.getElementById('prescriptionTableBody');
    if (!tbody) return;

    tbody.innerHTML = '';

    if (prescriptions.length === 0) {
        tbody.innerHTML = '<tr><td colspan="10" class="text-center">No prescriptions found</td></tr>';
        return;
    }

    prescriptions.forEach(prescription => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${prescription.prescription_id}</td>
            <td>${prescription.patient_id}</td>
            <td>${prescription.medication_name}</td>
            <td>${prescription.dosage}</td>
            <td>${prescription.frequency}</td>
            <td>${prescription.duration}</td>
            <td><span class="badge badge-${prescription.status.toLowerCase()}">${prescription.status}</span></td>
            <td>${prescription.issue_date}</td>
            <td>
                <div class="action-buttons">
                    <button class="btn btn-info btn-sm" onclick="editPrescription(${prescription.prescription_id})">Edit</button>
                    <button class="btn btn-danger btn-sm" onclick="deletePrescription(${prescription.prescription_id})">Delete</button>
                </div>
            </td>
        `;
        tbody.appendChild(row);
    });
}

function openAddPrescriptionModal() {
    const modal = document.getElementById('prescriptionModal');
    if (modal) {
        document.getElementById('prescriptionForm').reset();
        document.getElementById('prescriptionId').value = '';
        modal.classList.add('show');
    }
}

function closePrescriptionModal() {
    const modal = document.getElementById('prescriptionModal');
    if (modal) modal.classList.remove('show');
}

function savePrescription() {
    if (!reportFormValidity('prescriptionForm')) {
        return;
    }

    const prescriptionId = getFieldValue('prescriptionId', false);
    const data = {
        medical_record_id: getFieldValue('recordId', false),
        patient_id: getFieldValue(['prescPatientId', 'patientId'], false),
        doctor_id: getFieldValue(['prescDoctorId', 'doctorId'], false),
        medication_name: getFieldValue('medicationName'),
        dosage: getFieldValue('dosage'),
        frequency: getFieldValue('frequency'),
        duration: getFieldValue('duration'),
        instructions: getFieldValue('instructions'),
        issue_date: getFieldValue(['prescIssueDate', 'issueDate'], false),
        expiry_date: getFieldValue('prescExpiryDate', false)
    };

    if (!data.patient_id || !data.doctor_id || !data.medication_name || !data.dosage || !data.frequency || !data.duration || !data.issue_date) {
        showValidationError('Please complete all required prescription fields', ['prescPatientId', 'patientId']);
        return;
    }

    if (!isValidDateValue(data.issue_date) || isFutureDate(data.issue_date)) {
        showValidationError('Issue date cannot be in the future', ['prescIssueDate', 'issueDate']);
        return;
    }

    if (data.expiry_date && (!isValidDateValue(data.expiry_date) || data.expiry_date < data.issue_date)) {
        showValidationError('Expiry date must be on or after the issue date', 'prescExpiryDate');
        return;
    }

    const action = prescriptionId ? 'update_prescription' : 'add_prescription';
    if (prescriptionId) data.prescription_id = prescriptionId;

    fetch(`${API_BASE}?action=${action}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');
            closePrescriptionModal();
            loadPrescriptions();
        } else {
            showAlert(data.message || 'Error saving prescription', 'error');
        }
    })
    .catch(error => console.error('Error:', error));
}

function deletePrescription(prescriptionId) {
    if (confirm('Are you sure you want to delete this prescription?')) {
        const data = { prescription_id: prescriptionId };

        fetch(`${API_BASE}?action=delete_prescription`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Prescription deleted successfully', 'success');
                loadPrescriptions();
            } else {
                showAlert(data.message || 'Error deleting prescription', 'error');
            }
        })
        .catch(error => console.error('Error:', error));
    }
}

// Lab Tests Page
function loadLabTests() {
    fetch(`${API_BASE}?action=get_lab_tests`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayLabTests(data.data);
            }
        })
        .catch(error => console.error('Error:', error));
}

function displayLabTests(tests) {
    const tbody = document.getElementById('labTestTableBody');
    if (!tbody) return;

    tbody.innerHTML = '';

    if (tests.length === 0) {
        tbody.innerHTML = '<tr><td colspan="11" class="text-center">No lab tests found</td></tr>';
        return;
    }

    tests.forEach(test => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${test.test_id}</td>
            <td>${test.patient_id}</td>
            <td>${test.test_name}</td>
            <td>${test.test_type}</td>
            <td><span class="badge badge-${test.status.toLowerCase()}">${test.status}</span></td>
            <td>${test.order_date}</td>
            <td>${test.result_date || 'N/A'}</td>
            <td>${test.result_value || 'N/A'}</td>
            <td>
                <div class="action-buttons">
                    <button class="btn btn-info btn-sm" onclick="editLabTest(${test.test_id})">Edit</button>
                    <button class="btn btn-danger btn-sm" onclick="deleteLabTest(${test.test_id})">Delete</button>
                </div>
            </td>
        `;
        tbody.appendChild(row);
    });
}

function openAddLabTestModal() {
    const modal = document.getElementById('labTestModal');
    if (modal) {
        document.getElementById('labTestForm').reset();
        document.getElementById('labTestId').value = '';
        modal.classList.add('show');
    }
}

function closeLabTestModal() {
    const modal = document.getElementById('labTestModal');
    if (modal) modal.classList.remove('show');
}

function saveLabTest() {
    if (!reportFormValidity(['labTestForm', 'orderTestForm'])) {
        return;
    }

    const testId = getFieldValue('labTestId', false);
    const data = {
        patient_id: getFieldValue(['labPatientId', 'patientId'], false),
        doctor_id: getFieldValue(['labDoctorId', 'doctorId'], false),
        test_name: getFieldValue('testName'),
        test_type: getFieldValue('testType', false),
        order_date: getFieldValue(['labOrderDate', 'orderDate'], false),
        sample_collected_date: getFieldValue('sampleDate', false) || null,
        result_date: getFieldValue('resultDate', false) || null,
        result_value: getFieldValue('resultValue') || null,
        status: getFieldValue(['updateTestStatus', 'testStatus'], false) || 'Pending',
        reference_range: getFieldValue('referenceRange') || null,
        result_notes: getFieldValue('resultNotes') || null
    };

    if (!data.patient_id || !data.doctor_id || !data.test_name || !data.test_type || !data.order_date) {
        showValidationError('Please complete all required lab test fields', ['labPatientId', 'patientId']);
        return;
    }

    if (!isValidDateValue(data.order_date) || isFutureDate(data.order_date)) {
        showValidationError('Order date cannot be in the future', ['labOrderDate', 'orderDate']);
        return;
    }

    if (data.result_date && (!isValidDateValue(data.result_date) || data.result_date < data.order_date)) {
        showValidationError('Result date must be on or after the order date', 'resultDate');
        return;
    }

    const action = testId ? 'update_lab_test' : 'add_lab_test';
    if (testId) data.test_id = testId;

    fetch(`${API_BASE}?action=${action}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');
            closeLabTestModal();
            loadLabTests();
        } else {
            showAlert(data.message || 'Error saving lab test', 'error');
        }
    })
    .catch(error => console.error('Error:', error));
}

function deleteLabTest(testId) {
    if (confirm('Are you sure you want to delete this lab test?')) {
        const data = { test_id: testId };

        fetch(`${API_BASE}?action=delete_lab_test`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Lab test deleted successfully', 'success');
                loadLabTests();
            } else {
                showAlert(data.message || 'Error deleting lab test', 'error');
            }
        })
        .catch(error => console.error('Error:', error));
    }
}

// Staff Page
function loadStaff() {
    fetch(`${API_BASE}?action=get_staff`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayStaff(data.data);
            }
        })
        .catch(error => console.error('Error:', error));
}

function displayStaff(staff) {
    const tbody = document.getElementById('staffTableBody');
    if (!tbody) return;

    tbody.innerHTML = '';

    if (staff.length === 0) {
        tbody.innerHTML = '<tr><td colspan="9" class="text-center">No staff found</td></tr>';
        return;
    }

    staff.forEach(member => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${member.staff_id}</td>
            <td>${member.first_name} ${member.last_name}</td>
            <td>${member.email}</td>
            <td>${member.phone}</td>
            <td>${member.staff_type}</td>
            <td>${member.shift_timings || 'N/A'}</td>
            <td><span class="badge badge-${member.availability.toLowerCase()}">${member.availability}</span></td>
            <td>
                <div class="action-buttons">
                    <button class="btn btn-info btn-sm" onclick="editStaff(${member.staff_id})">Edit</button>
                    <button class="btn btn-danger btn-sm" onclick="deleteStaff(${member.staff_id})">Delete</button>
                </div>
            </td>
        `;
        tbody.appendChild(row);
    });
}

function openAddStaffModal() {
    const modal = document.getElementById('staffModal');
    if (modal) {
        document.getElementById('staffForm').reset();
        document.getElementById('staffId').value = '';
        modal.classList.add('show');
    }
}

function closeStaffModal() {
    const modal = document.getElementById('staffModal');
    if (modal) modal.classList.remove('show');
}

function editStaff(staffId) {
    // Fetch staff data and populate form
    fetch(`${API_BASE}?action=get_staff_member&staff_id=${staffId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const staff = data.data;
                document.getElementById('staffId').value = staff.staff_id;
                if (document.getElementById('firstName')) document.getElementById('firstName').value = staff.first_name;
                if (document.getElementById('lastName')) document.getElementById('lastName').value = staff.last_name;
                if (document.getElementById('email')) document.getElementById('email').value = staff.email;
                if (document.getElementById('phone')) document.getElementById('phone').value = staff.phone;
                if (document.getElementById('staffType')) document.getElementById('staffType').value = staff.staff_type;
                if (document.getElementById('departmentId')) document.getElementById('departmentId').value = staff.department_id || '';
                if (document.getElementById('shiftTimings')) document.getElementById('shiftTimings').value = staff.shift_timings || '';
                if (document.getElementById('hireDate')) document.getElementById('hireDate').value = staff.hire_date;
                const modal = document.getElementById('staffModal');
                if (modal) modal.classList.add('show');
            }
        })
        .catch(error => console.error('Error fetching staff:', error));
}

function deleteStaff(staffId) {
    if (confirm('Are you sure you want to delete this staff member?')) {
        const data = { staff_id: staffId };
        fetch(`${API_BASE}?action=delete_staff`, {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Staff member deleted successfully', 'success');
                loadStaff();
            } else {
                showAlert(data.message || 'Error deleting staff', 'error');
            }
        })
        .catch(error => console.error('Error:', error));
    }
}

function saveStaff() {
    if (!reportFormValidity('staffForm')) {
        return;
    }

    const staffId = getFieldValue('staffId', false);
    const data = {
        first_name: getFieldValue(['staffFirstName', 'firstName']),
        last_name: getFieldValue(['staffLastName', 'lastName']),
        email: getFieldValue(['staffEmail', 'email']),
        phone: getFieldValue(['staffPhone', 'phone']),
        staff_type: getFieldValue('staffType', false),
        department_id: getFieldValue(['staffDepartment', 'departmentId'], false) || null,
        shift_timings: getFieldValue(['staffShift', 'shiftTimings']),
        hire_date: getFieldValue(['staffHireDate', 'hireDate'], false),
        availability: getFieldValue('editStaffAvailability', false) || 'Available'
    };

    if (!data.first_name || !data.last_name || !data.email || !data.phone || !data.staff_type || !data.hire_date) {
        showValidationError('Please fill in all required staff fields', ['staffFirstName', 'firstName']);
        return;
    }

    if (!isValidName(data.first_name) || !isValidName(data.last_name)) {
        showValidationError('Please enter valid staff names', ['staffFirstName', 'firstName']);
        return;
    }

    if (!isValidEmail(data.email)) {
        showValidationError('Please enter a valid email address', ['staffEmail', 'email']);
        return;
    }

    if (!isValidPhone(data.phone)) {
        showValidationError('Please enter a valid phone number', ['staffPhone', 'phone']);
        return;
    }

    if (!isValidDateValue(data.hire_date) || isFutureDate(data.hire_date)) {
        showValidationError('Hire date cannot be in the future', ['staffHireDate', 'hireDate']);
        return;
    }

    const action = staffId ? 'update_staff' : 'add_staff';
    if (staffId) data.staff_id = staffId;

    fetch(`${API_BASE}?action=${action}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');
            closeStaffModal();
            loadStaff();
        } else {
            showAlert(data.message || 'Error saving staff', 'error');
        }
    })
    .catch(error => console.error('Error:', error));
}

function deleteStaff(staffId) {
    if (confirm('Are you sure you want to delete this staff member?')) {
        const data = { staff_id: staffId };

        fetch(`${API_BASE}?action=delete_staff`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Staff member deleted successfully', 'success');
                loadStaff();
            } else {
                showAlert(data.message || 'Error deleting staff', 'error');
            }
        })
        .catch(error => console.error('Error:', error));
    }
}

// Rooms Page
function loadRooms() {
    fetch(`${API_BASE}?action=get_rooms`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayRooms(data.data);
            }
        })
        .catch(error => console.error('Error:', error));
}

function displayRooms(rooms) {
    const tbody = document.getElementById('roomTableBody');
    if (!tbody) return;

    tbody.innerHTML = '';

    if (rooms.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" class="text-center">No rooms found</td></tr>';
        return;
    }

    rooms.forEach(room => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${room.room_id}</td>
            <td>${room.room_number}</td>
            <td>Floor ${room.floor_number}</td>
            <td>${room.room_type}</td>
            <td>${room.bed_count}</td>
            <td>${room.occupied_beds}</td>
            <td><span class="badge badge-${room.status.toLowerCase()}">${room.status}</span></td>
            <td>
                <div class="action-buttons">
                    <button class="btn btn-info btn-sm" onclick="editRoom(${room.room_id})">Edit</button>
                    <button class="btn btn-danger btn-sm" onclick="deleteRoom(${room.room_id})">Delete</button>
                </div>
            </td>
        `;
        tbody.appendChild(row);
    });
}

function openAddRoomModal() {
    const modal = document.getElementById('roomModal');
    if (modal) {
        document.getElementById('roomForm').reset();
        document.getElementById('roomId').value = '';
        modal.classList.add('show');
    }
}

function closeRoomModal() {
    const modal = document.getElementById('roomModal');
    if (modal) modal.classList.remove('show');
}

function saveRoom() {
    if (!reportFormValidity(['roomForm', 'addRoomForm'])) {
        return;
    }

    const roomId = getFieldValue('roomId', false);
    const data = {
        room_number: getFieldValue('roomNumber'),
        floor_number: getFieldValue('floorNumber', false),
        department_id: getFieldValue(['roomDepartment', 'departmentId'], false) || null,
        room_type: getFieldValue('roomType', false),
        bed_count: getFieldValue('bedCount', false),
        occupied_beds: getFieldValue('occupiedBeds', false) || 0,
        status: getFieldValue('roomStatus', false) || 'Available'
    };

    if (!data.room_number || !data.floor_number || !data.room_type || !data.bed_count) {
        showValidationError('Please fill in all required room fields', 'roomNumber');
        return;
    }

    if (!/^[A-Za-z0-9-]{1,20}$/.test(data.room_number)) {
        showValidationError('Room number should use only letters, numbers, or hyphens', 'roomNumber');
        return;
    }

    if (parseInt(data.floor_number, 10) <= 0 || parseInt(data.bed_count, 10) <= 0) {
        showValidationError('Floor number and bed count must be greater than zero', 'floorNumber');
        return;
    }

    if (parseInt(data.occupied_beds, 10) > parseInt(data.bed_count, 10)) {
        showValidationError('Occupied beds cannot exceed total bed count', 'bedCount');
        return;
    }

    if (!['Available', 'Partially Occupied', 'Full', 'Maintenance'].includes(data.status)) {
        showValidationError('Please choose a valid room status', 'roomStatus');
        return;
    }

    const action = roomId ? 'update_room' : 'add_room';
    if (roomId) data.room_id = roomId;

    fetch(`${API_BASE}?action=${action}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');
            closeRoomModal();
            loadRooms();
        } else {
            showAlert(data.message || 'Error saving room', 'error');
        }
    })
    .catch(error => console.error('Error:', error));
}

function deleteRoom(roomId) {
    if (confirm('Are you sure you want to delete this room?')) {
        const data = { room_id: roomId };

        fetch(`${API_BASE}?action=delete_room`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Room deleted successfully', 'success');
                loadRooms();
            } else {
                showAlert(data.message || 'Error deleting room', 'error');
            }
        })
        .catch(error => console.error('Error:', error));
    }
}

