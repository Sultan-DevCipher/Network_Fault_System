<?php
include_once '../config/database.php';
include_once '../includes/auth.php';

requireAdmin();

$database = new Database();
$db = $database->getConnection();

// Get date range
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-30 days'));
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

// Overall statistics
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

// Reports by day (last 30 days)
$daily_query = "SELECT DATE(reported_at) as report_date, COUNT(*) as count
                FROM fault_reports
                WHERE DATE(reported_at) BETWEEN :start_date AND :end_date
                GROUP BY DATE(reported_at)
                ORDER BY report_date ASC";
$daily_stmt = $db->prepare($daily_query);
$daily_stmt->bindParam(':start_date', $start_date);
$daily_stmt->bindParam(':end_date', $end_date);
$daily_stmt->execute();
$daily_stats = $daily_stmt->fetchAll(PDO::FETCH_ASSOC);

// Top reporters
$top_reporters_query = "SELECT u.full_name, u.email, COUNT(*) as report_count
                        FROM fault_reports fr
                        LEFT JOIN users u ON fr.user_id = u.user_id
                        WHERE DATE(fr.reported_at) BETWEEN :start_date AND :end_date
                        GROUP BY u.user_id
                        ORDER BY report_count DESC
                        LIMIT 10";
$top_reporters_stmt = $db->prepare($top_reporters_query);
$top_reporters_stmt->bindParam(':start_date', $start_date);
$top_reporters_stmt->bindParam(':end_date', $end_date);
$top_reporters_stmt->execute();
$top_reporters = $top_reporters_stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics - Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <h1 class="nav-logo">GCTU Network Admin</h1>
                <div class="nav-menu">
                    <a href="dashboard.php" class="nav-link">Dashboard</a>
                    <a href="reports.php" class="nav-link">All Reports</a>
                    <a href="users.php" class="nav-link">Users</a>
                    <a href="analytics.php" class="nav-link active">Analytics</a>
                    <a href="../logout.php" class="nav-link">Logout</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="admin-analytics">
        <div class="container">
            <h1>Analytics & Reports</h1>

            <div class="date-filter">
                <form method="GET" class="filter-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="start_date">Start Date:</label>
                            <input type="date" id="start_date" name="start_date" value="<?php echo $start_date; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="end_date">End Date:</label>
                            <input type="date" id="end_date" name="end_date" value="<?php echo $end_date; ?>" required>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Filter</button>
                            <a href="export_analytics.php?<?php echo http_build_query($_GET); ?>" class="btn btn-success">Export Report</a>
                        </div>
                    </div>
                </form>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Reports</h3>
                    <p class="stat-number"><?php echo $stats['total_reports']; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Pending</h3>
                    <p class="stat-number pending"><?php echo $stats['pending']; ?></p>
                </div>
                <div class="stat-card">
                    <h3>In Progress</h3>
                    <p class="stat-number in-progress"><?php echo $stats['in_progress']; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Resolved</h3>
                    <p class="stat-number resolved"><?php echo $stats['resolved']; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Critical Issues</h3>
                    <p class="stat-number critical"><?php echo $stats['critical']; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Avg Resolution Time</h3>
                    <p class="stat-number"><?php echo round($stats['avg_resolution_hours'], 1); ?> hrs</p>
                </div>
            </div>

            <div class="analytics-grid">
                <div class="analytics-card">
                    <h2>Reports by Category</h2>
                    <div class="category-chart">
                        <?php foreach ($category_stats as $cat): ?>
                        <div class="category-item">
                            <span class="category-name"><?php echo htmlspecialchars($cat['category_name']); ?></span>
                            <span class="category-count"><?php echo $cat['count']; ?> (<?php echo $cat['resolved_count']; ?> resolved)</span>
                            <div class="category-bar">
                                <div class="category-fill" style="width: <?php echo ($cat['count'] / max($stats['total_reports'], 1)) * 100; ?>%"></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="analytics-card">
                    <h2>Reports by Severity</h2>
                    <div class="severity-chart">
                        <div class="severity-item">
                            <span>Critical: <?php echo $stats['critical']; ?></span>
                            <div class="severity-bar">
                                <div class="severity-fill critical" style="width: <?php echo ($stats['critical'] / max($stats['total_reports'], 1)) * 100; ?>%"></div>
                            </div>
                        </div>
                        <div class="severity-item">
                            <span>High: <?php echo $stats['high']; ?></span>
                            <div class="severity-bar">
                                <div class="severity-fill high" style="width: <?php echo ($stats['high'] / max($stats['total_reports'], 1)) * 100; ?>%"></div>
                            </div>
                        </div>
                        <div class="severity-item">
                            <span>Medium: <?php echo $stats['medium']; ?></span>
                            <div class="severity-bar">
                                <div class="severity-fill medium" style="width: <?php echo ($stats['medium'] / max($stats['total_reports'], 1)) * 100; ?>%"></div>
                            </div>
                        </div>
                        <div class="severity-item">
                            <span>Low: <?php echo $stats['low']; ?></span>
                            <div class="severity-bar">
                                <div class="severity-fill low" style="width: <?php echo ($stats['low'] / max($stats['total_reports'], 1)) * 100; ?>%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="analytics-card">
                <h2>Top Reporters</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Reports</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($top_reporters as $index => $reporter): ?>
                            <tr>
                                <td>#<?php echo $index + 1; ?></td>
                                <td><?php echo htmlspecialchars($reporter['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($reporter['email']); ?></td>
                                <td><?php echo $reporter['report_count']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
