<?php
// ============================================================================
// FILE: login.php - Vulnerable Login (Authentication Bypass)
// ============================================================================
session_start();
include 'db/config.php';

$error = '';
$success_message = '';

// Check if user is already logged in
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // VULNERABILITY: SQL Injection in login form
    // This query is vulnerable to SQL injection attacks
    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($connection, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['logged_in'] = true;
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['is_admin'] = $user['is_admin'];

        // Flag for successful authentication bypass
        if ($user['username'] === 'admin' || $user['is_admin']) {
            $_SESSION['auth_bypass_flag'] = 'THM{auth_bypass_successful_2024}';
        }

        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SecureShop</title>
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
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            </nav>
        </div>
    </header>

    <main class="login-container">
        <div class="login-form">
            <h2>Login to Your Account</h2>

            <?php if ($error): ?>
                <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>
                </div>

                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-primary">Login</button>
            </form>

            <p class="form-footer">
                Don't have an account? <a href="register.php">Register here</a>
            </p>

            <!-- Hint for penetration testers -->
            <div class="dev-note">
                <small>Test Credentials: john_doe/password123 | admin/admin_secret_pass</small>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 SecureShop. All rights reserved.</p>
    </footer>
</body>

</html>