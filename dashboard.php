<?php
// ============================================================================
// FILE: dashboard.php - User Dashboard
// ============================================================================
session_start();
include 'db/config.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Get user information
$user_query = "SELECT * FROM users WHERE user_id = $user_id";
$user_result = mysqli_query($connection, $user_query);
$user_info = mysqli_fetch_assoc($user_result);

// Get recent orders
$orders_query = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 5";
$orders_result = mysqli_query($connection, $orders_query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SecureShop</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <h1>🛒 SecureShop</h1>
            </div>
            <nav class="nav-menu">
                <a href="index.php">Home</a>
                <a href="search.php">Products</a>
                <a href="profile.php">Profile</a>
                <a href="upload.php">Upload</a>
                <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                    <a href="admin.php">Admin Panel</a>
                <?php endif; ?>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <main class="dashboard-container">
        <div class="welcome-section">
            <h2>Welcome back, <?php echo htmlspecialchars($username); ?>!</h2>

            <?php if (isset($_SESSION['auth_bypass_flag'])): ?>
                <div class="flag-alert">
                    🎉 Authentication Bypass Flag: <?php echo $_SESSION['auth_bypass_flag']; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="dashboard-grid">
            <div class="dashboard-card">
                <h3>Quick Actions</h3>
                <div class="action-buttons">
                    <a href="search.php" class="btn btn-primary">Browse Products</a>
                    <a href="profile.php" class="btn btn-secondary">View Profile</a>
                    <a href="upload.php" class="btn btn-secondary">Upload Files</a>
                </div>
            </div>

            <div class="dashboard-card">
                <h3>Account Information</h3>
                <p><strong>Username:</strong> <?php echo htmlspecialchars($user_info['username']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user_info['email']); ?></p>
                <p><strong>Member Since:</strong> <?php echo date('F Y', strtotime($user_info['created_at'])); ?></p>

                <?php if ($user_info['is_admin']): ?>
                    <p><strong>Account Type:</strong> <span class="admin-badge">Administrator</span></p>
                    <p><a href="admin.php">Access Admin Panel</a></p>
                <?php endif; ?>
            </div>

            <div class="dashboard-card">
                <h3>Recent Orders</h3>
                <?php if (mysqli_num_rows($orders_result) > 0): ?>
                    <div class="orders-list">
                        <?php while ($order = mysqli_fetch_assoc($orders_result)): ?>
                            <div class="order-item">
                                <p><strong>Order #<?php echo $order['order_id']; ?></strong></p>
                                <p>Amount: $<?php echo $order['total_amount']; ?></p>
                                <p>Status: <?php echo $order['order_status']; ?></p>
                                <p>Date: <?php echo date('M d, Y', strtotime($order['created_at'])); ?></p>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p>No orders found. <a href="search.php">Start shopping!</a></p>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 SecureShop. All rights reserved.</p>
    </footer>
</body>

</html>