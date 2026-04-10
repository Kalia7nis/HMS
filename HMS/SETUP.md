# Hospital Management System - Quick Start Guide

## Step-by-Step Setup Instructions

### Prerequisites
- Apache or Nginx web server with PHP support
- MySQL/MariaDB database server
- phpMyAdmin (recommended) or MySQL command line client

### Installation

#### 1. Set Up Database

**Option A: Using phpMyAdmin**
1. Open phpMyAdmin in your browser
2. Click "New" to create a new database
3. Name it: `hms_db`
4. Click "Create"
5. Select the new database
6. Click "Import" tab
7. Choose the `database.sql` file from the HMS folder
8. Click "Import"

**Option B: Using MySQL Command Line**
```bash
mysql -u root -p < /path/to/HMS/database.sql
```

> **Windows tip:** if you see the error `"'mysql' is not recognized as an internal or external command"` it means the
> MySQL client executable is not on your system `PATH`. You can either run the full path to `mysql.exe` (for example:
> `"C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql" -u root -p < C:\path\to\database.sql`),
> add the MySQL `bin` directory to your `PATH` environment variable, or simply use **Option A** (phpMyAdmin) which
> uses a browser interface and does not require a command line.

#### 2. Configure Database Connection

1. Open `php/config.php`
2. Update these lines with your database credentials:
```php
define('DB_SERVER', 'localhost');      // Your MySQL server
define('DB_USERNAME', 'root');          // Your MySQL username
define('DB_PASSWORD', '');              // Your MySQL password
define('DB_NAME', 'hms_db');
```

3. Optional patient registration notifications:
```php
define('PATIENT_REGISTRATION_NOTIFY_ENABLED', true);
define('PATIENT_REGISTRATION_NOTIFY_PROVIDER', 'twilio');
define('PATIENT_REGISTRATION_NOTIFY_CHANNEL', 'sms'); // sms, whatsapp, both
define('TWILIO_ACCOUNT_SID', 'your_sid');
define('TWILIO_AUTH_TOKEN', 'your_auth_token');
define('TWILIO_SMS_FROM', '+1234567890');
define('TWILIO_WHATSAPP_FROM', 'whatsapp:+14155238886');
```
If these remain disabled, the patient will still be created and no message is sent.

#### 3. Deploy Files

**For XAMPP (Windows):**
- Copy HMS folder to: `C:\xampp\htdocs\HMS`

**For XAMPP (Mac):**
- Copy HMS folder to: `/Applications/XAMPP/xamppfiles/htdocs/HMS`

**For Linux:**
- Copy HMS folder to: `/var/www/html/HMS`

**For Nginx:**
- Copy HMS folder to your configured web root

#### 4. Start Services

**XAMPP:**
1. Open XAMPP Control Panel
2. Start Apache and MySQL services

**Other Systems:**
- Ensure Apache/Nginx and MySQL services are running

#### 5. Access the Application

Open your browser and navigate to:
```
http://localhost/HMS/index.html
```

### Default Login

- **Username:** admin
- **Password:** admin

### First Steps After Login

1. **Dashboard**: Check the overview statistics
2. **Add Doctors**: Start by adding doctors to the system
3. **Add Patients**: Add patient records
4. **Schedule Appointments**: Create appointments for patients
5. **Manage Records**: Keep track of medical histories

## Troubleshooting

### "Connection failed" Error
- Check MySQL is running
- Verify credentials in `php/config.php`
- Ensure `hms_db` database exists

### Files not loading (CSS/JS not working)
- Verify file paths are correct
- Check file permissions (should be readable)
- Clear browser cache
- Try a different browser

### Database import fails
- Ensure database is empty before importing
- Check file encoding is UTF-8
- Verify MySQL version compatibility
- If you encountered the `mysql not recognized` error on Windows, see the note above or stick with phpMyAdmin.

### API calls return errors
- Check browser console for errors (F12)
- Verify PHP error logs
- Ensure all required fields are filled in forms

## System Requirements

- **PHP:** 7.4 or higher
- **MySQL:** 5.7 or higher (MariaDB 10.2+)
- **Browser:** Modern browser (Chrome, Firefox, Safari, Edge)
- **Disk Space:** ~50 MB minimum
- **RAM:** 512 MB minimum

## Important Notes

1. **Security**: Change the default admin password immediately
2. **Backup**: Regularly backup your database
3. **Updates**: Keep PHP and MySQL updated
4. **SSL**: Use HTTPS in production environment
5. **Password Hashing**: Consider upgrading from MD5 to bcrypt

## File Permissions

Ensure these directories have proper permissions:
- `php/` - Should be readable and executable
- `css/` - Should be readable
- `js/` - Should be readable

## Performance Tips

1. Index commonly searched fields in the database
2. Limit displayed records and use pagination
3. Enable PHP caching
4. Compress CSS and JavaScript files
5. Use a CDN for static assets

## Customization

### Changing Colors
Edit `css/style.css` and modify the `:root` variables:
```css
:root {
    --primary-color: #2196F3;
    --secondary-color: #FF5722;
    /* ... other colors ... */
}
```

### Adding New Specializations
Edit `doctors.html` and update the specialization dropdown with new options

### Modifying Database Fields
1. Alter the table structure in your database
2. Update corresponding HTML form fields
3. Update PHP API code to handle new fields

## Getting Help

1. Check the README.md for detailed documentation
2. Review the database schema in database.sql
3. Check browser console for JavaScript errors (F12)
4. Check PHP error logs in your web server configuration

## Next Steps

- Deploy to a production server with proper SSL certificates
- Implement user roles (Doctor, Patient, Receptionist)
- Add email notifications
- Set up automated backups
- Implement two-factor authentication

---

For additional support, refer to the main README.md file.
