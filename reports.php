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
$query = "SELECT fr.*, fc.category_name, u.full_name as reporter_name, u.email as reporter_email,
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

// Get categories for filter
$cat_query = "SELECT * FROM fault_categories ORDER BY category_name";
$cat_stmt = $db->prepare($cat_query);
$cat_stmt->execute();
$categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Reports - Admin Panel</title>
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
                    <a href="reports.php" class="nav-link active">All Reports</a>
                    <a href="users.php" class="nav-link">Users</a>
                    <a href="analytics.php" class="nav-link">Analytics</a>
                    <a href="../dashboard.php" class="nav-link">User View</a>
                    <a href="../logout.php" class="nav-link">Logout</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="admin-reports">
        <div class="container">
            <h1>All Fault Reports</h1>

            <div class="filters">
                <form method="GET" class="filter-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="status">Status:</label>
                            <select id="status" name="status">
                                <option value="">All Statuses</option>
                                <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="in_progress" <?php echo $status_filter == 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                                <option value="resolved" <?php echo $status_filter == 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                                <option value="closed" <?php echo $status_filter == 'closed' ? 'selected' : ''; ?>>Closed</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="severity">Severity:</label>
                            <select id="severity" name="severity">
                                <option value="">All Severities</option>
                                <option value="low" <?php echo $severity_filter == 'low' ? 'selected' : ''; ?>>Low</option>
                                <option value="medium" <?php echo $severity_filter == 'medium' ? 'selected' : ''; ?>>Medium</option>
                                <option value="high" <?php echo $severity_filter == 'high' ? 'selected' : ''; ?>>High</option>
                                <option value="critical" <?php echo $severity_filter == 'critical' ? 'selected' : ''; ?>>Critical</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="category">Category:</label>
                            <select id="category" name="category">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['category_id']; ?>" 
                                            <?php echo $category_filter == $cat['category_id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['category_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Filter</button>
                            <a href="reports.php" class="btn btn-secondary">Clear</a>
                            <a href="export_reports.php?<?php echo http_build_query($_GET); ?>" class="btn btn-success">Export CSV</a>
                        </div>
                    </div>
                </form>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Reporter</th>
                            <th>Category</th>
                            <th>Severity</th>
                            <th>Status</th>
                            <th>Assigned To</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($reports) > 0): ?>
                            <?php foreach ($reports as $report): ?>
                            <tr>
                                <td>#<?php echo $report['report_id']; ?></td>
                                <td><?php echo htmlspecialchars(substr($report['title'], 0, 40)); ?><?php echo strlen($report['title']) > 40 ? '...' : ''; ?></td>
                                <td><?php echo htmlspecialchars($report['reporter_name']); ?></td>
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
                                <td><?php echo $report['assigned_name'] ? htmlspecialchars($report['assigned_name']) : 'Unassigned'; ?></td>
                                <td><?php echo date('M j, Y', strtotime($report['reported_at'])); ?></td>
                                <td>
                                    <a href="view_report.php?id=<?php echo $report['report_id']; ?>" class="btn btn-small">View</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="no-data">No reports found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
