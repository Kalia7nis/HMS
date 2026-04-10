# Troubleshooting Guide - New Features Not Showing

## Quick Fixes

### 1. Browser Cache Issue (Most Common)
**Symptoms:** Menu items don't show, pages won't load, styles look wrong

**Fix:**
```
Press: Ctrl + Shift + Delete
Or: Ctrl + F5 (Hard Refresh)
Or: Cmd + Shift + Delete (Mac)
Or: Cmd + Shift + R (Mac Hard Refresh)
```

**Then:**
- Close all browser tabs with HMS
- Close browser completely
- Reopen and navigate to index.html

---

### 2. Database Not Updated

**Symptoms:** Pages load but no data showing, "Table doesn't exist" errors

**Fix:**
```bash
# Via Command Prompt/PowerShell
mysql -u root -p hms_db < C:\Users\dhrub\HMS\database.sql

# Or via MySQL CLI
mysql -u root -p
> USE hms_db;
> SOURCE C:\Users\dhrub\HMS\database.sql;
```

**Verify with:**
```sql
SHOW TABLES;
-- Should show 13 tables including:
-- emergency_contacts, prescriptions, lab_tests, hospital_staff, hospital_rooms, room_allocations
```

---

### 3. JavaScript Console Errors

**Steps:**
1. Press `F12` to open Developer Tools
2. Click on "Console" tab
3. Look for red error messages
4. Take a screenshot and check what file/line has error

**Common Errors & Fixes:**

| Error | Cause | Fix |
|-------|-------|-----|
| `showAlert is not defined` | script.js not loading | Check `<script src="js/script.js">` tag |
| `Uncaught SyntaxError` | JavaScript syntax error | Check browser console line number |
| `Failed to fetch` | API error | Check database connection |
| `undefined is not a function` | Function name mismatch | Verify function names match |

---

### 4. Database Connection Issues

**Symptoms:** All pages show but data won't load, API errors

**Check php/config.php:**
```php
define('DB_SERVER', 'localhost');    // Usually correct
define('DB_USERNAME', 'root');       // Check if username is 'root'
define('DB_PASSWORD', '');           // Check if empty or has password
define('DB_NAME', 'hms_db');         // Must be 'hms_db'
```

**Test Connection:**
1. Open `php/api.php?action=get_dashboard_stats` in browser
2. Should see JSON response like:
```json
{"success":true,"data":{"total_patients":2,"total_doctors":3,...}}
```

3. If error:
   - Check MySQL is running: `mysql -u root -p -e "SELECT 1;"`
   - Check database exists: `mysql -u root -p -e "SHOW DATABASES;"`
   - Check user/password in config.php

---

### 5. Files Not Found

**Symptoms:** 404 errors, pages say "file not found"

**Verify Files Exist:**
```
c:\Users\dhrub\HMS\prescriptions.html      ✓
c:\Users\dhrub\HMS\lab-tests.html          ✓
c:\Users\dhrub\HMS\staff.html              ✓
c:\Users\dhrub\HMS\rooms.html              ✓
c:\Users\dhrub\HMS\css\style.css           ✓
c:\Users\dhrub\HMS\js\script.js            ✓
c:\Users\dhrub\HMS\php\api.php             ✓
```

**If Missing:**
- Re-extract the files
- Or copy from NEW_FEATURES.md and create manually

---

### 6. Sidebar Not Updated

**Symptoms:** Menu items missing, still shows old menu

**Fix:**
1. Open `dashboard.html` in text editor
2. Find `<div class="sidebar">`
3. Verify it has all 10 items including:
   - Prescriptions
   - Lab Tests
   - Staff
   - Rooms & Beds

4. If not, manually add these lines:
```html
<li><a href="prescriptions.html">Prescriptions</a></li>
<li><a href="lab-tests.html">Lab Tests</a></li>
<li><a href="staff.html">Staff</a></li>
<li><a href="rooms.html">Rooms & Beds</a></li>
```

---

### 7. CSS Not Loading

**Symptoms:** Pages look ugly, no styling, links look wrong

**Fix:**
1. Check `<link rel="stylesheet" href="css/style.css">` in each HTML file
2. Verify path is relative: `css/style.css` (not absolute path)
3. Hard refresh browser (Ctrl+F5)
4. Check browser Network tab (F12 → Network):
   - Look for `style.css`
   - Should show status 200 (OK), not 404

---

### 8. Login Issues

**Symptoms:** Can't login, keeps showing login page

**Default Credentials:**
- Username: `admin`
- Password: `password` (NOT encrypted in database.sql)

**Note:** Database.sql uses MD5 hash for 'password':
```
MD5('password') = '5f4dcc3b5aa765d61d8327deb882cf99'
```

**If login fails:**
1. Reset database: `mysql hms_db < database.sql`
2. Try username: `admin`, password: `password`
3. Check config.php has correct credentials
4. Check admin table has data:
```sql
SELECT * FROM admin;
```

---

### 11. Duplicate Entry When Importing Sample Data

**Error message (example):**
```
#1062 - Duplicate entry 'admin' for key 'username'
```

This happens when you run `database.sql` more than once against a database
that already contains the default administrator row. The script inserts a
single admin account, so a second import tries to create a user with the same
username and MySQL rejects it.

