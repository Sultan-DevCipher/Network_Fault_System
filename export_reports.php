<?php
include_once '../config/database.php';
include_once '../includes/auth.php';

requireAdmin();

$database = new Database();
$db = $database->getConnection();

// Get filter parameters
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$severity_filter = isset($_GET['severity']) ? $_GET['severity'] : '';
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';

// Build query
$query = "SELECT fr.report_id, fr.title, fr.description, fr.location, fr.severity, fr.status,
          fr.reported_at, fr.resolved_at, fr.resolution_notes,
          fc.category_name, u.full_name as reporter_name, u.email as reporter_email,
          admin.full_name as assigned_name
          FROM fault_reports fr 
          LEFT JOIN fault_categories fc ON fr.category_id = fc.category_id 
          LEFT JOIN users u ON fr.user_id = u.user_id
          LEFT JOIN users admin ON fr.assigned_to = admin.user_id
          WHERE 1=1";
$params = [];

if ($status_filter) {
    $query .= " AND fr.status = :status";
    $params[':status'] = $status_filter;
}

if ($severity_filter) {
    $query .= " AND fr.severity = :severity";
    $params[':severity'] = $severity_filter;
}

if ($category_filter) {
    $query .= " AND fr.category_id = :category";
    $params[':category'] = $category_filter;
}

$query .= " ORDER BY fr.reported_at DESC";

$stmt = $db->prepare($query);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->execute();
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Set headers for CSV download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="fault_reports_' . date('Y-m-d') . '.csv"');

// Create output stream
$output = fopen('php://output', 'w');

// Add BOM for UTF-8
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Add CSV headers
fputcsv($output, [
    'Report ID',
    'Title',
    'Category',
    'Severity',
    'Status',
    'Location',
    'Reporter Name',
    'Reporter Email',
    'Assigned To',
    'Reported Date',
    'Resolved Date',
    'Description',
    'Resolution Notes'
]);

// Add data rows
foreach ($reports as $report) {
    fputcsv($output, [
        $report['report_id'],
        $report['title'],
        $report['category_name'],
        $report['severity'],
        $report['status'],
        $report['location'],
        $report['reporter_name'],
        $report['reporter_email'],
        $report['assigned_name'] ?? 'Unassigned',
        $report['reported_at'],
        $report['resolved_at'] ?? 'Not resolved',
        $report['description'],
        $report['resolution_notes'] ?? ''
    ]);
}

fclose($output);
exit();
?>
