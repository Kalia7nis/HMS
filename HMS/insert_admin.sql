-- insert_admin.sql
-- Insert default admin user (safe: uses INSERT IGNORE)
-- Run this in phpMyAdmin (SQL tab) or via MySQL CLI.

USE hms_db;

INSERT IGNORE INTO admin (username, password, email)
VALUES ('admin', '5f4dcc3b5aa765d61d8327deb882cf99', 'admin@hms.com');

-- Optional: reset admin password to a new value
-- UPDATE admin SET password = MD5('newpassword') WHERE username = 'admin';

SELECT * FROM admin LIMIT 10;
