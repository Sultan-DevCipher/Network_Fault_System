# Quick Setup Guide

## Step-by-Step Installation

### 1. Install XAMPP
- Download and install XAMPP from https://www.apachefriends.org/
- Start Apache and MySQL services from XAMPP Control Panel

### 2. Database Setup
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Click "New" to create a database
3. Name it: `network_fault_system`
4. Click "Import" tab
5. Choose file: `database/setup.sql`
6. Click "Go"

**OR** manually run SQL commands:
- Open `database/setup.sql` in a text editor
- Copy all SQL commands
- Paste in phpMyAdmin SQL tab and execute

### 3. Configure Database Connection
Edit `config/database.php`:
```php
private $host = "localhost";
private $db_name = "network_fault_system";
private $username = "root";
private $password = ""; // Leave empty for XAMPP default
```

### 4. Test the Installation
1. Open browser: `http://localhost/network-fault-system/`
2. You should see the landing page
3. Click "Register" to create a test account
4. Or login with:
   - Username: `admin`
   - Password: `password`

### 5. Enable Email Notifications (Optional)
Edit `config/email.php`:
```php
define('EMAIL_ENABLED', true); // Change to true
define('EMAIL_FROM', 'your-email@domain.com');
define('EMAIL_FROM_NAME', 'Network Support');
```

## Common Issues

### Issue: "Connection error" or "Database not found"
**Solution**: 
- Check MySQL service is running in XAMPP
- Verify database name matches in `config/database.php`
- Ensure database was created successfully

### Issue: CSS/JavaScript not loading
**Solution**:
- Check browser console for 404 errors
- Verify files exist in `assets/css/` and `assets/js/`
- Clear browser cache (Ctrl+F5)

### Issue: "Session already started" error
**Solution**:
- Check if `session_start()` is called multiple times
- Look for duplicate includes of `auth.php`

### Issue: Can't login with admin account
**Solution**:
- Verify database was imported correctly
- Check if admin user exists: Run `SELECT * FROM users WHERE username='admin'` in phpMyAdmin
- Try resetting password manually in database

## First Steps After Installation

1. **Change Admin Password**
   - Login as admin
   - Go to profile settings (if available) or update directly in database
   - Use: `UPDATE users SET password = '$2y$10$...' WHERE username='admin'`
   - Generate new hash using: `password_hash('newpassword', PASSWORD_DEFAULT)`

2. **Test Fault Reporting**
   - Create a test user account
   - Submit a test fault report
   - Verify it appears in admin dashboard

3. **Configure Email** (if needed)
   - Set up SMTP credentials
   - Test email sending
   - Verify notifications work

4. **Customize**
   - Update organization name in pages
   - Modify email templates
   - Adjust categories if needed

## Production Deployment Checklist

- [ ] Change all default passwords
- [ ] Update database credentials
- [ ] Configure email settings
- [ ] Set up SSL/HTTPS
- [ ] Configure proper file permissions
- [ ] Set up database backups
- [ ] Review and update security settings
- [ ] Test all functionality
- [ ] Remove sample/test data
- [ ] Set up error logging
- [ ] Configure session security
- [ ] Review PHP error reporting settings

## Support

For detailed documentation, see `README.md`
