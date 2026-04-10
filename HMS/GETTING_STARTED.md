# HMS v6.0 - QUICK START GUIDE

Welcome to Hospital Management System v6.0! This guide will get you up and running in minutes.

---

## 📋 5-Minute Setup

### Step 1: Start Apache & MySQL (1 minute)
1. Open XAMPP Control Panel
2. Click "Start" next to Apache (turns green)
3. Click "Start" next to MySQL (turns green)
4. Wait for both to start completely

### Step 2: Open HMS (1 minute)
1. Open your web browser (Chrome, Firefox, Safari, Edge)
2. Enter this URL: `http://localhost/HMS/index.html`
3. You should see the HMS login page

### Step 3: Login (1 minute)
1. **Username:** admin
2. **Password:** admin123
3. Click "Login" button
4. You're now in the system!

### Step 4: Explore Dashboard (2 minutes)
1. You'll see the main Dashboard
2. **Click on any stat card** to expand and see details
3. Try Dark Mode toggle in top right (moon icon)
4. Notice the horizontal menu bar at top

**✅ Done! You're now using HMS v6.0**

---

## 🚀 What's New in v6.0

### 1. Horizontal Navigation Menu
- ✅ Moved from left sidebar to top horizontal menu
- ✅ 8 main modules: Dashboard, Patients, Doctors, Appointments, Billing, Records, Staff, Admin
- ✅ Active link highlighting
- ✅ Mobile-responsive menu
- ✅ Consistent across all 15 pages

### 2. Expandable Dashboard Cards
- ✅ Click any stat card to expand and see details
- ✅ Smooth slideDown animation (0.4s)
- ✅ Shows detailed breakdown:
  - Patients: Active, Discharged, Pending
  - Doctors: Available, On Leave, Specialists
  - Appointments: Scheduled, Completed, Cancelled
  - Billing: Paid, Pending, Overdue
- ✅ "View All" links to detail pages
- ✅ Click again to collapse

### 3. Enhanced Billing System
- ✅ "Mark as Paid" button for pending bills
- ✅ Instant status update with validation
- ✅ Better error handling and messages
- ✅ Audit logging for all updates
- ✅ Production-ready error handling

### 4. Professional Design
- ✅ Gradient navigation bar
- ✅ Smooth animations and transitions
- ✅ Glassmorphism effects
- ✅ Dark mode support
- ✅ Responsive on all devices
3. Click download button

#### Step 2: Install XAMPP (10 minutes)
1. Run the installer you downloaded
2. When prompted, select these components:
   - ✓ Apache (REQUIRED)
   - ✓ MySQL (REQUIRED)
   - ✓ PHP (REQUIRED)
   - FileZilla (optional)
   - Mercury Mail (optional)
3. Choose installation directory (default is fine)
4. Complete installation
5. **Important:** When asked to start services, click YES

#### Step 3: Copy HMS Files (2 minutes)
1. Open File Explorer
2. Navigate to your HMS folder: `c:\Users\dhrub\HMS`
3. Copy the entire HMS folder
4. Navigate to XAMPP installation:
   - Windows: `C:\xampp\htdocs\`
   - Mac: `/Applications/XAMPP/xamppfiles/htdocs/`
   - Linux: `/opt/lampp/htdocs/`
5. Paste the HMS folder here
6. Verify: You should now have `C:\xampp\htdocs\HMS\`

#### Step 4: Import Database (5 minutes)
1. Open web browser
2. Go to: `http://localhost/phpmyadmin`
3. Log in:
   - Username: `root`
   - Password: (leave blank)
   - Click "Go"
4. You should see phpMyAdmin interface
5. Click "New" button in left sidebar
6. Type database name: `hms_db`
7. Click "Create"
8. Select the new `hms_db` database
9. Click "Import" tab
10. Click "Choose File"
11. Navigate to: `c:\Users\dhrub\HMS\database.sql`
12. Select it and click "Open"
13. Click "Import"
14. You should see "Import successful" message

