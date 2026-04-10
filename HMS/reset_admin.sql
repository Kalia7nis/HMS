-- reset_admin.sql
-- Safe script to create/repair the `admin` table and insert the default admin user.
-- Use in phpMyAdmin (SQL tab) or via mysql CLI.

USE hms_db;

-- 1) Create table if it doesn't exist (non-destructive)
CREATE TABLE IF NOT EXISTS admin (
    admin_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2) If some columns are missing (older malformed table), add them safely.
-- NOTE: MySQL prior to 8.0 does not support ALTER TABLE ... ADD COLUMN IF NOT EXISTS,
-- so we query information_schema and only run ALTER when needed.

SELECT COUNT(*) INTO @has_username
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = 'hms_db' AND TABLE_NAME = 'admin' AND COLUMN_NAME = 'username';

SET @sql = IF(@has_username = 0,
  'ALTER TABLE admin ADD COLUMN username VARCHAR(50) UNIQUE NOT NULL AFTER admin_id',
  'SELECT "username_already_present"');

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SELECT COUNT(*) INTO @has_password
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = 'hms_db' AND TABLE_NAME = 'admin' AND COLUMN_NAME = 'password';

SET @sql = IF(@has_password = 0,
  'ALTER TABLE admin ADD COLUMN password VARCHAR(255) NOT NULL AFTER username',
  'SELECT "password_already_present"');

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SELECT COUNT(*) INTO @has_email
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = 'hms_db' AND TABLE_NAME = 'admin' AND COLUMN_NAME = 'email';

SET @sql = IF(@has_email = 0,
  'ALTER TABLE admin ADD COLUMN email VARCHAR(100) NOT NULL AFTER password',
  'SELECT "email_already_present"');

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 3) Insert the default admin user (non-failing if already present)
INSERT IGNORE INTO admin (username, password, email)
VALUES ('admin', '5f4dcc3b5aa765d61d8327deb882cf99', 'admin@hms.com');

-- 4) Optional: Reset admin password (uncomment and change 'newpassword' to set a password)
-- UPDATE admin SET password = MD5('newpassword') WHERE username = 'admin';

-- 5) Verify
SELECT * FROM admin LIMIT 10;
