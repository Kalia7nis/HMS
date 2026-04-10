# 🏥 HMS Advanced Features - Complete User Guide

## 🎯 Quick Navigation

| Feature | Page | How to Access |
|---------|------|---------------|
| 🌙 Dark Mode | All Pages | Top right corner - "🌙 Dark Mode" button |
| 👥 Patients | `/patients.html` | Sidebar → Patients |
| 📋 Audit Logs | `/audit-logs.html` | Sidebar → Audit Logs |
| 👨‍⚕️ Staff Shifts | `/staff-shifts.html` | Sidebar → Shifts |
| 📊 Dashboard | `/dashboard.html` | Sidebar → Dashboard |

---

## 1️⃣ Dark Mode 🌙

### What It Does:
- Switches the entire application to a dark color scheme
- Reduces eye strain in low-light environments
- Your preference is saved automatically

### How to Use:
1. Look for the **🌙 Dark Mode** button in the top navigation bar
2. Click to toggle between light and dark mode
3. Your choice is remembered (even after closing the browser)

### Dark Mode Colors:
| Element | Color |
|---------|-------|
| Background | Dark Gray (#1e1e1e) |
| Secondary BG | Slightly Lighter (#2d2d2d) |
| Text | Light Gray (#e0e0e0) |
| Borders | Medium Gray (#444444) |

**Works On:** All pages (Dashboard, Patients, Doctors, Appointments, etc.)

---

## 2️⃣ Patients Management with Pagination & Search

### New Features:

#### A) Pagination
- **What:** Splits patient list into pages (10 patients per page)
- **Why:** Makes the page load faster with large datasets
- **How:** Use "Previous" and "Next" buttons at the bottom
- **Display:** Shows current page (e.g., "Page 1 of 5")

#### B) Advanced Search
- **Search Bar:** Type to find patients by:
  - First or Last Name
  - Email Address
  - Phone Number
- **Updates instantly** as you type

#### C) Filters
- **Gender Filter:** Select Male, Female, or Other
- **Blood Group Filter:** Choose A+, A-, B+, B-, O+, O-, AB+, or AB-
- **Combine filters:** Search for "John" AND select "Male"

#### D) Export to CSV
- **Button:** "Export to CSV" in the filters section
- **Creates:** Excel-compatible file with all patient data
- **Filename:** `patients_YYYY-MM-DD.csv`
- **Use:** Import to Excel, create reports, data analysis

### Example Workflow:
```
1. Go to Patients page
2. Search for "John"
3. Filter by "Male" gender
4. Results narrow to matching patients
5. Click "Export to CSV"
6. Open downloaded file in Excel
```

---

## 3️⃣ Audit Logs - Complete System Tracking

### What It Does:
- Records **every change** made in the system
- Tracks WHO made the change, WHAT changed, and WHEN
- Shows both old and new values
- Helps with compliance, debugging, and accountability

### How to Access:
1. Click **Audit Logs** in the left sidebar
2. See all system activities in a table

### Features:

#### A) View All Logs
- **Shows:** ID, User, Action, Table, Record ID, Timestamp
- **Auto-refreshes:** Updates every 30 seconds
- **Paginated:** Shows 20 logs at a time

#### B) Filter by Action
- **INSERT:** New records created
- **UPDATE:** Existing records modified
- **DELETE:** Records removed
- Select from dropdown to filter

#### C) Filter by Table
- **patients:** Patient data changes
- **doctors:** Doctor information
- **appointments:** Appointment updates
- **prescriptions:** Prescription changes
- **audit_logs:** Audit tracking itself

#### D) View Details
- **Click "View"** on any log entry
- Shows a detailed modal with:
  - Old values (what it was before)
  - New values (what it is now)
  - Complete timestamp
  - User who made the change

#### E) Export Logs
- **Button:** "Export Logs" in the filter section
- **Creates:** CSV file with all audit data
- **Use:** Archive, reporting, compliance

### Example Scenarios:

**Scenario 1: Track Patient Edit**
```
Action: UPDATE
Table: patients
Record ID: 5
Old Values: {email: "john@old.com", phone: "555-0000"}
New Values: {email: "john@new.com", phone: "555-1111"}
User: admin
Timestamp: 2024-01-15 10:30:00
```

**Scenario 2: Track New Prescription**
```
Action: INSERT
Table: prescriptions
Record ID: 25
Old Values: (none - new record)
New Values: {patient_id: 5, medicine: "Aspirin", dosage: "100mg"}
User: doctor_id_3
Timestamp: 2024-01-15 11:15:00
```

---

## 4️⃣ Staff Shifts - Schedule Management

### What It Does:
- Create and manage work shifts for staff members
- Track who works when
- Calculate shift duration automatically
- Filter by staff member or date

### How to Access:
1. Click **Staff Shifts** in the left sidebar
2. See all shifts in a table

### How to Add a Shift:

**Step 1: Select Staff**
- Click dropdown: "Select Staff Member"
- Choose the staff member name

**Step 2: Enter Shift Details**
- **Shift Name:** Enter name (e.g., "Morning Shift", "Evening Shift")
- **Shift Date:** Select date from calendar
- **Start Time:** Select start time (e.g., 08:00)
- **End Time:** Select end time (e.g., 17:00)

**Step 3: Save**
- Click **"Add Shift"** button
- Shift appears in the table immediately

### Shift Table Columns:
- **Staff Member:** Who is working
- **Shift Name:** Name of the shift
- **Date:** When the shift is
- **Start Time:** When it begins
- **End Time:** When it ends
- **Duration:** Auto-calculated (e.g., "9 hours")
- **Actions:** Edit/Delete buttons

### How to Use Filters:

**Filter by Staff:**
- Dropdown: "Filter by Staff"
- Select a staff member
- Only their shifts display

**Filter by Date:**
- Date picker: "Filter by Date"
- Select a specific date
- Only shifts on that date display

**Combine Filters:**
- Select a staff member AND a date
- See only their shifts on that day

### Example:
```
Add Shift:
- Staff: Dr. James Smith
- Shift Name: Morning Shift
- Date: 2024-01-20
- Start: 08:00
- End: 17:00
- Duration: 9 hours (calculated)

✓ Shift created and appears in table
✓ Other staff shifts not affected
✓ Can filter to see only this staff's shifts
```

---

## 5️⃣ Dashboard Charts

### What It Does:
- Visualizes key hospital metrics
- Shows trends and patterns
- Interactive and responsive

### Charts Available:

#### A) Appointments Chart (Line Graph)
- **Shows:** Appointment trends over time
- **Type:** Line chart
- **Use:** See appointment volume patterns

#### B) Revenue Chart (Doughnut Chart)
- **Shows:** Revenue breakdown by category
- **Type:** Doughnut/pie chart
- **Use:** Understand revenue distribution

### Interactive Features:
- **Hover:** Shows exact values
- **Legend:** Click to show/hide categories
- **Responsive:** Adjusts to screen size

---

## 6️⃣ Responsive Mobile Design 📱

### What It Does:
- Works on phones, tablets, and desktops
- Automatically adjusts layout for screen size
- Touch-friendly buttons and navigation

### Mobile Features:

#### A) Hamburger Menu
- **On phones:** Three horizontal lines ☰ instead of full menu
- **Click:** Opens/closes navigation menu
- **Touch-friendly:** Large buttons for easy tapping

#### B) Responsive Layout
- **Tables:** Scroll horizontally on small screens
- **Filters:** Stack vertically instead of horizontally
- **Buttons:** Larger and easier to tap
- **Text:** Remains readable at any size

#### C) Testing on Desktop
1. Open your browser
2. Press **F12** (Developer Tools)
3. Click mobile icon 📱
4. Select device size (iPhone, iPad, etc.)
5. See how app responds

### Breakpoints:
| Screen Size | Layout |
|-------------|--------|
| 480px or less | Mobile (single column) |
| 768px or less | Tablet (adjusted layout) |
| 1024px+ | Desktop (full layout) |

---

## 7️⃣ Database Structure

### New Tables Created:

#### `staff_shifts`
```
Columns: shift_id, staff_id, shift_name, shift_date, 
         start_time, end_time, created_at
Purpose: Store all work shift information
```

#### `audit_logs`
```
Columns: log_id, user_id, action, table_name, record_id, 
         old_values, new_values, timestamp
Purpose: Track all system changes for compliance
```

#### `user_permissions`
```
Columns: permission_id, role, permission_name, created_at
Purpose: Define what each role can do
```

#### `export_jobs`
```
Columns: export_id, user_id, export_type, status, file_path, created_at
Purpose: Track export operations
```

---

## 8️⃣ API Endpoints Reference

### For Developers:

**Get Paginated Patients:**
```
GET /php/api.php?action=get_patients_paginated&limit=10&offset=0
Response: {success: true, data: [...], pagination: {...}}
```

**Search Patients:**
```
GET /php/api.php?action=search_patients&q=john&filter=Male
Response: {success: true, data: [...]}
```

**Get Audit Logs:**
```
GET /php/api.php?action=get_audit_logs&limit=20
Response: {success: true, data: [...]}
```

**Add Staff Shift:**
```
POST /php/api.php?action=add_staff_shift
Body: {staff_id: 1, shift_name: "Morning", start_time: "08:00", ...}
Response: {success: true, message: "Shift added"}
```

**Export to CSV:**
```
GET /php/api.php?action=export_to_csv&table=patients
Response: CSV file download
```

---

## 🎨 Customization

### Change Dark Mode Colors:
Edit `/css/style.css`:
```css
body.dark-mode {
    --bg-primary: #1e1e1e;        /* Main background */
    --bg-secondary: #2d2d2d;      /* Secondary background */
    --text-primary: #e0e0e0;      /* Main text */
    --text-secondary: #b0b0b0;    /* Secondary text */
    --border-color: #444444;      /* Borders */
}
```

### Change Items Per Page:
Edit `/patients.html`:
```javascript
let patientsPerPage = 10;  // Change this number
```

### Add More Charts:
Edit `/dashboard.html`:
```javascript
// Add new chart canvas
const myChart = new Chart(ctx, {
    type: 'line',
    data: { /* chart data */ }
});
```

---

## 🔒 Security Features

### Implemented:
- ✅ Prepared SQL statements (prevent SQL injection)
- ✅ Input sanitization
- ✅ Audit logging of all changes
- ✅ User role tracking

### Best Practices:
- Only authorized users can modify data
- All changes are logged
- Database backups recommended
- Regular security audits

---

## 🐛 Troubleshooting

### Issue: Features Not Loading

**Solution:**
1. Press **Ctrl + Shift + Delete** (Clear Cache)
2. Select "Cookies and other site data"
3. Click "Clear data"
4. Refresh page (Ctrl + F5)

### Issue: Pagination Not Working

**Solution:**
1. Verify you have more than 10 patients
2. Check browser console (F12) for errors
3. Verify API is working

### Issue: Dark Mode Not Saving

**Solution:**
1. Check if localStorage is enabled
2. Try private/incognito window
3. Clear all site data and try again

### Issue: Audit Logs Empty

**Solution:**
1. Perform an action (add/edit patient)
2. Wait a moment
3. Refresh audit logs page

---

## 📊 Reports & Analysis

### Using Exported Data:

**1. Open in Excel**
- Export patients to CSV
- Use filters and pivot tables
- Create custom reports

**2. Use audit logs for:**
- Compliance checking
- Change tracking
- Troubleshooting issues
- User activity analysis

**3. Staff shift data for:**
- Schedule optimization
- Workload analysis
- Payroll processing
- Resource planning

---

## 🎓 Training Checklist

- [ ] I understand how dark mode works
- [ ] I can use pagination to browse large datasets
- [ ] I can search and filter patients
- [ ] I can export data to CSV
- [ ] I can view audit logs
- [ ] I can create staff shifts
- [ ] I understand mobile responsive design
- [ ] I know how to troubleshoot issues

---

## 📞 Support Resources

**Documentation Files:**
- `ADVANCED_FEATURES_IMPLEMENTED.md` - Technical details
- `TESTING_GUIDE.md` - Testing procedures
- `README.md` - General information

**Quick Fixes:**
1. Clear cache (Ctrl + Shift + Delete)
2. Force refresh (Ctrl + F5)
3. Check browser console (F12)
4. Verify database connection

---

## 🚀 Future Enhancements

Planned features:
- User role enforcement in frontend
- Email notifications
- Two-factor authentication
- Advanced reporting dashboard
- Mobile app (iOS/Android)
- Backup & recovery system

---

**Last Updated:** January 2024  
**Version:** 3.0  
**Status:** Production Ready ✅

**Questions?** Check the documentation files or review the testing guide for more details.

---

## 🎉 Thank You!

Your HMS system is now equipped with enterprise-level features. Enjoy the improved functionality!

Happy healing! 🏥❤️
