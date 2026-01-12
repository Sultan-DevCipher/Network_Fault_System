# 🚀 Quick Start Guide - Run the Network Fault System

## Prerequisites
- XAMPP installed (or WAMP/LAMP)
- Web browser (Chrome, Firefox, Edge)

## Step-by-Step Instructions

### Step 1: Start XAMPP Services
1. Open **XAMPP Control Panel**
2. Click **Start** button for **Apache**
3. Click **Start** button for **MySQL**
4. Both should show green "Running" status

### Step 2: Move Project to XAMPP
Your project is currently at:
```
C:\Users\USER\Desktop\network-fault-system
```

**Option A: Copy to XAMPP htdocs**
1. Copy the entire `network-fault-system` folder
2. Paste it into: `C:\xampp\htdocs\`
3. Full path will be: `C:\xampp\htdocs\network-fault-system\`

**Option B: Use Current Location (if XAMPP allows)**
- Keep it where it is and configure XAMPP virtual host (advanced)

### Step 3: Create Database
1. Open browser and go to: **http://localhost/phpmyadmin**
2. Click **"New"** in the left sidebar
3. Database name: `network_fault_system`
4. Collation: `utf8mb4_general_ci`
5. Click **"Create"**

### Step 4: Import Database Schema
1. In phpMyAdmin, select the `network_fault_system` database
2. Click **"Import"** tab at the top
3. Click **"Choose File"** button
4. Navigate to: `C:\Users\USER\Desktop\network-fault-system\database\setup.sql`
5. Click **"Go"** button at the bottom
6. You should see "Import has been successfully finished"

### Step 5: Verify Database Connection
The database config is already set for XAMPP defaults:
- Host: `localhost`
- Database: `network_fault_system`
- Username: `root`
- Password: `` (empty)

**If your MySQL has a password**, edit `config/database.php` and update line 6:
```php
private $password = "your_password_here";
```

### Step 6: Access the System
Open your browser and go to:

**If you copied to htdocs:**
```
http://localhost/network-fault-system/
```

**If using current location:**
```
http://localhost/network-fault-system/
```
(Adjust path based on your XAMPP configuration)

### Step 7: Test Login
Use these default credentials:

**Admin Account:**
- Username: `admin`
- Password: `password`

**Test User Accounts:**
- Username: `john_doe` / Password: `password` (Student)
- Username: `jane_staff` / Password: `password` (Staff)

## What You Should See

1. **Landing Page** (`index.php`)
   - Welcome message
   - Login/Register buttons

2. **After Login** (`dashboard.php`)
   - Your dashboard with statistics
   - "Report New Fault" button
   - Recent reports table

3. **Admin Dashboard** (`admin/dashboard.php`)
   - Overall statistics
   - Recent reports
   - Category statistics

## Quick Test Checklist

- [ ] XAMPP Apache is running (green)
- [ ] XAMPP MySQL is running (green)
- [ ] Database `network_fault_system` exists
- [ ] Database tables are imported (users, fault_categories, fault_reports)
- [ ] Can access `http://localhost/network-fault-system/`
- [ ] Can login with admin/password
- [ ] Can see dashboard
- [ ] Can create a test fault report

## Troubleshooting

### ❌ "Connection error" or "Database not found"
**Fix:**
- Check MySQL is running in XAMPP
- Verify database name is exactly `network_fault_system`
- Check `config/database.php` settings

### ❌ "404 Not Found" or page doesn't load
**Fix:**
- Verify Apache is running
- Check URL path is correct
- Make sure project folder is in `htdocs` directory

### ❌ CSS/JavaScript not loading
**Fix:**
- Check browser console (F12) for errors
- Verify `assets` folder exists (not `assests`)
- Clear browser cache (Ctrl + F5)

### ❌ Can't login
**Fix:**
- Verify database was imported correctly
- Check if admin user exists in `users` table
- Try: `SELECT * FROM users WHERE username='admin'` in phpMyAdmin

### ❌ "Session already started" error
**Fix:**
- This shouldn't happen, but if it does, check for duplicate `session_start()` calls

## Next Steps After Running

1. **Explore the System:**
   - Login as admin → Go to Admin Panel
   - Create a test fault report
   - Update report status
   - View analytics

2. **Test Features:**
   - Register a new user
   - Submit a fault report
   - Filter reports
   - Export reports to CSV

3. **Customize:**
   - Change organization name
   - Modify categories if needed
   - Update email settings (optional)

## Need Help?

- Check `README.md` for detailed documentation
- Check `SETUP.md` for advanced setup
- Review `FEATURES.md` for feature list

---

**🎉 You're all set! The system should now be running.**
