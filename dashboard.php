<?php
include_once 'config/database.php';
include_once 'includes/auth.php';

requireLogin();

$database = new Database();
$db = $database->getConnection();
$user = getUserInfo();

// Get user's fault reports
$query = "SELECT fr.*, fc.category_name, u.full_name as assigned_name 
          FROM fault_reports fr 
          LEFT JOIN fault_categories fc ON fr.category_id = fc.category_id 
          LEFT JOIN users u ON fr.assigned_to = u.user_id 
          WHERE fr.user_id = :user_id 
          ORDER BY fr.reported_at DESC";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $user['user_id']);
$stmt->execute();
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get statistics
$stats_query = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress,
                SUM(CASE WHEN status = 'resolved' THEN 1 ELSE 0 END) as resolved
                FROM fault_reports WHERE user_id = :user_id";
$stats_stmt = $db->prepare($stats_query);
$stats_stmt->bindParam(':user_id', $user['user_id']);
$stats_stmt->execute();
$stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Network Fault System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <h1 class="nav-logo">GCTU Network Support</h1>
                <div class="nav-menu">
                    <span>Welcome, <?php echo htmlspecialchars($user['full_name']); ?></span>
                    <?php if (isAdmin()): ?>
                        <a href="admin/dashboard.php" class="nav-link">Admin Panel</a>
                    <?php endif; ?>
                    <a href="logout.php" class="nav-link">Logout</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="dashboard">
        <div class="container">
            <h1>Dashboard</h1>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Reports</h3>
                    <p class="stat-number"><?php echo $stats['total']; ?></p>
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
            </div>

            <div class="actions">
                <a href="report_fault.php" class="btn btn-primary">Report New Fault</a>
                <a href="my_reports.php" class="btn btn-secondary">View All Reports</a>
            </div>

            <div class="recent-reports">
                <h2>Recent Reports</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Report ID</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Severity</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($reports, 0, 5) as $report): ?>
                            <tr>
                                <td>#<?php echo $report['report_id']; ?></td>
                                <td><?php echo htmlspecialchars($report['title']); ?></td>
                                <td><?php echo htmlspecialchars($report['category_name']); ?></td>
                                <td>
                                    <span class="severity <?php echo $report['severity']; ?>">
                                        <?php echo ucfirst($report['severity']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="status <?php echo $report['status']; ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $report['status'])); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M j, Y', strtotime($report['reported_at'])); ?></td>
                                <td>
                                    <a href="view_report.php?id=<?php echo $report['report_id']; ?>" class="btn btn-small">View</a>
                                </td>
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
