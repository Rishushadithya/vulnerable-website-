<?php
// ============================================================================
// FILE: upload.php - File Upload Vulnerability (RCE)
// ============================================================================
session_start();
include 'db/config.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$upload_message = '';
$upload_error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['fileToUpload'])) {
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);

    // Create uploads directory if it doesn't exist
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }

    // VULNERABILITY: Weak file upload validation
    // Only checks for allowed extensions but doesn't validate file content
    $allowed_extensions = array("jpg", "jpeg", "png", "gif", "pdf", "txt", "doc", "docx");
    $file_extension = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check file size (5MB max)
    if ($_FILES["fileToUpload"]["size"] > 5000000) {
        $upload_error = "Sorry, your file is too large. Maximum size is 5MB.";
    }
    // VULNERABLE: This check can be bypassed with double extensions like .php.jpg
    elseif (in_array($file_extension, $allowed_extensions)) {
        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
            $upload_message = "File uploaded successfully: " . htmlspecialchars(basename($_FILES["fileToUpload"]["name"]));
            $upload_message .= "<br><a href='$target_file' target='_blank'>View uploaded file</a>";

            // Log the upload
            $user_id = $_SESSION['user_id'];
            $filename = basename($_FILES["fileToUpload"]["name"]);
            $log_query = "INSERT INTO file_uploads (user_id, filename, filepath, upload_time) VALUES ('$user_id', '$filename', '$target_file', NOW())";
            // Note: file_uploads table would need to be created in a real scenario
        } else {
            $upload_error = "Sorry, there was an error uploading your file.";
        }
    } else {
        $upload_error = "Sorry, only " . implode(", ", $allowed_extensions) . " files are allowed.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Upload - SecureShop</title>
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

    <main class="upload-container">
        <div class="upload-section">
            <h2>File Upload Center</h2>
            <p>Upload product images, documents, or other files to your account.</p>

            <?php if ($upload_message): ?>
                <div class="success-message">
                    <?php echo $upload_message; ?>
                    <!-- Flag for successful RCE: THM{file_upload_rce_achieved} -->
                </div>
            <?php endif; ?>

            <?php if ($upload_error): ?>
                <div class="error-message">
                    <?php echo $upload_error; ?>
                </div>
            <?php endif; ?>

            <div class="upload-form">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="fileToUpload">Choose file to upload:</label>
                        <input type="file" name="fileToUpload" id="fileToUpload" required>
                    </div>

                    <div class="file-info">
                        <p><strong>Allowed file types:</strong> JPG, JPEG, PNG, GIF, PDF, TXT, DOC, DOCX</p>
                        <p><strong>Maximum file size:</strong> 5MB</p>
                    </div>

                    <button type="submit" class="btn btn-primary">Upload File</button>
                </form>
            </div>

            <!-- Development hints for penetration testing -->
            <div class="dev-hints">
                <h4>File Upload Testing Tips:</h4>
                <ul>
                    <li>Try uploading files with double extensions (e.g., file.php.jpg)</li>
                    <li>Test various file types and content validation</li>
                    <li>Check if uploaded files are executable</li>
                </ul>
            </div>
        </div>

        <div class="uploaded-files">
            <h3>Recent Uploads</h3>
            <div class="files-list">
                <?php
                // List some example uploaded files
                $upload_dir = "uploads/";
                if (is_dir($upload_dir)) {
                    $files = array_diff(scandir($upload_dir), array('.', '..'));
                    if (!empty($files)) {
                        foreach ($files as $file) {
                            echo "<div class='file-item'>";
                            echo "<a href='uploads/$file' target='_blank'>$file</a>";
                            echo "<span class='file-size'>(" . number_format(filesize($upload_dir . $file) / 1024, 2) . " KB)</span>";
                            echo "</div>";
                        }
                    } else {
                        echo "<p>No files uploaded yet.</p>";
                    }
                } else {
                    echo "<p>Upload directory not found.</p>";
                }
                ?>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 SecureShop. All rights reserved.</p>
    </footer>
</body>

</html>