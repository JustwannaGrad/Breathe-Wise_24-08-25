<?php
/**
 * BreatheWise Setup Script
 * Run this to initialize the database and check system requirements
 */

echo "<h1>BreatheWise Setup</h1>";

// Check PHP version
echo "<h2>System Requirements Check</h2>";
echo "PHP Version: " . PHP_VERSION . "<br>";
if (version_compare(PHP_VERSION, '7.4.0', '>=')) {
    echo "✅ PHP version is compatible<br>";
} else {
    echo "❌ PHP version must be 7.4 or higher<br>";
}

// Check required extensions
$required_extensions = ['pdo', 'pdo_mysql', 'json', 'openssl'];
echo "<h3>Required Extensions:</h3>";
foreach ($required_extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "✅ $ext extension is loaded<br>";
    } else {
        echo "❌ $ext extension is missing<br>";
    }
}

// Database connection test
echo "<h2>Database Connection Test</h2>";
try {
    require_once 'database/config.php';
    $db = Database::getInstance();
    $connection = $db->getConnection();
    echo "✅ Database connection successful<br>";
    
    // Check if tables exist
    echo "<h3>Database Tables:</h3>";
    $tables = ['accounts', 'user_sessions', 'login_attempts', 'password_reset_tokens'];
    foreach ($tables as $table) {
        $result = $db->fetchOne("SHOW TABLES LIKE ?", [$table]);
        if ($result) {
            echo "✅ Table '$table' exists<br>";
        } else {
            echo "❌ Table '$table' is missing<br>";
        }
    }
    
    // Check for default admin account
    $admin = $db->fetchOne("SELECT * FROM accounts WHERE role = 'admin' LIMIT 1");
    if ($admin) {
        echo "✅ Default admin account exists<br>";
        echo "Admin email: " . $admin['email'] . "<br>";
    } else {
        echo "❌ No admin account found<br>";
    }
    
} catch (Exception $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "<br>";
    echo "<h3>To fix this:</h3>";
    echo "1. Make sure XAMPP is running<br>";
    echo "2. Start MySQL service<br>";
    echo "3. Import the database schema from database/schema.sql<br>";
}

// File permissions check
echo "<h2>File Permissions Check</h2>";
$directories = ['auth', 'api', 'database'];
foreach ($directories as $dir) {
    if (is_dir($dir)) {
        echo "✅ Directory '$dir' exists<br>";
    } else {
        echo "❌ Directory '$dir' is missing<br>";
    }
}

$files = ['auth/Auth.php', 'api/login.php', 'database/config.php'];
foreach ($files as $file) {
    if (file_exists($file)) {
        echo "✅ File '$file' exists<br>";
    } else {
        echo "❌ File '$file' is missing<br>";
    }
}

echo "<h2>Setup Instructions</h2>";
echo "<ol>";
echo "<li>Make sure XAMPP is installed and running</li>";
echo "<li>Start Apache and MySQL services in XAMPP Control Panel</li>";
echo "<li>Open phpMyAdmin (http://localhost/phpmyadmin)</li>";
echo "<li>Create a new database named 'breathewise_db'</li>";
echo "<li>Import the schema from database/schema.sql</li>";
echo "<li>Access the application at http://localhost:8000 (if using PHP built-in server)</li>";
echo "</ol>";

echo "<h2>How to Create Your Account</h2>";
echo "<ol>";
echo "<li>Go to <a href='register.html'>Registration Page</a></li>";
echo "<li>Fill in your real Gmail address and personal details</li>";
echo "<li>Choose 'Admin' account type if you need admin privileges</li>";
echo "<li>Create your password (minimum 6 characters)</li>";
echo "<li>Submit the form to create your account</li>";
echo "<li>Use your Gmail address and password to login</li>";
echo "</ol>";

echo "<h2>Default Demo Accounts (Optional)</h2>";
echo "<strong>Admin:</strong><br>";
echo "Email: admin@breathewise.com<br>";
echo "Password: admin123<br><br>";
echo "<strong>User:</strong><br>";
echo "Email: user@breathewise.com<br>";
echo "Password: user123<br>";
echo "<br><em>Note: It's recommended to create your own account with your real Gmail address.</em>";
?>