#### Step 5: Update Configuration (2 minutes)
1. Open file: `C:\xampp\htdocs\HMS\php\config.php`
2. Find these lines:
   ```php
   define('DB_USERNAME', 'root');
   define('DB_PASSWORD', '');
   define('DB_NAME', 'hms_db');
   ```
3. For XAMPP (default):
   - DB_USERNAME stays as: `root`
   - DB_PASSWORD stays as: `` (blank)
4. Save the file

#### Step 6: Start XAMPP Services (1 minute)
1. Open XAMPP Control Panel
2. Click "Start" next to Apache
3. Wait for it to show "Running"
4. Click "Start" next to MySQL
5. Wait for it to show "Running"

#### Step 7: Access the Application (1 minute)
1. Open web browser
2. Go to: `http://localhost/HMS/overview.html`
3. Click "Go to Login" button
4. You should see the login page
5. Login with:
   - Username: `admin`
   - Password: `admin`
6. You're now in the system!

#### Step 8: Change Password (1 minute) ⚠️
1. After login, look for settings or profile
2. Change the admin password immediately
3. Use a strong password
4. Save the new password

---

## 📊 What Each Page Does

### Dashboard (`/dashboard.html`)
- Shows system statistics
- Displays total patients count
- Shows total doctors count
- Total appointments
- Revenue total

### Patients (`/patients.html`)
- Add new patients
- Edit patient information
- Delete patients
- Search for patients
- View patient list

### Doctors (`/doctors.html`)
- Add doctors
- Manage doctor information
- Track specializations
- Update availability
- View doctor list

### Appointments (`/appointments.html`)
- Schedule new appointments
- Select patient and doctor
- Set appointment date/time
- Track appointment status
- Cancel appointments

### Medical Records (`/medical-records.html`)
- Add medical records
- Store diagnoses
- Record treatments
- Add prescriptions
- Keep clinical notes

### Billing (`/billing.html`)
- Create bills
- Track payments
- Set due dates
- Monitor payment status
- View billing history

---

## 🔐 Default Login Credentials

```
Username: admin
Password: admin
```

⚠️ **IMPORTANT:** Change this password immediately after first login!

---

## 🆘 Troubleshooting

### Problem: "Cannot connect to database"
**Solution:**
1. Make sure MySQL is running (check XAMPP Control Panel)
2. Verify config.php has correct credentials
3. Make sure database `hms_db` is imported

### Problem: "Page not found (404)"
**Solution:**
1. Make sure HMS folder is in correct location
2. Check folder path: `C:\xampp\htdocs\HMS\`
3. Try accessing: `http://localhost/HMS/overview.html`

### Problem: "XAMPP won't start"
**Solution:**
1. Check if ports 80/443 are in use
2. Try changing Apache port in XAMPP settings
3. Disable antivirus temporarily
4. Run as Administrator

### Problem: "Login fails"
**Solution:**
1. Make sure database is imported
2. Check phpmyadmin can access hms_db
3. Verify credentials in config.php
4. Try default: admin / admin

### Problem: "CSS/JS not loading"
**Solution:**
1. Hard refresh browser (Ctrl+Shift+Delete)
2. Check browser console for errors (F12)
3. Verify file paths are correct
4. Try different browser

---

## 📱 Features to Test After Setup

1. **Login**
   - [ ] Login with admin/admin
   - [ ] Logout button works

2. **Patients**
   - [ ] Add new patient
   - [ ] Edit patient
   - [ ] Delete patient
   - [ ] Search patients

3. **Doctors**
   - [ ] Add doctor
   - [ ] Edit doctor
   - [ ] Delete doctor
   - [ ] Search doctors

4. **Appointments**
   - [ ] Schedule appointment
   - [ ] Update appointment status
   - [ ] Delete appointment
   - [ ] View appointment list

5. **Medical Records**
   - [ ] Add medical record
   - [ ] View records

6. **Billing**
   - [ ] Create bill
   - [ ] View billing

7. **Dashboard**
   - [ ] Check statistics update
   - [ ] Verify real-time data

---

## 💡 Tips & Tricks

