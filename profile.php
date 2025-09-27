<?php
// ============================================================================
// FILE: profile.php - IDOR Vulnerability (Broken Access Control)
// ============================================================================
session_start();
include 'db/config.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// VULNERABILITY: Insecure Direct Object Reference (IDOR)
// The application doesn't verify if the user has permission to view the requested profile
$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : $_SESSION['user_id'];

// Vulnerable query - no authorization check
$query = "SELECT user_id, username, email, full_name, address, phone, credit_card_last4, is_admin, created_at 
          FROM users WHERE user_id = '$user_id'";
$result = mysqli_query($connection, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
} else {
    $user = null;
    $error_message = "User not found.";
}

// Check if viewing admin profile (contains flag)
$viewing_admin = false;
if ($user && $user['is_admin']) {
    $viewing_admin = true;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - SecureShop</title>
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
                <a href="dashboard.php">Dashboard</a>
                <a href="profile.php">Profile</a>
                <a href="upload.php">Upload</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <main class="profile-container">
        <div class="profile-section">
            <h2>User Profile</h2>

            <?php if (isset($error_message)): ?>
                <div class="error-message">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <?php if ($user): ?>
                <div class="profile-info">
                    <?php if ($viewing_admin): ?>
                        <div class="flag-alert">
                            🎉 IDOR Flag Found: THM{idor_access_control_broken}
                        </div>
                    <?php endif; ?>

                    <div class="profile-card">
                        <h3>Profile Information</h3>

                        <div class="info-grid">
                            <div class="info-item">
                                <label>User ID:</label>
                                <span><?php echo htmlspecialchars($user['user_id']); ?></span>
                            </div>

                            <div class="info-item">
                                <label>Username:</label>
                                <span><?php echo htmlspecialchars($user['username']); ?></span>
                            </div>

                            <div class="info-item">
                                <label>Email:</label>
                                <span><?php echo htmlspecialchars($user['email']); ?></span>
                            </div>

                            <div class="info-item">
                                <label>Full Name:</label>
                                <span><?php echo htmlspecialchars($user['full_name']); ?></span>
                            </div>

                            <div class="info-item">
                                <label>Address:</label>
                                <span><?php echo htmlspecialchars($user['address']); ?></span>
                            </div>

                            <div class="info-item">
                                <label>Phone:</label>
                                <span><?php echo htmlspecialchars($user['phone']); ?></span>
                            </div>

                            <div class="info-item">
                                <label>Credit Card:</label>
                                <span>****-****-****-<?php echo htmlspecialchars($user['credit_card_last4']); ?></span>
                            </div>

                            <div class="info-item">
                                <label>Account Type:</label>
                                <span>
                                    <?php echo $user['is_admin'] ? '<span class="admin-badge">Administrator</span>' : 'Regular User'; ?>
                                </span>
                            </div>

                            <div class="info-item">
                                <label>Member Since:</label>
                                <span><?php echo date('F d, Y', strtotime($user['created_at'])); ?></span>
                            </div>
                        </div>
                    </div>

                    <?php if ($user['user_id'] == $_SESSION['user_id']): ?>
                        <div class="profile-actions">
                            <button class="btn btn-primary">Edit Profile</button>
                            <button class="btn btn-secondary">Change Password</button>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- IDOR Testing hints -->
            <div class="testing-hints">
                <h4>Profile Testing:</h4>
                <p>Try changing the user_id parameter in the URL to access other profiles:</p>
                <ul>
                    <li><a href="profile.php?user_id=1">User ID 1</a></li>
                    <li><a href="profile.php?user_id=2">User ID 2 (Admin)</a></li>
                    <li><a href="profile.php?user_id=3">User ID 3</a></li>
                    <li><a href="profile.php?user_id=4">User ID 4</a></li>
                </ul>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 SecureShop. All rights reserved.</p>
    </footer>
</body>

</html>