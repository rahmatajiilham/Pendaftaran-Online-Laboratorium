<?php
/**
 * Create OAuth Users Table
 * Script untuk membuat tabel oauth_users
 */

require_once 'config/conn.php';

echo "<h2>🔐 Creating OAuth Users Table</h2>";

// Create oauth_users table
$sql_oauth_users = "CREATE TABLE IF NOT EXISTS oauth_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    provider ENUM('google', 'facebook') NOT NULL,
    provider_id VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    name VARCHAR(255) NOT NULL,
    picture TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_provider_id (provider, provider_id),
    INDEX idx_email (email),
    INDEX idx_provider (provider)
)";

if ($conn->query($sql_oauth_users) === TRUE) {
    echo "<p class='success'>✅ Table 'oauth_users' created successfully</p>";
} else {
    echo "<p class='error'>❌ Error creating table 'oauth_users': " . $conn->error . "</p>";
}

// Check if table exists and show structure
$result = $conn->query("DESCRIBE oauth_users");
if ($result) {
    echo "<h3>📋 OAuth Users Table Structure:</h3>";
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . $row['Default'] . "</td>";
        echo "<td>" . $row['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Add some sample data for testing
$sample_users = [
    [
        'provider' => 'google',
        'provider_id' => '123456789',
        'email' => 'test.google@example.com',
        'name' => 'Test Google User',
        'picture' => 'https://lh3.googleusercontent.com/a/default-user'
    ],
    [
        'provider' => 'facebook',
        'provider_id' => '987654321',
        'email' => 'test.facebook@example.com',
        'name' => 'Test Facebook User',
        'picture' => 'https://graph.facebook.com/987654321/picture'
    ]
];

echo "<h3>📊 Adding Sample OAuth Users:</h3>";

foreach ($sample_users as $user) {
    // Check if user already exists
    $check_sql = "SELECT id FROM oauth_users WHERE provider = ? AND provider_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ss", $user['provider'], $user['provider_id']);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows == 0) {
        $insert_sql = "INSERT INTO oauth_users (provider, provider_id, email, name, picture) VALUES (?, ?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("sssss", $user['provider'], $user['provider_id'], $user['email'], $user['name'], $user['picture']);
        
        if ($insert_stmt->execute()) {
            echo "<p class='success'>✅ Added " . ucfirst($user['provider']) . " user: " . $user['name'] . "</p>";
        } else {
            echo "<p class='error'>❌ Failed to add " . ucfirst($user['provider']) . " user: " . $conn->error . "</p>";
        }
    } else {
        echo "<p class='info'>ℹ️ " . ucfirst($user['provider']) . " user already exists: " . $user['name'] . "</p>";
    }
}

// Show current OAuth users
$users_result = $conn->query("SELECT * FROM oauth_users ORDER BY created_at DESC");
if ($users_result && $users_result->num_rows > 0) {
    echo "<h3>👥 Current OAuth Users:</h3>";
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>ID</th><th>Provider</th><th>Name</th><th>Email</th><th>Created</th><th>Last Login</th></tr>";
    
    while ($user = $users_result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $user['id'] . "</td>";
        echo "<td>" . ucfirst($user['provider']) . "</td>";
        echo "<td>" . htmlspecialchars($user['name']) . "</td>";
        echo "<td>" . htmlspecialchars($user['email']) . "</td>";
        echo "<td>" . $user['created_at'] . "</td>";
        echo "<td>" . $user['last_login'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No OAuth users found.</p>";
}

$conn->close();
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
.success { color: #155724; background: #d4edda; padding: 10px; border-radius: 5px; margin: 10px 0; }
.error { color: #721c24; background: #f8d7da; padding: 10px; border-radius: 5px; margin: 10px 0; }
.info { color: #0c5460; background: #d1ecf1; padding: 10px; border-radius: 5px; margin: 10px 0; }
table { border-collapse: collapse; width: 100%; margin: 10px 0; }
th { background: #f8f9fa; font-weight: bold; }
td, th { padding: 8px; text-align: left; border: 1px solid #dee2e6; }
</style>

<div style="margin-top: 30px; text-align: center;">
    <a href="auth_login.php" style="background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Test OAuth Login</a>
    <a href="dashboard.php" style="background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-left: 10px;">Dashboard</a>
</div>