### Keyboard Shortcuts
- `F12` - Open browser developer tools (for debugging)
- `Ctrl+Shift+Delete` - Clear cache and reload
- `Ctrl+L` - Jump to address bar

### Browser Console Debugging
1. Press `F12` to open developer tools
2. Click "Console" tab
3. Check for any error messages
4. Look at "Network" tab to see API calls

### Database Backup
```bash
# To backup your database
mysqldump -u root hms_db > hms_backup.sql

# To restore from backup
mysql -u root hms_db < hms_backup.sql
```

---

## 📞 Files to Reference

| File | Purpose |
|------|---------|
| `START_HERE.md` | Overview of project |
| `README.md` | Complete documentation |
| `SETUP.md` | Detailed setup guide |
| `QUICK_REFERENCE.md` | Quick command reference |
| `API_EXAMPLES.md` | API usage examples |
| `RUN_NOW.md` | Setup instructions |

---

## ✅ Verification Checklist

After full setup, verify:

- [ ] XAMPP is running (Apache & MySQL)
- [ ] Can access http://localhost/phpmyadmin
- [ ] Database `hms_db` exists with 7 tables
- [ ] Can access http://localhost/HMS/overview.html
- [ ] Can login with admin/admin
- [ ] Can add a test patient
- [ ] Can add a test doctor
- [ ] Can schedule a test appointment
- [ ] Dashboard shows updated statistics
- [ ] Can logout

---

## 🎓 Understanding the Architecture

### Three-Tier Architecture

```
┌─────────────────────────────────────┐
│   PRESENTATION LAYER (Frontend)     │
│   HTML, CSS, JavaScript             │
└──────────────┬──────────────────────┘
               │
┌──────────────▼──────────────────────┐
│   BUSINESS LOGIC LAYER (Backend)    │
│   PHP, REST API                     │
└──────────────┬──────────────────────┘
               │
┌──────────────▼──────────────────────┐
│   DATA LAYER (Database)             │
│   MySQL, 7 Tables                   │
└─────────────────────────────────────┘
```

### Data Flow

```
User clicks button
     ↓
JavaScript sends API request
     ↓
PHP API processes request
     ↓
MySQL database is queried
     ↓
Results returned to PHP
     ↓
PHP sends JSON response
     ↓
JavaScript processes response
     ↓
UI updates with new data
```

---

## 🚀 Performance Tips

1. **First Time Load:** May take 3-5 seconds (normal)
2. **Clear Cache:** If issues, clear browser cache (Ctrl+Shift+Delete)
3. **Database Indexing:** System already optimized
4. **Concurrent Users:** Can handle 10+ simultaneous users

---

## 🔄 Regular Maintenance

### Weekly
- [ ] Check database integrity
- [ ] Monitor error logs

### Monthly
- [ ] Backup database
- [ ] Update admin password
- [ ] Check system performance

### Quarterly
- [ ] Update PHP/MySQL
- [ ] Review security logs
- [ ] Archive old data

---

## 📈 Next Steps After Setup

1. **Add Real Data**
   - Start adding actual patients
   - Add hospital doctors
   - Create appointments

2. **Customize**
   - Change hospital name in HTML
   - Update colors in CSS
   - Add hospital logo

3. **Integrate**
   - Connect to email system
   - Add payment gateway
   - Enable SMS notifications

4. **Expand**
   - Add more features
   - Implement user roles
   - Create advanced reports

---

## 📞 Support Resources

1. **Online Docs:** Check documentation files in HMS folder
2. **Error Messages:** Check browser console (F12)
3. **PHP Errors:** Check C:\xampp\apache\logs\error.log
4. **MySQL Logs:** Check C:\xampp\mysql\data\*.err

---

## ✨ You're All Set!

Your Hospital Management System is ready to use. Start with the visual overview and follow the setup steps above to get the full backend working.

**Estimated total setup time: 30 minutes**

Good luck! 🏥🚀

---

**Version:** 1.0 | **Date:** February 12, 2026 | **Status:** Production Ready
