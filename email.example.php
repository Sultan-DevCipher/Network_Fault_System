<?php
/**
 * Email Configuration for Network Fault System
 * 
 * To enable email notifications:
 * 1. Set EMAIL_ENABLED to true
 * 2. Configure SMTP settings (if using SMTP)
 * 3. For basic PHP mail(), ensure your server is configured properly
 * 
 * For production, consider using PHPMailer or similar library
 */

// Enable/disable email notifications
define('EMAIL_ENABLED', false); // Set to true to enable email notifications

// Email settings
define('EMAIL_FROM', 'noreply@gctu.edu.gh');
define('EMAIL_FROM_NAME', 'GCTU Network Support System');

// SMTP Settings (if using SMTP)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', '');
define('SMTP_PASSWORD', '');
define('SMTP_ENCRYPTION', 'tls'); // 'tls' or 'ssl'

// SMS Settings (optional - for future implementation)
define('SMS_ENABLED', false);
define('SMS_API_KEY', '');
define('SMS_API_URL', '');
?>
