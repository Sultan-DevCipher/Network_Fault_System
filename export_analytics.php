<?php
include_once '../config/database.php';
include_once '../includes/auth.php';

requireAdmin();

$database = new Database();
$db = $database->getConnection();

$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-30 days'));
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

// Get analytics data
$stats_query = "SELECT 
                COUNT(*) as total_reports,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress,
                SUM(CASE WHEN status = 'resolved' THEN 1 ELSE 0 END) as resolved,
                SUM(CASE WHEN status = 'closed' THEN 1 ELSE 0 END) as closed,
                SUM(CASE WHEN severity = 'critical' THEN 1 ELSE 0 END) as critical,
                SUM(CASE WHEN severity = 'high' THEN 1 ELSE 0 END) as high,
                SUM(CASE WHEN severity = 'medium' THEN 1 ELSE 0 END) as medium,
                SUM(CASE WHEN severity = 'low' THEN 1 ELSE 0 END) as low,
                AVG(TIMESTAMPDIFF(HOUR, reported_at, COALESCE(resolved_at, NOW()))) as avg_resolution_hours
                FROM fault_reports
                WHERE DATE(reported_at) BETWEEN :start_date AND :end_date";
$stats_stmt = $db->prepare($stats_query);
$stats_stmt->bindParam(':start_date', $start_date);
$stats_stmt->bindParam(':end_date', $end_date);
$stats_stmt->execute();
$stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);

// Reports by category
$cat_stats_query = "SELECT fc.category_name, COUNT(*) as count,
                    SUM(CASE WHEN fr.status = 'resolved' THEN 1 ELSE 0 END) as resolved_count
                    FROM fault_reports fr
                    LEFT JOIN fault_categories fc ON fr.category_id = fc.category_id
                    WHERE DATE(fr.reported_at) BETWEEN :start_date AND :end_date
                    GROUP BY fc.category_id
                    ORDER BY count DESC";
$cat_stats_stmt = $db->prepare($cat_stats_query);
$cat_stats_stmt->bindParam(':start_date', $start_date);
$cat_stats_stmt->bindParam(':end_date', $end_date);
$cat_stats_stmt->execute();
$category_stats = $cat_stats_stmt->fetchAll(PDO::FETCH_ASSOC);

// Set headers for CSV download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="analytics_report_' . date('Y-m-d') . '.csv"');

// Create output stream
$output = fopen('php://output', 'w');

// Add BOM for UTF-8
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Add summary section
fputcsv($output, ['Network Fault System - Analytics Report']);
fputcsv($output, ['Date Range: ' . $start_date . ' to ' . $end_date]);
fputcsv($output, ['Generated: ' . date('Y-m-d H:i:s')]);
fputcsv($output, []);

// Overall statistics
fputcsv($output, ['Overall Statistics']);
fputcsv($output, ['Metric', 'Value']);
fputcsv($output, ['Total Reports', $stats['total_reports']]);
fputcsv($output, ['Pending', $stats['pending']]);
fputcsv($output, ['In Progress', $stats['in_progress']]);
fputcsv($output, ['Resolved', $stats['resolved']]);
fputcsv($output, ['Closed', $stats['closed']]);
fputcsv($output, ['Critical Issues', $stats['critical']]);
fputcsv($output, ['High Priority', $stats['high']]);
fputcsv($output, ['Medium Priority', $stats['medium']]);
fputcsv($output, ['Low Priority', $stats['low']]);
fputcsv($output, ['Average Resolution Time (hours)', round($stats['avg_resolution_hours'], 2)]);
fputcsv($output, []);

// Category statistics
fputcsv($output, ['Reports by Category']);
fputcsv($output, ['Category', 'Total Reports', 'Resolved']);
foreach ($category_stats as $cat) {
    fputcsv($output, [
        $cat['category_name'],
        $cat['count'],
        $cat['resolved_count']
    ]);
}

fclose($output);
exit();
?>
