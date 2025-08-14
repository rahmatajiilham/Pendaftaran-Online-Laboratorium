<?php
session_start();
require_once 'config/conn.php';

echo "<h2>🔍 Debug Login Process</h2>";

// Show current session status
echo "<h3>📊 Session Status</h3>";
echo "<p><strong>Session ID:</strong> " . session_id() . "</p>";
echo "<p><strong>Admin Logged In:</strong> " . (isset($_SESSION['admin_logged_in']) ? ($_SESSION['admin_logged_in'] ? 'YES' : 'NO') : 'NOT SET') . "</p>";

if (isset($_SESSION['admin_id'])) {
    echo "<p><strong>Admin ID:</strong> " . $_SESSION['admin_id'] . "</p>";
}

if (isset($_SESSION['admin_username'])) {
    echo "<p><strong>Admin Username:</strong> " . $_SESSION['admin_username'] . "</p>";
}

// Show all session variables
echo "<h3>🗂️ All Session Variables</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Test database connection
echo "<h3>🔌 Database Connection</h3>";
if ($conn->connect_error) {
    echo "<p>❌ Connection failed: " . $conn->connect_error . "</p>";
} else {
    echo "<p>✅ Database connected successfully</p>";
}

// Check admin_user table
echo "<h3>👤 Admin User Table</h3>";
$sql = "SELECT id, username, created_at FROM admin_user";
$result = $conn->query($sql);

if ($result) {
    if ($result->num_rows > 0) {
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Username</th><th>Created At</th></tr>";
        
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['username'] . "</td>";
            echo "<td>" . $row['created_at'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>❌ No admin users found</p>";
    }
} else {
    echo "<p>❌ Error querying admin_user table: " . $conn->error . "</p>";
}

// Test login with admin/admin123
echo "<h3>🧪 Test Login Process</h3>";

$test_username = 'admin';
$test_password = 'admin123';

echo "<p><strong>Testing with:</strong></p>";
echo "<p>Username: <code>$test_username</code></p>";
echo "<p>Password: <code>$test_password</code></p>";

// Step 1: Check if user exists
$sql = "SELECT id, username, password FROM admin_user WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $test_username);
$stmt->execute();
$result = $stmt->get_result();

echo "<p><strong>Step 1 - User Lookup:</strong></p>";
if ($result->num_rows == 1) {
    echo "<p>✅ User found in database</p>";
    
    $admin = $result->fetch_assoc();
    echo "<p>User ID: " . $admin['id'] . "</p>";
    echo "<p>Username: " . $admin['username'] . "</p>";
    echo "<p>Password Hash: " . substr($admin['password'], 0, 30) . "...</p>";
    
    // Step 2: Verify password
    echo "<p><strong>Step 2 - Password Verification:</strong></p>";
    if (password_verify($test_password, $admin['password'])) {
        echo "<p>✅ Password verification successful!</p>";
        
        // Step 3: Test session setting
        echo "<p><strong>Step 3 - Session Test:</strong></p>";
        $_SESSION['test_admin_logged_in'] = true;
        $_SESSION['test_admin_id'] = $admin['id'];
        $_SESSION['test_admin_username'] = $admin['username'];
        
        echo "<p>✅ Test session variables set:</p>";
        echo "<ul>";
        echo "<li>test_admin_logged_in: " . $_SESSION['test_admin_logged_in'] . "</li>";
        echo "<li>test_admin_id: " . $_SESSION['test_admin_id'] . "</li>";
        echo "<li>test_admin_username: " . $_SESSION['test_admin_username'] . "</li>";
        echo "</ul>";
        
        echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "<h4>🎉 LOGIN SHOULD WORK!</h4>";
        echo "<p>Semua test berhasil. Login dengan admin/admin123 seharusnya berfungsi.</p>";
        echo "</div>";
        
    } else {
        echo "<p>❌ Password verification failed</p>";
        
        // Try to create new hash
        echo "<p><strong>Creating new password hash...</strong></p>";
        $new_hash = password_hash($test_password, PASSWORD_DEFAULT);
        echo "<p>New hash: " . substr($new_hash, 0, 30) . "...</p>";
        
        // Update password
        $update_sql = "UPDATE admin_user SET password = ? WHERE username = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("ss", $new_hash, $test_username);
        
        if ($update_stmt->execute()) {
            echo "<p>✅ Password updated successfully</p>";
            
            // Test again
            if (password_verify($test_password, $new_hash)) {
                echo "<p>✅ New password verification successful!</p>";
            } else {
                echo "<p>❌ New password verification still failed</p>";
            }
        } else {
            echo "<p>❌ Failed to update password: " . $conn->error . "</p>";
        }
        $update_stmt->close();
    }
    
} else {
    echo "<p>❌ User not found in database</p>";
    
    // Create admin user
    echo "<p><strong>Creating admin user...</strong></p>";
    $hashed_password = password_hash($test_password, PASSWORD_DEFAULT);
    
    $insert_sql = "INSERT INTO admin_user (username, password) VALUES (?, ?)";
    $insert_stmt = $conn->prepare($insert_sql);
    $insert_stmt->bind_param("ss", $test_username, $hashed_password);
    
    if ($insert_stmt->execute()) {
        echo "<p>✅ Admin user created successfully</p>";
    } else {
        echo "<p>❌ Failed to create admin user: " . $conn->error . "</p>";
    }
    $insert_stmt->close();
}

$stmt->close();

// Show login form for quick test
echo "<hr>";
echo "<h3>🚀 Quick Login Test</h3>";
echo "<form method='POST' action='login.php' style='background: #f8f9fa; padding: 20px; border-radius: 5px;'>";
echo "<div style='margin-bottom: 10px;'>";
echo "<label>Username:</label><br>";
echo "<input type='text' name='username' value='admin' style='padding: 5px; width: 200px;'>";
echo "</div>";
echo "<div style='margin-bottom: 10px;'>";
echo "<label>Password:</label><br>";
echo "<input type='password' name='password' value='admin123' style='padding: 5px; width: 200px;'>";
echo "</div>";
echo "<button type='submit' style='background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 3px;'>Login Test</button>";
echo "</form>";

echo "<hr>";
echo "<h3>🔗 Navigation</h3>";
echo "<p><a href='login.php'>🔐 Login Page</a></p>";
echo "<p><a href='dashboard.php'>📊 Dashboard</a></p>";
echo "<p><a href='fix_admin_login.php'>🔧 Fix Admin Login</a></p>";
echo "<p><a href='index.php'>🏠 Home</a></p>";

$conn->close();
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
table { border-collapse: collapse; width: 100%; margin: 10px 0; }
th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
th { background-color: #f2f2f2; }
code { background-color: #f4f4f4; padding: 2px 4px; border-radius: 3px; font-family: monospace; }
pre { background-color: #f8f9fa; padding: 10px; border-radius: 5px; overflow-x: auto; }
h3 { color: #333; border-bottom: 2px solid #007bff; padding-bottom: 5px; }
</style>
