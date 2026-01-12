<?php
include_once 'config/database.php';
include_once 'includes/auth.php';

requireLogin();

$database = new Database();
$db = $database->getConnection();
$user = getUserInfo();

$report_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get report details
$query = "SELECT fr.*, fc.category_name, u.full_name as reporter_name, u.email as reporter_email,
          admin.full_name as assigned_name, admin.email as assigned_email
          FROM fault_reports fr 
          LEFT JOIN fault_categories fc ON fr.category_id = fc.category_id 
          LEFT JOIN users u ON fr.user_id = u.user_id
          LEFT JOIN users admin ON fr.assigned_to = admin.user_id
          WHERE fr.report_id = :report_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':report_id', $report_id);
$stmt->execute();

if ($stmt->rowCount() == 0) {
    header('Location: dashboard.php');
    exit();
}

$report = $stmt->fetch(PDO::FETCH_ASSOC);

// Check if user has permission to view this report
if (!isAdmin() && $report['user_id'] != $user['user_id']) {
    header('Location: dashboard.php');
    exit();
}

// Handle status update (admin only)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isAdmin()) {
    $status = $_POST['status'];
    $assigned_to = !empty($_POST['assigned_to']) ? $_POST['assigned_to'] : null;
    $resolution_notes = $_POST['resolution_notes'] ?? '';
    
    $update_query = "UPDATE fault_reports SET status = :status, assigned_to = :assigned_to, 
                    resolution_notes = :resolution_notes";
    
    if ($status == 'resolved' || $status == 'closed') {
        $update_query .= ", resolved_at = NOW()";
    } else {
        $update_query .= ", resolved_at = NULL";
    }
    
    $update_query .= " WHERE report_id = :report_id";
    
    $update_stmt = $db->prepare($update_query);
    $update_stmt->bindParam(':status', $status);
    $update_stmt->bindParam(':assigned_to', $assigned_to);
    $update_stmt->bindParam(':resolution_notes', $resolution_notes);
    $update_stmt->bindParam(':report_id', $report_id);
    
    if ($update_stmt->execute()) {
        // Send notification email to reporter
        include_once 'includes/notifications.php';
        sendStatusUpdateNotification(
            $report_id, 
            $report['reporter_email'], 
            $report['reporter_name'], 
            $report['title'], 
            $status, 
            $resolution_notes
        );
        header('Location: view_report.php?id=' . $report_id);
        exit();
    }
}

// Get admin users for assignment
$admin_query = "SELECT user_id, full_name FROM users WHERE user_type = 'admin' AND status = 'active'";
$admin_stmt = $db->prepare($admin_query);
$admin_stmt->execute();
$admins = $admin_stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Report #<?php echo $report_id; ?> - Network Fault System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <h1 class="nav-logo">GCTU Network Support</h1>
                <div class="nav-menu">
                    <a href="dashboard.php" class="nav-link">Dashboard</a>
                    <?php if (isAdmin()): ?>
                        <a href="admin/dashboard.php" class="nav-link">Admin Panel</a>
                    <?php endif; ?>
                    <a href="logout.php" class="nav-link">Logout</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="view-report">
        <div class="container">
            <div class="report-header">
                <h1>Report #<?php echo $report['report_id']; ?></h1>
                <div class="report-meta">
                    <span class="status <?php echo $report['status']; ?>">
                        <?php echo ucfirst(str_replace('_', ' ', $report['status'])); ?>
                    </span>
                    <span class="severity <?php echo $report['severity']; ?>">
                        <?php echo ucfirst($report['severity']); ?>
                    </span>
                </div>
            </div>

            <div class="report-details">
                <div class="detail-section">
                    <h2><?php echo htmlspecialchars($report['title']); ?></h2>
                    <p class="description"><?php echo nl2br(htmlspecialchars($report['description'])); ?></p>
                </div>

                <div class="detail-grid">
                    <div class="detail-item">
                        <label>Category:</label>
                        <span><?php echo htmlspecialchars($report['category_name']); ?></span>
                    </div>
                    <div class="detail-item">
                        <label>Location:</label>
                        <span><?php echo htmlspecialchars($report['location']); ?></span>
                    </div>
                    <div class="detail-item">
                        <label>Reported By:</label>
                        <span><?php echo htmlspecialchars($report['reporter_name']); ?></span>
                    </div>
                    <div class="detail-item">
                        <label>Reported On:</label>
                        <span><?php echo date('F j, Y g:i A', strtotime($report['reported_at'])); ?></span>
                    </div>
                    <?php if ($report['assigned_name']): ?>
                    <div class="detail-item">
                        <label>Assigned To:</label>
                        <span><?php echo htmlspecialchars($report['assigned_name']); ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if ($report['resolved_at']): ?>
                    <div class="detail-item">
                        <label>Resolved On:</label>
                        <span><?php echo date('F j, Y g:i A', strtotime($report['resolved_at'])); ?></span>
                    </div>
                    <?php endif; ?>
                </div>

                <?php if ($report['resolution_notes']): ?>
                <div class="detail-section">
                    <h3>Resolution Notes</h3>
                    <p><?php echo nl2br(htmlspecialchars($report['resolution_notes'])); ?></p>
                </div>
                <?php endif; ?>

                <?php if (isAdmin()): ?>
                <div class="admin-actions">
                    <h3>Admin Actions</h3>
                    <form method="POST" class="update-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="status">Status:</label>
                                <select id="status" name="status" required>
                                    <option value="pending" <?php echo $report['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="in_progress" <?php echo $report['status'] == 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                                    <option value="resolved" <?php echo $report['status'] == 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                                    <option value="closed" <?php echo $report['status'] == 'closed' ? 'selected' : ''; ?>>Closed</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="assigned_to">Assign To:</label>
                                <select id="assigned_to" name="assigned_to">
                                    <option value="">Unassigned</option>
                                    <?php foreach ($admins as $admin): ?>
                                        <option value="<?php echo $admin['user_id']; ?>" 
                                                <?php echo $report['assigned_to'] == $admin['user_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($admin['full_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="resolution_notes">Resolution Notes:</label>
                            <textarea id="resolution_notes" name="resolution_notes" rows="4"><?php echo htmlspecialchars($report['resolution_notes']); ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Report</button>
                    </form>
                </div>
                <?php endif; ?>
            </div>

            <div class="report-actions">
                <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                <?php if (isAdmin()): ?>
                    <a href="admin/reports.php" class="btn btn-secondary">All Reports</a>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>
