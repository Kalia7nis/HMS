# How to Use the Hospital Management System (HMS)

## Quick Start

### 1. Login
- Go to: `http://localhost/HMS/`
- **Username**: `admin`
- **Password**: `admin`
- Click **Login**

---

## Dashboard Overview

After login, you'll see the **Dashboard** with:
- **Total Patients**: Number of registered patients
- **Total Doctors**: Number of registered doctors
- **Total Appointments**: Scheduled appointments
- **Total Revenue**: Billing revenue collected

---

## Managing Patients

### View All Patients
1. Click **Patients** in the sidebar
2. View list of all registered patients
3. Use the **Search** box to find patients by name

### Add New Patient
1. Click **Patients** → **Add New Patient** button
2. Fill in the form:
   - **Name** (required)
   - **Age** (required)
   - **Gender** (Male/Female)
   - **Contact Number** (required)
   - **Email** (required)
   - **Address** (optional)
   - **Medical History** (optional)
3. Click **Save**

### Edit Patient
1. Find the patient in the list
2. Click the **Edit** button (pencil icon)
3. Modify the details
4. Click **Save Changes**

### Delete Patient
1. Find the patient in the list
2. Click the **Delete** button (trash icon)
3. Confirm deletion

---

## Managing Doctors

### View All Doctors
1. Click **Doctors** in the sidebar
2. View list of all registered doctors
3. Use the **Search** box to find doctors by name

### Add New Doctor
1. Click **Doctors** → **Add New Doctor** button
2. Fill in the form:
   - **Name** (required)
   - **Specialization** (e.g., Cardiology, Neurology, etc.)
   - **Contact Number** (required)
   - **Email** (required)
   - **Department** (select from dropdown)
   - **Availability** (e.g., 9AM-5PM)
3. Click **Save**

### Edit Doctor
1. Find the doctor in the list
2. Click the **Edit** button
3. Modify the details
4. Click **Save Changes**

### Delete Doctor
1. Find the doctor in the list
2. Click the **Delete** button
3. Confirm deletion

---

## Scheduling Appointments

### View All Appointments
1. Click **Appointments** in the sidebar
2. View list of all scheduled appointments
3. Filter by date or status if needed

### Schedule New Appointment
1. Click **Appointments** → **Schedule New Appointment** button
2. Fill in the form:
   - **Patient Name** (select from dropdown)
   - **Doctor Name** (select from dropdown)
   - **Appointment Date** (pick from calendar)
   - **Appointment Time** (select time slot)
   - **Reason** (e.g., General Checkup, Follow-up, etc.)
   - **Notes** (optional)
3. Click **Schedule**

### Reschedule Appointment
1. Find the appointment in the list
2. Click the **Edit** button
3. Change the date/time
4. Click **Save Changes**

### Cancel Appointment
1. Find the appointment in the list
2. Click the **Delete** button
3. Confirm cancellation

---

## Medical Records

### View Medical Records
1. Click **Medical Records** in the sidebar
2. View all patient medical history
3. Search for a specific patient

### Add Medical Record
1. Click **Medical Records** → **Add New Record** button
2. Fill in the form:
   - **Patient Name** (select from dropdown)
   - **Doctor Name** (select from dropdown)
   - **Visit Date** (pick from calendar)
   - **Diagnosis** (describe the diagnosis)
   - **Treatment** (describe treatment given)
   - **Medications** (list prescribed medications)
   - **Notes** (optional)
3. Click **Save Record**

### View Patient History
1. Find the patient in the list
2. Click the **View Details** button
3. See all previous medical records for that patient

---

## Billing & Invoices

### View All Bills
1. Click **Billing** in the sidebar
2. View list of all invoices
3. Check payment status (Paid/Pending)

### Create New Bill
1. Click **Billing** → **Create New Bill** button
2. Fill in the form:
   - **Patient Name** (select from dropdown)
   - **Bill Date** (pick from calendar)
   - **Description** (e.g., Consultation, Treatment, etc.)
   - **Amount** (enter amount in rupees)
   - **Payment Status** (Paid/Pending)
   - **Notes** (optional)
3. Click **Save Bill**

### Edit Bill
1. Find the bill in the list
2. Click the **Edit** button
3. Modify details (useful for marking as paid)
4. Click **Save Changes**

### Print/Export Bill
1. Find the bill in the list
2. Click the **Print** button
3. Your browser print dialog will open
4. Save as PDF or print directly

---

## Key Features

### Search & Filter
- **Search Box**: Available on all list pages to quickly find records
- **Date Filters**: Available on appointments and billing pages
- **Status Filters**: Filter by appointment status or payment status

### Data Management
- **Add**: Click "Add New" button to create new records
- **Edit**: Click pencil icon to modify existing records
- **Delete**: Click trash icon to remove records (requires confirmation)
- **View Details**: Click to see full information about a record

### Dashboard Stats
- Updates in real-time as you add/edit records
- Shows key metrics at a glance
- Helps track hospital performance

---

## Tips & Best Practices

1. **Always backup data**: Export important data regularly
2. **Keep records updated**: Update patient info when they visit
3. **Use search function**: Faster than scrolling through long lists
4. **Fill required fields**: Fields marked with * are required
5. **Verify before deleting**: Deleted records cannot be recovered
6. **Update availability**: Keep doctor availability information current
7. **Follow up appointments**: Schedule follow-up appointments during current visits

---

## Changing Your Password

### How to Change Password
1. Go to: `http://localhost/HMS/change-password.html`
2. Enter:
   - **Current Password**: Your existing password
   - **New Password**: Your new password (minimum 6 characters)
   - **Confirm New Password**: Repeat your new password
3. Click **Change Password**
4. You'll be logged out and need to login with your new password

---

## Common Questions

**Q: Can I export data from the system?**
A: Yes, you can print/export bills to PDF. For other exports, contact your system administrator.

**Q: What if I forget my password?**
A: Contact your system administrator to reset it.

**Q: Can multiple users access the system?**
A: Currently, the system supports a single admin login. Multiple user roles can be added by the developer.

**Q: How do I backup the database?**
A: Use phpMyAdmin at `http://localhost/phpmyadmin` to export the database.

**Q: Is there a way to undo a deletion?**
A: No, deletions are permanent. Always confirm before deleting important records.

---

## Troubleshooting

### Login Not Working
- Verify username and password are correct
- Check if XAMPP MySQL service is running
- Clear browser cache and try again

### Changes Not Saving
- Check if all required fields are filled
- Verify you have an active internet connection
- Check browser console (F12) for errors

### System Running Slowly
- Close unnecessary browser tabs
- Restart XAMPP services
- Clear browser cache

### Data Not Displaying
- Refresh the page (F5)
- Check if database is running
- Verify you're logged in

---

## System Requirements

- **Browser**: Chrome, Firefox, Edge, or Safari (latest version)
- **Server**: XAMPP with Apache and MySQL running
- **Internet**: Not required (local network only)
- **Screen Resolution**: 1024x768 or higher

---

## Support

For additional help or issues, check the main documentation files:
- `GETTING_STARTED.md` - Installation instructions
- `API_DOCUMENTATION.md` - Technical API details
- `DATABASE_SCHEMA.md` - Database structure information

---

**Happy Hospital Managing! 🏥**