**Solutions:**
1. **Start fresh:** drop `hms_db` and re-import the SQL (`DROP DATABASE hms_db;`).
2. **Use `INSERT IGNORE`:** the updated `database.sql` now uses `INSERT IGNORE`
   for the admin row, which silently skips the insert if the user already
   exists.
3. **Manually remove the row:**
   ```sql
   DELETE FROM admin WHERE username='admin';
   ```
   then re-run the import.

Any of these options will prevent the duplicate-key error.

If you prefer an automated fix, there's a small helper script available in the
project root: `reset_admin.sql`. It will create/repair the `admin` table and
insert the default administrator row. You can run it directly from phpMyAdmin
via the `Import` or `SQL` tab (choose file and click `Go`).

Path: `C:\Users\dhrub\HMS\reset_admin.sql`

+### 12. Unknown Column When Inserting
+
+**Error message (example):**
+```
+#1054 - Unknown column 'username' in 'field list'
+```
+
+This indicates that the `admin` table you are inserting into does not have a
+`username` column. It usually happens when:
+
+1. You're connected to the wrong database (e.g. still on `mysql` default
+   database). Make sure you run `USE hms_db;` before running the insert.
+2. The `admin` table was created with an older/incorrect schema that lacks the
+   `username` field (perhaps from an earlier version of the project).
+
+**Fixes:**
+1. **Select the correct database:**
+   ```sql
+   USE hms_db;
+   DESCRIBE admin;
+   ```
+   If the table doesn't have `username`, drop and re‑create it.
+2. **Re‑import the full schema file:**
+   ```sql
+   DROP TABLE IF EXISTS admin;
+   SOURCE C:\Users\dhrub\HMS\database.sql;
+   ```
+3. **Alternatively, manually alter the table:**
+   ```sql
+   ALTER TABLE admin ADD COLUMN username VARCHAR(50) UNIQUE NOT NULL;
+   ```
+
+After correcting the table structure, rerun the insert or simply re‑import the
+schema.


---

### 9. API Not Responding

**Test:**
1. Open browser
2. Go to: `http://localhost/HMS/php/api.php?action=get_dashboard_stats`
3. Should show JSON, not blank or error

**If Error:**
- Check PHP is running: `php -v`
- Check web server (Apache/Nginx) is running
- Check php/config.php database connection

---

### 10. Modal Dialogs Not Opening

**Symptoms:** Click buttons but modals don't appear

**Check HTML:**
- Modal should have: `id="prescriptionModal"` (matches JavaScript)
- Form should be inside modal
- Close button: `<span class="close" onclick="closePrescriptionModal()">`

**Check CSS:**
- Modal CSS should include `.modal { display: none; }`
- And `.modal[style*="display: block"] { display: flex !important; }`

**Check JavaScript:**
- Function names in onclick should match functions in page
- Example: `onclick="openAddPrescriptionModal()"` should have function `function openAddPrescriptionModal()`

---

## Step-by-Step Diagnostic

**If pages still not showing, follow this sequence:**

### Step 1: Check Files
```bash
# PowerShell
Test-Path "C:\Users\dhrub\HMS\prescriptions.html"
Test-Path "C:\Users\dhrub\HMS\lab-tests.html"
Test-Path "C:\Users\dhrub\HMS\staff.html"
Test-Path "C:\Users\dhrub\HMS\rooms.html"
```

### Step 2: Check Database
```sql
USE hms_db;
SHOW TABLES;
SELECT COUNT(*) FROM prescriptions;
SELECT COUNT(*) FROM lab_tests;
```

### Step 3: Check API
- Open: `http://yourserver/HMS/php/api.php?action=get_prescriptions`
- Should return JSON with prescription data

### Step 4: Check Browser Console
- Press F12
- Go to Console tab
- Look for red errors
- Check Network tab for failed requests

### Step 5: Test Each Page
- Go to prescriptions.html directly
- Check sidebar shows new menu items
- Check tables load data
- Check Add button works

---

## Getting Help

If still stuck:

1. **Check Error in Console (F12)**
   - Screenshot the error
   - Note the line number and file

2. **Verify Database**
   ```sql
   SHOW TABLES;
   SELECT * FROM hospital_staff LIMIT 1;
   ```

3. **Test API Endpoint**
   ```
   http://localhost/HMS/php/api.php?action=get_staff
   ```

4. **Check Logs**
   - PHP error log (if available)
   - MySQL error log

5. **Restart Services**
   ```bash
   # Restart Apache (if using XAMPP)
   # Or restart your web server
   ```

---

## Common Solutions Summary

| Problem | Solution |
|---------|----------|
| New pages not in menu | Clear cache (Ctrl+F5) or update dashboard.html |
| Data not showing | Run database.sql in MySQL |
| Buttons don't work | Check browser console for errors (F12) |
| CSS looks wrong | Hard refresh (Ctrl+F5) |
| Can't login | Check config.php, verify admin table |
| API errors | Check database connection in config.php |
| Pages load but blank | Check if login required, verify session |
| Modal doesn't open | Check modal ID matches JavaScript function |

---

**Version**: 1.0
**Last Updated**: February 12, 2026
**Status**: Ready for troubleshooting
