# Network Fault Reporting System

A comprehensive web-based system for reporting and managing network faults at GCTU (Ghana Communication Technology University).

## Features

- **User Authentication**: Secure login system for students, staff, and administrators
- **Fault Reporting**: Easy-to-use online form for reporting network issues
- **Fault Categorization**: Categories include Wi-Fi, LAN, Server, and Internet Outage
- **Status Tracking**: Track faults through pending, in progress, resolved, and closed statuses
- **Priority Management**: Severity levels (low, medium, high, critical) for prioritization
- **Admin Dashboard**: Comprehensive dashboard for network staff management
- **Analytics & Reports**: Generate reports and analytics for management review
- **Email Notifications**: Optional email notifications for status updates (configurable)
- **Export Functionality**: Export reports to CSV format

## Technologies Used

- **Frontend**: HTML5, CSS3, JavaScript
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Server**: Apache (XAMPP/WAMP/LAMP)

## Getting Started with GitHub

If you want to upload this project to GitHub, see the detailed guide in `GITHUB_UPLOAD_GUIDE.md`.

**Quick Start:**
1. Install Git from https://git-scm.com/download/win
2. Create a GitHub account at https://github.com
3. Follow the step-by-step instructions in `GITHUB_UPLOAD_GUIDE.md`

**Important:** The `.gitignore` file ensures sensitive configuration files are not uploaded to GitHub. Only example files are included in the repository.

## Installation

### Prerequisites

- XAMPP/WAMP/LAMP installed
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache Web Server

### Setup Steps

1. **Clone or Download the Project**
   ```bash
   git clone <repository-url>
   # or download and extract the ZIP file
   ```

2. **Place Files in Web Server Directory**
   - For XAMPP: Copy to `C:\xampp\htdocs\network-fault-system\`
   - For WAMP: Copy to `C:\wamp64\www\network-fault-system\`
   - For LAMP: Copy to `/var/www/html/network-fault-system/`

3. **Create Database**
   - Open phpMyAdmin (usually at `http://localhost/phpmyadmin`)
   - Import the SQL file: `database/setup.sql`
   - Or manually run the SQL commands from `database/setup.sql`

4. **Configure Database Connection**
   - Copy `config/database.example.php` to `config/database.php`
   - Edit `config/database.php`
   - Update database credentials if needed:
     ```php
     private $host = "localhost";
     private $db_name = "network_fault_system";
     private $username = "root";
     private $password = ""; // Your MySQL password
     ```

5. **Configure Email Notifications (Optional)**
   - Copy `config/email.example.php` to `config/email.php`
   - Edit `config/email.php`
   - Set `EMAIL_ENABLED` to `true` to enable notifications
   - Configure SMTP settings if using SMTP
   - For basic PHP mail(), ensure your server is configured

6. **Access the Application**
   - Open browser and navigate to: `http://localhost/network-fault-system/`
   - Default admin credentials:
     - Username: `admin`
     - Password: `password` (⚠️ Change this immediately!)
     
   **Note**: The hash in the SQL file corresponds to password "password". For security, change it after first login.

## Default Login Credentials

### Administrator
- Username: `admin`
- Password: `password` (⚠️ Change this in production!)

### Sample Users
The database includes sample users:
- Student: `john_doe` / `password`
- Staff: `jane_staff` / `password`

**Note**: All sample passwords are `password`. Change them immediately in production!

## File Structure

```
network-fault-system/
├── admin/                  # Admin panel pages
│   ├── dashboard.php       # Admin dashboard
│   ├── reports.php         # All reports management
│   ├── users.php           # User management
│   ├── analytics.php       # Analytics and statistics
│   ├── view_report.php     # View/edit individual report
│   ├── export_reports.php  # Export reports to CSV
│   └── export_analytics.php # Export analytics to CSV
├── assets/                  # Static assets
│   ├── css/               # Stylesheets
│   │   ├── style.css      # Main stylesheet
│   │   └── admin.css      # Admin panel styles
│   ├── js/                # JavaScript files
│   │   ├── main.js        # Main JavaScript
│   │   ├── report-form.js # Report form validation
│   │   └── admin-dashboard.js # Admin dashboard JS
│   └── images/            # Image files
├── config/                 # Configuration files
│   ├── database.php       # Database connection (create from example)
│   ├── database.example.php # Database connection template
│   ├── email.php          # Email configuration (create from example)
│   └── email.example.php  # Email configuration template
├── database/               # Database files
│   └── setup.sql          # Database schema and sample data
├── includes/               # PHP includes
│   ├── auth.php           # Authentication functions
│   └── notifications.php  # Email notification functions
├── index.php              # Landing page
├── login.php              # Login page
├── register.php           # Registration page
├── logout.php             # Logout handler
├── dashboard.php          # User dashboard
├── report_fault.php       # Report fault form
├── view_report.php        # View individual report
├── my_reports.php         # User's reports list
└── README.md              # This file
```

