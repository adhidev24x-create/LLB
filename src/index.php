<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Dashboard - Test</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f4f4f4; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 PHP Test Page</h1>
        
        <?php
        echo '<p class="success">✅ PHP is executing!</p>';
        echo '<p>PHP Version: ' . phpversion() . '</p>';
        
        // Test includes
        if (file_exists('includes/auth.php')) {
            echo '<p class="success">✅ includes/auth.php found</p>';
        } else {
            echo '<p class="error">❌ includes/auth.php missing</p>';
        }
        
        // Test database connection
        try {
            if (file_exists('config/database.php')) {
                include 'config/database.php';
                $database = new Database();
                $conn = $database->getConnection();
                if ($conn) {
                    echo '<p class="success">✅ Database connection successful</p>';
                } else {
                    echo '<p class="error">❌ Database connection failed</p>';
                }
            } else {
                echo '<p class="error">❌ config/database.php missing</p>';
            }
        } catch (Exception $e) {
            echo '<p class="error">❌ Database error: ' . $e->getMessage() . '</p>';
        }
        ?>
        
        <h2>Next Steps:</h2>
        <ul>
            <li><a href="login.php">Test Login Page</a></li>
            <li><a href="test.php">Test PHP Info</a></li>
        </ul>
    </div>
</body>
</html>