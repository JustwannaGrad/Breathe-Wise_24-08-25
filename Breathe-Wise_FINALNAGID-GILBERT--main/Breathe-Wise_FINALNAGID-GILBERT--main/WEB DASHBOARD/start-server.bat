@echo off
echo Starting BreatheWise Development Server...
echo.
echo Make sure you have:
echo 1. XAMPP installed and running
echo 2. MySQL service started in XAMPP
echo 3. Database 'breathewise_db' created
echo 4. Schema imported from database/schema.sql
echo.
echo The application will be available at: http://localhost:8000
echo Press Ctrl+C to stop the server
echo.
cd /d "%~dp0"
php -S localhost:8000
pause
