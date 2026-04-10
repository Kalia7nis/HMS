# HMS Advanced Features - Quick Testing Guide

## 🚀 Getting Started

Your HMS system has been enhanced with enterprise-level features! Here's how to test them:

---

## 1. Dark Mode Testing ✅

### How to Test:
1. Open any HMS page in your browser
2. Look for the **🌙 Dark Mode** button in the top navigation
3. Click the button to toggle dark mode
4. **Refresh the page** - your preference should persist
5. Test on all pages: Dashboard, Patients, Doctors, Appointments, etc.

### What to Verify:
- Dark background appears when toggled on
- Text is readable in both modes
- All pages support dark mode
- Preference persists after page refresh

---

## 2. Pagination Testing ✅

### How to Test:
1. Go to **Patients** page
2. Look for **Previous** and **Next** buttons at the bottom
3. You should see "Page 1 of X" indicator
4. Click **Next** to see more patients
5. Click **Previous** to go back

### What to Verify:
- Only 10 patients show per page
- Page counter updates correctly
- Previous/Next buttons work
- Can navigate through all pages
- Total patient count displays

---

## 3. Advanced Search & Filters ✅

### How to Test:
1. Go to **Patients** page
2. Look for **search box** and filter dropdowns
3. Try these filters:
   - **Search**: Type a patient name to find them
   - **Gender**: Select "Male", "Female", or "Other"
   - **Blood Group**: Select a specific blood group
4. **Combine filters** - search for "John" AND select "Male"
5. Verify the patient list updates in real-time

### What to Verify:
- Search works by name, email, or phone
- Gender filter narrows results
- Blood group filter narrows results
- Filters work together
- Results update immediately
- Page resets to 1 when filtering

---

## 4. Export to CSV ✅

### How to Test:
1. Go to **Patients** page
2. Click the **"Export to CSV"** button
3. A CSV file will download to your computer
4. Open the file in **Excel or Notepad**
5. Verify all patient data is included

### What to Verify:
- File downloads successfully
- File name includes date (e.g., `patients_2024-01-15.csv`)
- CSV opens properly in Excel
- All columns are present
- All data is included

---

## 5. Audit Logs Viewer 📋

### How to Test:
1. Click on **"Audit Logs"** in the sidebar (NEW page!)
2. You'll see a table of all system activities
3. Try the filters:
   - **Filter by Action**: INSERT, UPDATE, DELETE
   - **Filter by Table**: Select different tables
4. Click **"View"** button on any log entry to see details
5. Click **"Export Logs"** to download audit data

### What to Verify:
- Audit logs display correctly
- Filters work properly
- Details modal shows old vs new values
- Export button creates a CSV file
- Logs auto-refresh every 30 seconds (top right)

### Example Actions to Trigger Logs:
- Add a new patient
- Edit an existing patient
- Delete a patient
- Each action should create an audit log entry

---

## 6. Staff Shifts Management 👥

### How to Test:
1. Click on **"Staff Shifts"** in the sidebar (NEW page!)
2. **Add New Shift**:
   - Select a staff member from dropdown
   - Enter shift name (e.g., "Morning Shift")
   - Enter shift date
   - Enter start time (e.g., 08:00)
   - Enter end time (e.g., 17:00)
   - Click "Add Shift"
3. See your shift appear in the table
4. **Duration** should auto-calculate (9 hours in this example)

### Filters:
- **Filter by Staff**: Select a staff member
- **Filter by Date**: Select a specific date
- Only matching shifts will display

### What to Verify:
- Can add new shifts
- Shifts appear in table
- Duration calculates correctly
- Filters narrow the list
- Staff member names display correctly

---

## 7. Dashboard Charts 📊

### How to Test:
1. Go to **Dashboard** page
2. Look for two charts:
   - **Appointments Chart** (line graph showing trends)
   - **Revenue Chart** (doughnut chart)
3. Charts should display with sample data
4. Try hovering over chart elements to see tooltips

### What to Verify:
- Charts load and display
- Charts are responsive
- Hover tooltips appear
- Chart legend is visible

---

## 8. Responsive Design 📱

### How to Test (Desktop):
1. Press **F12** to open Developer Tools
2. Click the mobile device icon 📱
3. Select different device sizes:
   - iPhone (375px)
   - iPad (768px)
   - Tablet

### Mobile Features to Check:
- Sidebar converts to hamburger menu ☰
- Text remains readable
- Buttons work on touch
- Tables adjust for smaller screens
- No horizontal scrolling needed

