<?php
/**
 * Notification System for Network Fault System
 * 
 * This file provides functions for sending email notifications
 * To enable email notifications, configure SMTP settings in config/email.php
 */

function sendFaultReportNotification($report_id, $reporter_email, $reporter_name, $title) {
    // Check if email notifications are enabled
    if (!file_exists(__DIR__ . '/../config/email.php')) {
        return false; // Email not configured
    }
    
    include_once __DIR__ . '/../config/email.php';
    
    if (!EMAIL_ENABLED) {
        return false;
    }
    
    $subject = "Network Fault Report Submitted - #" . $report_id;
    $message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; text-align: center; }
            .content { background: #f9f9f9; padding: 20px; }
            .footer { text-align: center; padding: 20px; color: #666; font-size: 0.9em; }
            .btn { display: inline-block; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>Network Fault Report Submitted</h2>
            </div>
            <div class='content'>
                <p>Dear " . htmlspecialchars($reporter_name) . ",</p>
                <p>Your network fault report has been successfully submitted.</p>
                <p><strong>Report ID:</strong> #" . $report_id . "</p>
                <p><strong>Title:</strong> " . htmlspecialchars($title) . "</p>
                <p>Our network team will review your report and update you on the status.</p>
                <p>You can track your report status by logging into the system.</p>
                <p style='text-align: center;'>
                    <a href='" . getBaseUrl() . "/view_report.php?id=" . $report_id . "' class='btn'>View Report</a>
                </p>
            </div>
            <div class='footer'>
                <p>GCTU Network Support System</p>
                <p>This is an automated message. Please do not reply.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    return sendEmail($reporter_email, $subject, $message);
}

function sendStatusUpdateNotification($report_id, $reporter_email, $reporter_name, $title, $status, $notes = '') {
    if (!file_exists(__DIR__ . '/../config/email.php')) {
        return false;
    }
    
    include_once __DIR__ . '/../config/email.php';
    
    if (!EMAIL_ENABLED) {
        return false;
    }
    
    $statusLabels = [
        'pending' => 'Pending',
        'in_progress' => 'In Progress',
        'resolved' => 'Resolved',
        'closed' => 'Closed'
    ];
    
    $statusLabel = isset($statusLabels[$status]) ? $statusLabels[$status] : ucfirst($status);
    
    $subject = "Network Fault Report Update - #" . $report_id . " - " . $statusLabel;
    $message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; text-align: center; }
            .content { background: #f9f9f9; padding: 20px; }
            .status-badge { display: inline-block; padding: 5px 15px; border-radius: 20px; font-weight: bold; }
            .status-pending { background: #fff3cd; color: #856404; }
            .status-in_progress { background: #cce5ff; color: #004085; }
            .status-resolved { background: #d4edda; color: #155724; }
            .status-closed { background: #d1ecf1; color: #0c5460; }
            .footer { text-align: center; padding: 20px; color: #666; font-size: 0.9em; }
            .btn { display: inline-block; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>Report Status Updated</h2>
            </div>
            <div class='content'>
                <p>Dear " . htmlspecialchars($reporter_name) . ",</p>
                <p>Your network fault report status has been updated.</p>
                <p><strong>Report ID:</strong> #" . $report_id . "</p>
                <p><strong>Title:</strong> " . htmlspecialchars($title) . "</p>
                <p><strong>New Status:</strong> <span class='status-badge status-" . $status . "'>" . $statusLabel . "</span></p>
                " . ($notes ? "<p><strong>Notes:</strong><br>" . nl2br(htmlspecialchars($notes)) . "</p>" : "") . "
                <p style='text-align: center;'>
                    <a href='" . getBaseUrl() . "/view_report.php?id=" . $report_id . "' class='btn'>View Report</a>
                </p>
            </div>
            <div class='footer'>
                <p>GCTU Network Support System</p>
                <p>This is an automated message. Please do not reply.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    return sendEmail($reporter_email, $subject, $message);
}

function sendEmail($to, $subject, $message) {
    include_once __DIR__ . '/../config/email.php';
    
    if (!EMAIL_ENABLED) {
        return false;
    }
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: " . EMAIL_FROM_NAME . " <" . EMAIL_FROM . ">" . "\r\n";
    
    return mail($to, $subject, $message, $headers);
}

function getBaseUrl() {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'];
    $script = dirname($_SERVER['SCRIPT_NAME']);
    return $protocol . $host . $script;
}
?>
