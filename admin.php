<?php
// ============================================================================
// FILE: admin.php - Admin Panel (Target for Privilege Escalation)
// ============================================================================
session_start();
include 'db/config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Check admin privileges
$is_admin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'];
$user_id = $_SESSION['user_id'];

// Verify admin status from database
$admin_check = "SELECT is_admin FROM users WHERE user_id = '$user_id'";
$admin_result = mysqli_query($connection, $admin_check);
$admin_data = mysqli_fetch_assoc($admin_result);

if (!$admin_data || !$admin_data['is_admin']) {
    $access_denied = true;
} else {
    $access_denied = false;
}

// Get system statistics
if (!$access_denied) {
    $stats = array();

    // Total users
    $users_result = mysqli_query($connection, "SELECT COUNT(*) as count FROM users");
    $stats['users'] = mysqli_fetch_assoc($users_result)['count'];

    // Total products
    $products_result = mysqli_query($connection, "SELECT COUNT(*) as count FROM products");
    $stats['products'] = mysqli_fetch_assoc($products_result)['count'];

    // Total orders
    $orders_result = mysqli_query($connection, "SELECT COUNT(*) as count FROM orders");
    $stats['orders'] = mysqli_fetch_assoc($orders_result)['count'];

    // Recent users
    $recent_users_result = mysqli_query($connection, "SELECT username, email, created_at FROM users ORDER BY created_at DESC LIMIT 10");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - SecureShop</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <h1>🛒 SecureShop Admin</h1>
            </div>
            <nav class="nav-menu">
                <a href="index.php">Home</a>
                <a href="dashboard.php">Dashboard</a>
                <a href="admin.php">Admin Panel</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <main class="admin-container">
        <?php if ($access_denied): ?>
            <div class="access-denied">
                <h2>🚫 Access Denied</h2>
                <p>You don't have sufficient privileges to access the admin panel.</p>
                <p>This area is restricted to administrators only.</p>
                <a href="dashboard.php" class="btn btn-primary">Return to Dashboard</a>
            </div>
        <?php else: ?>
            <div class="admin-welcome">
                <h2>🔧 Admin Panel</h2>
                <p>Welcome to the SecureShop administration area.</p>

                <!-- Flag for accessing admin panel -->
                <div class="flag-alert">
                    🎉 Admin Access Flag: THM{admin_panel_access_gained}
                </div>
            </div>

            <div class="admin-stats">
                <h3>System Statistics</h3>
                <div class="stats-grid">
                    <div class="stat-card">
                        <h4>Total Users</h4>
                        <span class="stat-number"><?php echo $stats['users']; ?></span>
                    </div>
                    <div class="stat-card">
                        <h4>Total Products</h4>
                        <span class="stat-number"><?php echo $stats['products']; ?></span>
                    </div>
                    <div class="stat-card">
                        <h4>Total Orders</h4>
                        <span class="stat-number"><?php echo $stats['orders']; ?></span>
                    </div>
                </div>
            </div>

            <div class="admin-actions">
                <h3>Admin Actions</h3>
                <div class="action-buttons">
                    <button class="btn btn-primary">Manage Users</button>
                    <button class="btn btn-primary">Manage Products</button>
                    <button class="btn btn-primary">View Orders</button>
                    <button class="btn btn-secondary">System Settings</button>
                    <button class="btn btn-secondary">Security Logs</button>
                    <button class="btn btn-danger">Database Backup</button>
                </div>
            </div>

            <div class="recent-users">
                <h3>Recent Users</h3>
                <div class="users-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Registration Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($user = mysqli_fetch_assoc($recent_users_result)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Hidden admin flag -->
            <div style="display: none;">
                <!-- Root Flag: THM{secureshop_completely_pwned} -->
                <!-- This flag can be found by gaining RCE and reading system files -->
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; 2024 SecureShop Admin Panel. All rights reserved.</p>
    </footer>
</body>

</html>