### What to Verify:
- Mobile menu appears on small screens
- Navigation works on mobile
- Forms are touch-friendly
- Data tables are readable

---

## 9. Browser Cache Busting ✅

### How to Test:
1. Press **Ctrl + Shift + Delete** (or Cmd + Shift + Delete on Mac)
2. Select "Cookies and other site data"
3. Click "Clear data"
4. Refresh the HMS page (Ctrl + F5)
5. All features should load correctly

### What to Verify:
- No "304 Not Modified" errors in browser console
- All styles and scripts load
- Dark mode works after cache clear
- Features display correctly

---

## 10. Feature Integration ✅

### Complete User Workflow:
1. **Log in** to HMS
2. **Toggle dark mode** 🌙
3. Go to **Patients** page
4. **Search and filter** for a specific patient
5. **Add a new patient** (creates audit log entry)
6. **Export patients** to CSV
7. Go to **Staff Shifts**
8. **Add a new shift**
9. View **Audit Logs** to confirm both entries were logged
10. Toggle between mobile and desktop views

---

## 11. Database Features ✅

### Tables Created:
- ✅ `staff_shifts` - For shift management
- ✅ `audit_logs` - For tracking all changes
- ✅ `user_permissions` - For role-based access
- ✅ `export_jobs` - For export tracking

### What to Check:
1. All new tables are in your `hms_db` database
2. Shift data saves to database when added
3. Audit entries appear immediately after actions
4. No SQL errors in PHP error logs

---

## API Endpoints Testing

### New Endpoints Available:
```
GET  /php/api.php?action=get_patients_paginated&limit=10&offset=0
GET  /php/api.php?action=search_patients&q=john&filter=Male
GET  /php/api.php?action=get_audit_logs&limit=20
GET  /php/api.php?action=get_staff_shifts&staff_id=1
POST /php/api.php?action=add_staff_shift
GET  /php/api.php?action=export_to_csv&table=patients
```

### Test via Browser Console:
```javascript
// Test pagination
fetch('php/api.php?action=get_patients_paginated&limit=5')
  .then(r => r.json())
  .then(d => console.log(d))

// Test search
fetch('php/api.php?action=search_patients&q=john')
  .then(r => r.json())
  .then(d => console.log(d))

// Test audit logs
fetch('php/api.php?action=get_audit_logs')
  .then(r => r.json())
  .then(d => console.log(d))
```

---

## 📋 Troubleshooting

### Charts Not Showing?
- Clear browser cache (Ctrl + Shift + Delete)
- Check browser console for errors (F12)
- Verify Chart.js CDN is accessible

### Pagination Not Working?
- Ensure you have more than 10 patients in database
- Check browser console for API errors
- Verify `get_patients_paginated` endpoint in api.php

### Audit Logs Empty?
- Try performing an action (add/edit patient)
- Wait a moment for the log to write
- Refresh the audit logs page

### Mobile View Not Responsive?
- Clear browser cache
- Try on actual mobile device
- Check if CSS variables are loading

### Dark Mode Not Persisting?
- Check if localStorage is enabled
- Clear browser cache
- Try in a private/incognito window

---

## 🎯 Feature Checklist

**Core Features:**
- [ ] Dark mode toggles and persists
- [ ] Pagination works on patients page
- [ ] Search and filters work together
- [ ] Export to CSV downloads file
- [ ] Audit logs display all actions
- [ ] Staff shifts can be created
- [ ] Dashboard charts display
- [ ] Mobile view is responsive

**Advanced Features:**
- [ ] Shift duration calculates correctly
- [ ] Filters work independently
- [ ] Combined filters narrow results
- [ ] Audit log modal shows details
- [ ] Export includes timestamps
- [ ] Hamburger menu appears on mobile

---

## 📞 Support

If you encounter any issues:

1. **Check Browser Console** - F12 → Console tab
2. **Check PHP Error Logs** - C:\xampp\apache\logs\error.log
3. **Check Database** - Open phpMyAdmin
4. **Verify File Sync** - Both C:\Users\dhrub\HMS and C:\xampp\htdocs\HMS should match

---

## 🎉 What's New

**New Pages:**
- 📋 Audit Logs - Track all system changes
- 👥 Staff Shifts - Manage work schedules

**New Pages Features:**
- Advanced filtering
- Export functionality
- Real-time updates
- Responsive design
- Dark mode support

**Enhanced Pages:**
- All pages now have cache-busting (v=3)
- Pagination support
- Advanced search
- Dark mode compatibility

---

**Enjoy your enhanced HMS system! 🏥**
