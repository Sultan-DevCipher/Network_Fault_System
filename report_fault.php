<?php
include_once 'config/database.php';
include_once 'includes/auth.php';

requireLogin();

$database = new Database();
$db = $database->getConnection();
$user = getUserInfo();

// Get fault categories
$cat_query = "SELECT * FROM fault_categories ORDER BY category_name";
$cat_stmt = $db->prepare($cat_query);
$cat_stmt->execute();
$categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $category_id = $_POST['category_id'];
    $severity = $_POST['severity'];
    
    $query = "INSERT INTO fault_reports (user_id, category_id, title, description, location, severity) 
              VALUES (:user_id, :category_id, :title, :description, :location, :severity)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $user['user_id']);
    $stmt->bindParam(':category_id', $category_id);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':location', $location);
    $stmt->bindParam(':severity', $severity);
    
    if ($stmt->execute()) {
        $success = "Fault reported successfully!";
        $report_id = $db->lastInsertId();
        
        // Send notification email (optional)
        include_once 'includes/notifications.php';
        sendFaultReportNotification($report_id, $user['email'], $user['full_name'], $title);
    } else {
        $error = "Error reporting fault. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Fault - Network Fault System</title>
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

    <main class="report-form">
        <div class="container">
            <h1>Report Network Fault</h1>
            
            <?php if (isset($success)): ?>
                <div class="success-message">
                    <?php echo $success; ?>
                    <p><a href="view_report.php?id=<?php echo $report_id; ?>">View Report #<?php echo $report_id; ?></a></p>
                </div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" class="fault-form">
                <div class="form-group">
                    <label for="title">Fault Title*</label>
                    <input type="text" id="title" name="title" required maxlength="200">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="category_id">Category*</label>
                        <select id="category_id" name="category_id" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['category_id']; ?>">
                                    <?php echo htmlspecialchars($category['category_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="severity">Severity*</label>
                        <select id="severity" name="severity" required>
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                            <option value="critical">Critical</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="location">Location*</label>
                    <input type="text" id="location" name="location" required maxlength="100" 
                           placeholder="e.g., Library, Computer Lab 1, Admin Block">
                </div>

                <div class="form-group">
                    <label for="description">Description*</label>
                    <textarea id="description" name="description" rows="6" required 
                              placeholder="Please provide detailed information about the network issue..."></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Submit Report</button>
                    <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </main>

    <script src="assets/js/report-form.js"></script>
</body>
</html>
