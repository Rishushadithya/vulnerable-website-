<?php
// ============================================================================
// FILE: search.php - Vulnerable Search (SQL Injection)
// ============================================================================
session_start();
include 'db/config.php';

$search_results = [];
$search_query = '';
$error_message = '';

if (isset($_GET['query']) && !empty($_GET['query'])) {
    $search_query = $_GET['query'];

    // VULNERABILITY: SQL Injection in search functionality
    // This query is directly injectable
    $sql = "SELECT product_id, name, price, description, category, stock_quantity 
            FROM products 
            WHERE name LIKE '%$search_query%' 
            OR description LIKE '%$search_query%' 
            OR category LIKE '%$search_query%'";

    $result = mysqli_query($connection, $sql);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $search_results[] = $row;
        }
    } else {
        $error_message = "Search error: " . mysqli_error($connection);
    }
} else {
    // Show all products if no search query
    $sql = "SELECT product_id, name, price, description, category, stock_quantity FROM products";
    $result = mysqli_query($connection, $sql);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $search_results[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Products - SecureShop</title>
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
                <?php if (isset($_SESSION['logged_in'])): ?>
                    <a href="dashboard.php">Dashboard</a>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="search-container">
        <div class="search-section">
            <h2>Product Search</h2>

            <form method="GET" action="search.php" class="search-form">
                <div class="search-input-group">
                    <input type="text" name="query" value="<?php echo htmlspecialchars($search_query); ?>"
                        placeholder="Search for products..." class="search-input">
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>
            </form>

            <!-- Hint for SQL injection testing -->
            <div class="search-hints">
                <p><small>Try searching for: electronics, home, or use advanced search operators</small></p>
            </div>
        </div>

        <?php if ($error_message): ?>
            <div class="error-message">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <div class="results-section">
            <?php if (!empty($search_results)): ?>
                <h3>Search Results (<?php echo count($search_results); ?> found)</h3>

                <div class="products-grid">
                    <?php foreach ($search_results as $product): ?>
                        <div class="product-card">
                            <div class="product-image">
                                <img src="<?php echo $product['image_url'] ? $product['image_url'] : '/images/placeholder.jpg'; ?>"
                                    alt="<?php echo htmlspecialchars($product['name']); ?>">
                            </div>
                            <div class="product-info">
                                <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                                <p class="product-description">
                                    <?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?>
                                </p>
                                <p class="product-category">Category: <?php echo htmlspecialchars($product['category']); ?></p>
                                <p class="product-price">$<?php echo number_format($product['price'], 2); ?></p>
                                <p class="product-stock">Stock: <?php echo $product['stock_quantity']; ?> units</p>

                                <div class="product-actions">
                                    <button class="btn btn-primary">Add to Cart</button>
                                    <button class="btn btn-secondary">View Details</button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            <?php elseif (!empty($search_query)): ?>
                <div class="no-results">
                    <h3>No products found for "<?php echo htmlspecialchars($search_query); ?>"</h3>
                    <p>Try different keywords or browse all products.</p>
                </div>

            <?php else: ?>
                <h3>All Products</h3>
                <p>Use the search box above to find specific products.</p>
            <?php endif; ?>
        </div>

        <!-- SQL Injection testing hints (hidden in HTML comments) -->
        <!-- Test payloads: 
             ' OR 1=1 -- 
             ' UNION SELECT 1,2,3,4,5,6 --
             ' UNION SELECT 1,flag,3,4,5,6 FROM secret_data --
        -->
    </main>

    <footer>
        <p>&copy; 2024 SecureShop. All rights reserved.</p>
    </footer>
</body>

</html>