## Usage Guide

### For Users (Students/Staff)

1. **Registration**
   - Click "Register" on the homepage
   - Fill in your details (Full Name, Username, Email, Phone, User Type)
   - Choose a secure password
   - Submit the form

2. **Login**
   - Use your username and password to login
   - You'll be redirected to your dashboard

3. **Report a Fault**
   - Click "Report New Fault" on your dashboard
   - Fill in the form:
     - Title: Brief description of the issue
     - Category: Wi-Fi, LAN, Server, or Internet Outage
     - Severity: Low, Medium, High, or Critical
     - Location: Where the issue is occurring
     - Description: Detailed information about the problem
   - Submit the report

4. **Track Your Reports**
   - View all your reports on "My Reports" page
   - Filter by status or severity
   - Click "View" to see detailed information
   - Check status updates and resolution notes

### For Administrators

1. **Admin Dashboard**
   - Access admin panel from user dashboard or directly at `admin/dashboard.php`
   - View overall statistics:
     - Total reports
     - Pending, In Progress, Resolved counts
     - Critical issues
     - Today's reports

2. **Manage Reports**
   - View all reports in "All Reports" section
   - Filter by status, severity, or category
   - Update report status (Pending → In Progress → Resolved → Closed)
   - Assign reports to network staff members
   - Add resolution notes

3. **User Management**
   - View all registered users
   - Activate/deactivate user accounts
   - View user statistics (total reports, pending reports)

4. **Analytics**
   - View detailed analytics and statistics
   - Filter by date range
   - See reports by category and severity
   - View top reporters
   - Export analytics to CSV

5. **Export Reports**
   - Export filtered reports to CSV format
   - Export analytics reports for management review

## Security Features

- Password hashing using PHP `password_hash()` function
- SQL injection prevention using PDO prepared statements
- Session-based authentication
- Access control based on user types
- Input validation and sanitization

## Email Notifications

The system includes an optional email notification system:

1. **Enable Notifications**
   - Edit `config/email.php`
   - Set `EMAIL_ENABLED = true`
   - Configure email settings

2. **Notification Types**
   - Report submission confirmation
   - Status update notifications
   - Resolution notifications

3. **Configuration Options**
   - Basic PHP mail() function
   - SMTP support (configure in `config/email.php`)

## Database Schema

### Tables

1. **users**: User accounts (students, staff, administrators)
2. **fault_categories**: Network fault categories
3. **fault_reports**: Fault reports with status tracking

### Key Fields

- **fault_reports.status**: pending, in_progress, resolved, closed
- **fault_reports.severity**: low, medium, high, critical
- **users.user_type**: student, staff, admin

## Troubleshooting

### Database Connection Error
- Check database credentials in `config/database.php`
- Ensure MySQL service is running
- Verify database name exists

### CSS/JS Not Loading
- Check file paths (should be `assets/` not `assests/`)
- Clear browser cache
- Check Apache error logs

### Email Not Sending
- Verify `EMAIL_ENABLED` is set to `true` in `config/email.php`
- Check server mail configuration
- For SMTP, verify credentials

### Session Issues
- Ensure `session_start()` is called
- Check PHP session configuration
- Clear browser cookies

## Future Enhancements

- SMS notifications integration
- Mobile app support
- Real-time notifications using WebSockets
- Advanced analytics with charts
- File attachments for reports
- Comments/updates on reports
- Automated ticket assignment
- SLA tracking

## Support

For issues or questions:
- Check the troubleshooting section
- Review PHP and Apache error logs
- Contact the development team

## License

This project is developed for GCTU Network Support Department.

## Version

Current Version: 1.0.0

---

**Note**: This is a production-ready system. Ensure you:
- Change default passwords
- Configure email settings properly
- Set up proper backup procedures
- Review and update security settings
- Test thoroughly before deployment
