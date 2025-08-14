<?php
session_start();
require_once 'config/conn.php';

echo "<h2>Test Auth System</h2>";

// Test database connection
echo "<h3>1. Database Connection Test</h3>";
if ($conn) {
    echo "✅ Database connected successfully<br>";
    echo "Database: " . $conn->get_server_info() . "<br>";
} else {
    echo "❌ Database connection failed<br>";
}

// Test admin_user table
echo "<h3>2. Admin User Table Test</h3>";
$admin_sql = "SELECT * FROM admin_user LIMIT 1";
$admin_result = $conn->query($admin_sql);
if ($admin_result) {
    echo "✅ admin_user table exists<br>";
    echo "Records: " . $admin_result->num_rows . "<br>";
    if ($admin_result->num_rows > 0) {
        $admin = $admin_result->fetch_assoc();
        echo "Sample admin: " . $admin['username'] . "<br>";
    }
} else {
    echo "❌ admin_user table error: " . $conn->error . "<br>";
}

// Test users table creation
echo "<h3>3. Users Table Creation Test</h3>";
$create_users_sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($create_users_sql)) {
    echo "✅ users table created/exists<br>";
    
    // Check if table has data
    $users_sql = "SELECT COUNT(*) as count FROM users";
    $users_result = $conn->query($users_sql);
    if ($users_result) {
        $count = $users_result->fetch_assoc()['count'];
        echo "Users count: " . $count . "<br>";
    }
} else {
    echo "❌ users table creation failed: " . $conn->error . "<br>";
}

// Test session
echo "<h3>4. Session Test</h3>";
if (session_status() === PHP_SESSION_ACTIVE) {
    echo "✅ Session is active<br>";
    echo "Session ID: " . session_id() . "<br>";
} else {
    echo "❌ Session not active<br>";
}

// Show current tables
echo "<h3>5. Current Tables</h3>";
$tables_sql = "SHOW TABLES";
$tables_result = $conn->query($tables_sql);
if ($tables_result) {
    echo "Tables in database:<br>";
    while ($table = $tables_result->fetch_array()) {
        echo "- " . $table[0] . "<br>";
    }
} else {
    echo "❌ Cannot show tables: " . $conn->error . "<br>";
}

// Test password hashing
echo "<h3>6. Password Hashing Test</h3>";
$test_password = "test123";
$hashed = password_hash($test_password, PASSWORD_DEFAULT);
echo "Original: " . $test_password . "<br>";
echo "Hashed: " . substr($hashed, 0, 50) . "...<br>";
echo "Verify: " . (password_verify($test_password, $hashed) ? "✅ OK" : "❌ Failed") . "<br>";

echo "<hr>";
echo "<a href='auth_login.php?type=user'>Test User Login</a> | ";
echo "<a href='auth_login.php?type=admin'>Test Admin Login</a> | ";
echo "<a href='home.php'>Back to Home</a>";
?>
