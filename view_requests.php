<?php
// view_requests.php - Admin page to view all demo requests

require_once 'config.php';

// Simple authentication (you should improve this!)
session_start();
$admin_password = 'mirilax2024'; // Change this!

if (!isset($_SESSION['admin_logged_in'])) {
    if (isset($_POST['password']) && $_POST['password'] === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
    } else {
        // Show login form
        echo '<!DOCTYPE html>
        <html>
        <head>
            <title>Admin Login - Mirilax</title>
            <style>
                body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; background: #f6f8fb; }
                .login-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
                input { padding: 10px; margin: 10px 0; width: 250px; border: 1px solid #ddd; border-radius: 5px; }
                button { padding: 10px 20px; background: #2563eb; color: white; border: none; border-radius: 5px; cursor: pointer; width: 100%; }
                button:hover { background: #1d4ed8; }
            </style>
        </head>
        <body>
            <div class="login-box">
                <h2>Admin Login</h2>
                <form method="post">
                    <input type="password" name="password" placeholder="Enter password" required>
                    <button type="submit">Login</button>
                </form>
            </div>
        </body>
        </html>';
        exit();
    }
}

// Handle status updates
if (isset($_POST['update_status'])) {
    $conn = getDBConnection();
    $id = intval($_POST['request_id']);
    $status = $_POST['status'];
    
    $stmt = $conn->prepare("UPDATE demo_requests SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Get filter
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';

$conn = getDBConnection();

// Build query based on filter
$sql = "SELECT * FROM demo_requests";
if ($status_filter !== 'all') {
    $sql .= " WHERE status = '$status_filter'";
}
$sql .= " ORDER BY created_at DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo Requests - Mirilax Admin</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f6f8fb; padding: 20px; }
        .container { max-width: 1400px; margin: 0 auto; }
        header { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; }
        h1 { color: #2563eb; }
        .logout { padding: 8px 16px; background: #ef4444; color: white; text-decoration: none; border-radius: 5px; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 20px; }
        .stat-card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .stat-card h3 { color: #6b7280; font-size: 14px; margin-bottom: 8px; }
        .stat-card .number { font-size: 32px; font-weight: bold; color: #2563eb; }
        .filters { background: white; padding: 15px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .filters a { display: inline-block; padding: 8px 16px; margin-right: 10px; text-decoration: none; border-radius: 5px; background: #e5e7eb; color: #374151; }
        .filters a.active { background: #2563eb; color: white; }
        table { width: 100%; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        thead { background: #2563eb; color: white; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #e5e7eb; }
        tbody tr:hover { background: #f9fafb; }
        .status { padding: 5px 10px; border-radius: 5px; font-size: 12px; font-weight: bold; display: inline-block; }
        .status-new { background: #dbeafe; color: #1e40af; }
        .status-contacted { background: #fef3c7; color: #92400e; }
        .status-scheduled { background: #d1fae5; color: #065f46; }
        .status-completed { background: #e0e7ff; color: #3730a3; }
        .status-cancelled { background: #fee2e2; color: #991b1b; }
        .actions select { padding: 5px; border-radius: 5px; border: 1px solid #d1d5db; }
        .actions button { padding: 5px 10px; background: #2563eb; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 5px; }
        .no-data { text-align: center; padding: 40px; color: #6b7280; }
        .detail-btn { padding: 5px 10px; background: #10b981; color: white; text-decoration: none; border-radius: 5px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>📊 Demo Requests Dashboard</h1>
            <div>
                <a href="export_requests.php?status=<?= $status_filter ?>" class="btn" style="background:#10b981; margin-right:10px; padding:8px 16px; text-decoration:none; border-radius:5px; color:white;">📥 Export CSV</a>
                <a href="?logout=1" class="logout">Logout</a>
            </div>
        </header>

        <?php
        // Get statistics
        $stats = [
            'total' => $conn->query("SELECT COUNT(*) as count FROM demo_requests")->fetch_assoc()['count'],
            'new' => $conn->query("SELECT COUNT(*) as count FROM demo_requests WHERE status='new'")->fetch_assoc()['count'],
            'contacted' => $conn->query("SELECT COUNT(*) as count FROM demo_requests WHERE status='contacted'")->fetch_assoc()['count'],
            'scheduled' => $conn->query("SELECT COUNT(*) as count FROM demo_requests WHERE status='scheduled'")->fetch_assoc()['count']
        ];
        ?>

        <div class="stats">
            <div class="stat-card">
                <h3>TOTAL REQUESTS</h3>
                <div class="number"><?= $stats['total'] ?></div>
            </div>
            <div class="stat-card">
                <h3>NEW</h3>
                <div class="number"><?= $stats['new'] ?></div>
            </div>
            <div class="stat-card">
                <h3>CONTACTED</h3>
                <div class="number"><?= $stats['contacted'] ?></div>
            </div>
            <div class="stat-card">
                <h3>SCHEDULED</h3>
                <div class="number"><?= $stats['scheduled'] ?></div>
            </div>
        </div>

        <div class="filters">
            <a href="?status=all" class="<?= $status_filter === 'all' ? 'active' : '' ?>">All</a>
            <a href="?status=new" class="<?= $status_filter === 'new' ? 'active' : '' ?>">New</a>
            <a href="?status=contacted" class="<?= $status_filter === 'contacted' ? 'active' : '' ?>">Contacted</a>
            <a href="?status=scheduled" class="<?= $status_filter === 'scheduled' ? 'active' : '' ?>">Scheduled</a>
            <a href="?status=completed" class="<?= $status_filter === 'completed' ? 'active' : '' ?>">Completed</a>
            <a href="?status=cancelled" class="<?= $status_filter === 'cancelled' ? 'active' : '' ?>">Cancelled</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Institution</th>
                    <th>Location</th>
                    <th>Interest</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>#<?= $row['id'] ?></td>
                        <td><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                        <td><strong><?= htmlspecialchars($row['name']) ?></strong><br><small><?= htmlspecialchars($row['role']) ?></small></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['phone']) ?></td>
                        <td><?= htmlspecialchars($row['institution']) ?></td>
                        <td><?= htmlspecialchars($row['location']) ?></td>
                        <td><?= htmlspecialchars($row['interest']) ?></td>
                        <td><span class="status status-<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
                        <td class="actions">
                            <form method="post" style="display: inline;">
                                <input type="hidden" name="request_id" value="<?= $row['id'] ?>">
                                <select name="status">
                                    <option value="new" <?= $row['status'] === 'new' ? 'selected' : '' ?>>New</option>
                                    <option value="contacted" <?= $row['status'] === 'contacted' ? 'selected' : '' ?>>Contacted</option>
                                    <option value="scheduled" <?= $row['status'] === 'scheduled' ? 'selected' : '' ?>>Scheduled</option>
                                    <option value="completed" <?= $row['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                                    <option value="cancelled" <?= $row['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                </select>
                                <button type="submit" name="update_status">Update</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10" class="no-data">No demo requests found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
<?php $conn->close(); ?>