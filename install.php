<?php
// ============================================================================
// FILE: install.php - Installation Script
// ============================================================================

echo "SecureShop Installation Script\n";
echo "==============================\n\n";

// Check PHP version
if (version_compare(PHP_VERSION, '7.0.0', '<')) {
    die("PHP 7.0 or higher is required.\n");
}

// Check for required extensions
$requiredExtensions = ['mysqli', 'curl', 'json'];
foreach ($requiredExtensions as $ext) {
    if (!extension_loaded($ext)) {
        die("Required PHP extension '$ext' is not loaded.\n");
    }
}

// Database configuration
$config = [
    'host' => 'localhost',
    'username' => 'root',
    'password' => 'password',
    'database' => 'secureshop'
];

echo "Setting up database...\n";

// Create database connection
$connection = new mysqli($config['host'], $config['username'], $config['password']);

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error . "\n");
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS " . $config['database'];
if ($connection->query($sql) === TRUE) {
    echo "Database created successfully\n";
} else {
    echo "Error creating database: " . $connection->error . "\n";
}

// Select database
$connection->select_db($config['database']);

// Read and execute SQL file
$sqlFile = 'db/database.sql';
if (file_exists($sqlFile)) {
    $sql = file_get_contents($sqlFile);

    // Split SQL commands
    $commands = explode(';', $sql);

    foreach ($commands as $command) {
        $command = trim($command);
        if (!empty($command) && !preg_match('/^--/', $command)) {
            if ($connection->query($command) === TRUE) {
                echo "✓ Executed SQL command\n";
            } else {
                echo "✗ Error executing SQL: " . $connection->error . "\n";
            }
        }
    }
} else {
    echo "SQL file not found: $sqlFile\n";
}

// Create necessary directories
$directories = ['uploads', 'images', 'css', 'js'];
foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
        echo "Created directory: $dir\n";
    }
}

// Set permissions
chmod('uploads', 0777);
echo "Set upload directory permissions\n";

$connection->close();

echo "\n✅ Installation completed successfully!\n";
echo "\n🌐 Access your SecureShop at: http://localhost/secureshop/\n";
echo "\n🔍 Test credentials:\n";
echo "- Regular user: john_doe / password123\n";
echo "- Admin user: admin / admin_secret_pass\n";
echo "\n🎯 Vulnerability targets:\n";
echo "1. Login page - SQL injection bypass\n";
echo "2. Search page - SQL injection data extraction\n";
echo "3. Upload page - File upload RCE\n";
echo "4. Profile page - IDOR vulnerability\n";
echo "5. Admin panel - Privilege escalation target\n";
echo "\n📚 Educational purposes only - Do not use on production systems!\n";
