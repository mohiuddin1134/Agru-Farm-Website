# XAMPP Setup Guide for Agro Farm

## What is XAMPP?

XAMPP is a free and open-source cross-platform web server solution stack. It includes:
- **X**cross Platform
- **A**pache HTTP Server
- **M**ySQL/MariaDB Database
- **P**HP
- **P**erl

## Installation Steps

### Windows Installation

1. **Download XAMPP**
   - Visit https://www.apachefriends.org/download.html
   - Download the Windows installer
   - Choose PHP 8.0 or higher version

2. **Install XAMPP**
   - Run the installer (.exe file)
   - Choose installation folder (usually C:\xampp\)
   - Select components to install:
     - ✓ Apache
     - ✓ MySQL
     - ✓ PHP
     - ✓ PhpMyAdmin
   - Complete the installation

3. **Start XAMPP**
   - Open XAMPP Control Panel
   - Click "Start" next to Apache
   - Click "Start" next to MySQL
   - Wait for green indicators

## Project Setup

1. **Create Project Directory**
   ```
   C:\xampp\htdocs\Agru-Farm-Website\
   ```

2. **Copy Project Files**
   - Extract all project files into the directory above

3. **Create Database**
   - Open http://localhost/phpmyadmin in browser
   - Click "New" to create database
   - Database Name: `agro_farm_db`
   - Collation: `utf8mb4_unicode_ci`
   - Click "Create"

4. **Update config.php** (if needed)
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'agro_farm_db');
   ```

## Accessing the Application

- **Home Page**: http://localhost/Agru-Farm-Website/
- **Installation**: http://localhost/Agru-Farm-Website/install.php
- **Database Admin**: http://localhost/phpmyadmin

## Common Issues and Solutions

### Apache Won't Start
- Check if another application is using port 80
- Try changing Apache port in xampp/apache/conf/httpd.conf
- Run as Administrator

### MySQL Won't Start
- Check if MySQL is already running
- Delete .pid files in xampp/mysql/data/ folder
- Check disk space

### Database Connection Error
- Verify MySQL is running (green indicator in XAMPP)
- Check database credentials in config.php
- Verify database exists in phpMyAdmin

### PHP Files Show as Text
- Ensure Apache is running
- Check PHP installation in XAMPP Control Panel
- Restart Apache after making changes

## Stopping XAMPP

1. Open XAMPP Control Panel
2. Click "Stop" next to MySQL
3. Click "Stop" next to Apache
4. Close the Control Panel

⚠️ **Important**: Always stop XAMPP before shutting down your computer!

## Security Notes

1. Change MySQL root password in production
2. Remove or protect install.php after setup
3. Use strong passwords for admin accounts
4. Keep XAMPP and PHP updated
5. Don't expose sensitive files to the internet

## Performance Tips

1. Disable unused services
2. Allocate sufficient RAM to XAMPP
3. Optimize database queries
4. Use browser caching
5. Compress response files

## Next Steps

After XAMPP is setup:
1. Run install.php to create database tables
2. Insert sample data for testing
3. Login with test credentials
4. Start using the application

## Support

For XAMPP issues:
- Visit https://apachefriends.org/
- Check official documentation
- Review error logs in XAMPP Control Panel

---

**Happy Farming! 🌾**
