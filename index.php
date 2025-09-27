<?php
// ============================================================================
// FILE: index.php - Landing Page
// ============================================================================
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SecureShop - Your Trusted E-commerce Partner</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <!-- Flag hidden in HTML comments: THM{welcome_to_secureshop} -->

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

    <main class="hero-section">
        <div class="hero-content">
            <h2>Welcome to SecureShop</h2>
            <p>Your one-stop destination for electronics, home goods, and more!</p>
            <div class="cta-buttons">
                <a href="search.php" class="btn btn-primary">Shop Now</a>
                <a href="register.php" class="btn btn-secondary">Create Account</a>
            </div>
        </div>

        <div class="features">
            <div class="feature-card">
                <h3>🔒 Secure Shopping</h3>
                <p>Your data is protected with industry-standard security</p>
            </div>
            <div class="feature-card">
                <h3>🚚 Fast Shipping</h3>
                <p>Free shipping on orders over $50</p>
            </div>
            <div class="feature-card">
                <h3>💯 Quality Guarantee</h3>
                <p>30-day money-back guarantee on all products</p>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 SecureShop. All rights reserved.</p>
        <!-- Development note: Check source code for hidden flags -->
    </footer>

    <script src="js/main.js"></script>
</body>

</html>