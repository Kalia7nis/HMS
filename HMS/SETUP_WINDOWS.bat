@echo off
REM Hospital Management System - Setup Assistant
REM This script helps you get the HMS project running

echo.
echo ============================================
echo Hospital Management System - Setup Assistant
echo ============================================
echo.
echo This script will help you set up HMS locally.
echo.
echo REQUIREMENTS:
echo 1. PHP 7.4+ (from https://www.php.net/downloads)
echo 2. MySQL 5.7+ (from https://www.mysql.com/downloads/)
echo 3. A web browser
echo.
echo XAMPP/WAMP/LARAGON is recommended for easy setup:
echo - XAMPP: https://www.apachefriends.org/
echo - WAMP: http://www.wampserver.com/
echo - LARAGON: https://laragon.org/
echo.
echo ============================================
echo SETUP STEPS:
echo ============================================
echo.
echo Step 1: Install XAMPP/WAMP/LARAGON
echo   - Download and install from links above
echo   - Start Apache and MySQL services
echo.
echo Step 2: Copy HMS Files
echo   - Copy entire HMS folder to:
echo     * XAMPP: C:\xampp\htdocs\HMS
echo     * WAMP: C:\wamp\www\HMS
echo     * LARAGON: C:\laragon\www\HMS
echo.
echo Step 3: Import Database
echo   - Open phpMyAdmin (http://localhost/phpmyadmin)
echo   - Create new database named "hms_db"
echo   - Import database.sql file
echo.
echo Step 4: Configure PHP
echo   - Edit php/config.php with your database credentials
echo.
echo Step 5: Access Application
echo   - Open http://localhost/HMS/overview.html
echo   - Login with admin / admin
echo.
echo ============================================
echo FOR QUICK TESTING (No database):
echo ============================================
echo.
echo You can still view the HTML pages locally:
echo - Open any HTML file directly in your browser
echo - Static content will display
echo - Database features won't work until MySQL is set up
echo.
pause
