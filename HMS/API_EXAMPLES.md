// Hospital Management System - API Usage Examples

/**
 * All API requests should be made to: php/api.php?action=ACTION_NAME
 * Use POST method for data modifications (POST body contains JSON data)
 * Use GET method for retrieving data (query parameters where needed)
 */

// ============================================
// AUTHENTICATION ENDPOINTS
// ============================================

// Login
fetch('php/api.php?action=login', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify({
        username: 'admin',
        password: 'admin'
    })
})
.then(response => response.json())
.then(data => console.log(data));

// Logout
fetch('php/api.php?action=logout', {
    method: 'POST'
})
.then(response => response.json())
.then(data => console.log(data));


// ============================================
// PATIENT ENDPOINTS
// ============================================

// Get all patients
fetch('php/api.php?action=get_patients')
    .then(response => response.json())
    .then(data => console.log(data));

// Add new patient
fetch('php/api.php?action=add_patient', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify({
        first_name: 'John',
        last_name: 'Doe',
        email: 'john@example.com',
        phone: '1234567890',
        date_of_birth: '1990-01-15',
        gender: 'Male',
        blood_group: 'O+',
        address: '123 Main St, City, State'
    })
})
.then(response => response.json())
.then(data => console.log(data));

// Update patient
fetch('php/api.php?action=update_patient', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify({
        patient_id: 1,
        first_name: 'John',
        last_name: 'Doe',
        phone: '9876543210',
        blood_group: 'A+',
        address: '456 Oak Ave, City, State'
    })
})
.then(response => response.json())
.then(data => console.log(data));

// Delete patient
fetch('php/api.php?action=delete_patient', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify({
        patient_id: 1
    })
})
.then(response => response.json())
.then(data => console.log(data));


// ============================================
// DOCTOR ENDPOINTS
// ============================================

// Get all doctors
fetch('php/api.php?action=get_doctors')
    .then(response => response.json())
    .then(data => console.log(data));

// Add new doctor
fetch('php/api.php?action=add_doctor', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify({
        first_name: 'Jane',
        last_name: 'Smith',
        email: 'jane@hospital.com',
        phone: '5555555555',
        specialization: 'Cardiology',
        license_number: 'DOC12345',
        availability: 'Available'
    })
})
.then(response => response.json())
.then(data => console.log(data));

// Update doctor
fetch('php/api.php?action=update_doctor', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify({
        doctor_id: 1,
        phone: '5555555556',
        availability: 'On Leave'
    })
})
.then(response => response.json())
.then(data => console.log(data));

// Delete doctor
fetch('php/api.php?action=delete_doctor', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify({
        doctor_id: 1
    })
})
.then(response => response.json())
.then(data => console.log(data));


// ============================================
// APPOINTMENT ENDPOINTS
// ============================================

// Get all appointments
fetch('php/api.php?action=get_appointments')
    .then(response => response.json())
    .then(data => console.log(data));

// Add new appointment
fetch('php/api.php?action=add_appointment', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify({
        patient_id: 1,
        doctor_id: 1,
        appointment_date: '2026-02-20',
        appointment_time: '14:30',
        reason: 'Routine checkup'
    })
})
.then(response => response.json())
.then(data => console.log(data));

// Update appointment
fetch('php/api.php?action=update_appointment', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify({
        appointment_id: 1,
        status: 'Completed'
    })
})
.then(response => response.json())
.then(data => console.log(data));

// Delete appointment
fetch('php/api.php?action=delete_appointment', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify({
        appointment_id: 1
    })
})
.then(response => response.json())
.then(data => console.log(data));


// ============================================
// MEDICAL RECORDS ENDPOINTS
// ============================================

// Get all medical records
fetch('php/api.php?action=get_medical_records')
    .then(response => response.json())
    .then(data => console.log(data));

// Get medical records for specific patient
fetch('php/api.php?action=get_medical_records&patient_id=1')
    .then(response => response.json())
    .then(data => console.log(data));

// Add medical record
fetch('php/api.php?action=add_medical_record', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify({
        patient_id: 1,
        doctor_id: 1,
        visit_date: '2026-02-20',
        diagnosis: 'High blood pressure',
        treatment: 'Prescribed medication and lifestyle changes',
        prescription: 'Lisinopril 10mg daily',
        notes: 'Patient to follow up in 3 weeks'
    })
})
.then(response => response.json())
.then(data => console.log(data));


// ============================================
// BILLING ENDPOINTS
// ============================================

// Get all bills
fetch('php/api.php?action=get_billing')
    .then(response => response.json())
    .then(data => console.log(data));

// Add new bill
fetch('php/api.php?action=add_billing', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify({
        patient_id: 1,
        appointment_id: 1,
        amount: 150.00,
        service_type: 'Consultation',
        due_date: '2026-03-20'
    })
})
.then(response => response.json())
.then(data => console.log(data));


// ============================================
// DASHBOARD ENDPOINTS
// ============================================

// Get dashboard statistics
fetch('php/api.php?action=get_dashboard_stats')
    .then(response => response.json())
    .then(data => {
        console.log('Total Patients:', data.data.total_patients);
        console.log('Total Doctors:', data.data.total_doctors);
        console.log('Total Appointments:', data.data.total_appointments);
        console.log('Total Revenue:', data.data.total_revenue);
    });


// ============================================
// RESPONSE FORMAT
// ============================================

/*
Success Response:
{
    "success": true,
    "message": "Operation successful",
    "data": { ... }
}

Error Response:
{
    "success": false,
    "message": "Error description"
}

List Response:
{
    "success": true,
    "data": [
        { id: 1, name: "Item 1", ... },
        { id: 2, name: "Item 2", ... }
    ]
}

Stats Response:
{
    "success": true,
    "data": {
        "total_patients": 10,
        "total_doctors": 5,
        "total_appointments": 25,
        "total_revenue": 5000.00
    }
}
*/


// ============================================
// HELPER FUNCTIONS
// ============================================

// Generic API call function
async function callAPI(action, method = 'GET', data = null) {
    const options = {
        method: method,
        headers: {
            'Content-Type': 'application/json'
        }
    };

    if (data && method === 'POST') {
        options.body = JSON.stringify(data);
    }

    try {
        const response = await fetch(`php/api.php?action=${action}`, options);
        const result = await response.json();
        return result;
    } catch (error) {
        console.error('API Error:', error);
        return { success: false, message: 'API Error' };
    }
}

// Usage examples:
// await callAPI('get_patients');
// await callAPI('add_patient', 'POST', { first_name: 'John', ... });


// Error handling helper
function handleAPIResponse(response) {
    if (response.success) {
        console.log('Success:', response.message);
        return response.data;
    } else {
        console.error('Error:', response.message);
        throw new Error(response.message);
    }
}

// Usage:
// try {
//     const patients = handleAPIResponse(await callAPI('get_patients'));
// } catch (error) {
//     console.error(error.message);
// }
