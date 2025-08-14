<?php
/**
 * Debug Admin Login
 * Script untuk mendiagnosis masalah login admin
 */

session_start();
require_once 'config/conn.php';

echo "<h2>🔍 Debug Admin Login</h2>";
echo "<style>
body { font-family: Arial, sans-serif; margin: 20px; background: #f8f9fa; }
.debug-section { background: white; padding: 20px; margin: 10px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.success { color: #28a745; }
.error { color: #dc3545; }
.info { color: #007bff; }
.warning { color: #ffc107; }
code { background: #f8f9fa; padding: 2px 6px; border-radius: 4px; }
table { width: 100%; border-collapse: collapse; margin: 10px 0; }
th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
th { background: #f8f9fa; }
</style>";

// 1. Check Database Connection
echo "<div class='debug-section'>";
echo "<h3>1. 🔗 Database Connection</h3>";
if ($conn) {
    echo "<p class='success'>✅ Database connection: OK</p>";
    echo "<p><strong>Host:</strong> localhost</p>";
    echo "<p><strong>Database:</strong> permintaan_lab</p>";
} else {
    echo "<p class='error'>❌ Database connection: FAILED</p>";
    exit();
}
echo "</div>";

// 2. Check admin_user table
echo "<div class='debug-section'>";
echo "<h3>2. 📋 Admin User Table</h3>";
$check_table = "SHOW TABLES LIKE 'admin_user'";
$result = $conn->query($check_table);

if ($result->num_rows > 0) {
    echo "<p class='success'>✅ Table admin_user: EXISTS</p>";
    
    // Check table structure
    $structure = $conn->query("DESCRIBE admin_user");
    echo "<h4>Table Structure:</h4>";
    echo "<table>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    while ($row = $structure->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['Field']}</td>";
        echo "<td>{$row['Type']}</td>";
        echo "<td>{$row['Null']}</td>";
        echo "<td>{$row['Key']}</td>";
        echo "<td>{$row['Default']}</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p class='error'>❌ Table admin_user: NOT EXISTS</p>";
    echo "<p class='warning'>⚠️ Creating admin_user table...</p>";
    
    $create_table = "CREATE TABLE admin_user (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($create_table)) {
        echo "<p class='success'>✅ Table created successfully</p>";
    } else {
        echo "<p class='error'>❌ Error creating table: " . $conn->error . "</p>";
    }
}
echo "</div>";

// 3. Check admin user data
echo "<div class='debug-section'>";
echo "<h3>3. 👤 Admin User Data</h3>";
$check_admin = "SELECT id, username, password, created_at FROM admin_user WHERE username = 'admin'";
$result = $conn->query($check_admin);

if ($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    echo "<p class='success'>✅ Admin user: EXISTS</p>";
    echo "<table>";
    echo "<tr><th>ID</th><th>Username</th><th>Password Hash</th><th>Created At</th></tr>";
    echo "<tr>";
    echo "<td>{$admin['id']}</td>";
    echo "<td>{$admin['username']}</td>";
    echo "<td>" . substr($admin['password'], 0, 30) . "...</td>";
    echo "<td>{$admin['created_at']}</td>";
    echo "</tr>";
    echo "</table>";
    
    // Test password verification
    echo "<h4>Password Verification Test:</h4>";
    $test_password = 'admin123';
    if (password_verify($test_password, $admin['password'])) {
        echo "<p class='success'>✅ Password 'admin123' verification: SUCCESS</p>";
    } else {
        echo "<p class='error'>❌ Password 'admin123' verification: FAILED</p>";
        echo "<p class='warning'>⚠️ Fixing password hash...</p>";
        
        $new_hash = password_hash($test_password, PASSWORD_DEFAULT);
        $update_sql = "UPDATE admin_user SET password = ? WHERE username = 'admin'";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("s", $new_hash);
        
        if ($stmt->execute()) {
            echo "<p class='success'>✅ Password hash updated successfully</p>";
        } else {
            echo "<p class='error'>❌ Failed to update password: " . $stmt->error . "</p>";
        }
        $stmt->close();
    }
} else {
    echo "<p class='error'>❌ Admin user: NOT EXISTS</p>";
    echo "<p class='warning'>⚠️ Creating admin user...</p>";
    
    $username = 'admin';
    $password = 'admin123';
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $insert_admin = "INSERT INTO admin_user (username, password) VALUES (?, ?)";
    $stmt = $conn->prepare($insert_admin);
    $stmt->bind_param("ss", $username, $hashed_password);
    
    if ($stmt->execute()) {
        echo "<p class='success'>✅ Admin user created successfully</p>";
        echo "<p><strong>Username:</strong> admin</p>";
        echo "<p><strong>Password:</strong> admin123</p>";
    } else {
        echo "<p class='error'>❌ Error creating admin user: " . $stmt->error . "</p>";
    }
    $stmt->close();
}
echo "</div>";

// 4. Test Login Process
echo "<div class='debug-section'>";
echo "<h3>4. 🧪 Login Process Test</h3>";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['test_login'])) {
    $test_username = $_POST['username'];
    $test_password = $_POST['password'];
    
    echo "<h4>Testing login with:</h4>";
    echo "<p><strong>Username:</strong> <code>$test_username</code></p>";
    echo "<p><strong>Password:</strong> <code>$test_password</code></p>";
    
    // Simulate login process
    $sql = "SELECT id, username, password FROM admin_user WHERE username = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("s", $test_username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        echo "<p class='info'>📊 Query executed, rows found: " . $result->num_rows . "</p>";
        
        if ($result->num_rows == 1) {
            $admin = $result->fetch_assoc();
            echo "<p class='success'>✅ User found in database</p>";
            
            if (password_verify($test_password, $admin['password'])) {
                echo "<p class='success'>✅ Password verification: SUCCESS</p>";
                echo "<p class='success'>🎉 LOGIN WOULD BE SUCCESSFUL!</p>";
                
                // Test session setting
                $_SESSION['test_admin_logged_in'] = true;
                $_SESSION['test_admin_id'] = $admin['id'];
                $_SESSION['test_admin_username'] = $admin['username'];
                
                echo "<p class='info'>📝 Test session variables set:</p>";
                echo "<ul>";
                echo "<li>test_admin_logged_in: " . ($_SESSION['test_admin_logged_in'] ? 'true' : 'false') . "</li>";
                echo "<li>test_admin_id: " . $_SESSION['test_admin_id'] . "</li>";
                echo "<li>test_admin_username: " . $_SESSION['test_admin_username'] . "</li>";
                echo "</ul>";
                
            } else {
                echo "<p class='error'>❌ Password verification: FAILED</p>";
                echo "<p class='info'>Stored hash: " . $admin['password'] . "</p>";
                echo "<p class='info'>Test hash: " . password_hash($test_password, PASSWORD_DEFAULT) . "</p>";
            }
        } else {
            echo "<p class='error'>❌ User not found in database</p>";
        }
        $stmt->close();
    } else {
        echo "<p class='error'>❌ Database prepare error: " . $conn->error . "</p>";
    }
}

// Login test form
echo "<h4>Test Login Form:</h4>";
echo "<form method='POST'>";
echo "<p><label>Username: <input type='text' name='username' value='admin' style='margin-left: 10px; padding: 5px;'></label></p>";
echo "<p><label>Password: <input type='password' name='password' value='admin123' style='margin-left: 10px; padding: 5px;'></label></p>";
echo "<p><button type='submit' name='test_login' style='background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;'>🧪 Test Login</button></p>";
echo "</form>";
echo "</div>";

// 5. Session Information
echo "<div class='debug-section'>";
echo "<h3>5. 📋 Session Information</h3>";
echo "<p><strong>Session ID:</strong> " . session_id() . "</p>";
echo "<p><strong>Session Status:</strong> " . (session_status() == PHP_SESSION_ACTIVE ? 'Active' : 'Inactive') . "</p>";

if (!empty($_SESSION)) {
    echo "<h4>Current Session Variables:</h4>";
    echo "<table>";
    echo "<tr><th>Key</th><th>Value</th></tr>";
    foreach ($_SESSION as $key => $value) {
        echo "<tr><td>$key</td><td>" . (is_bool($value) ? ($value ? 'true' : 'false') : $value) . "</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p class='info'>No session variables set</p>";
}
echo "</div>";

// 6. Quick Actions
echo "<div class='debug-section'>";
echo "<h3>6. 🚀 Quick Actions</h3>";
echo "<p><a href='auth_login.php' style='background: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; margin-right: 10px;'>🔐 Try Login Page</a></p>";
echo "<p><a href='dashboard.php' style='background: #007bff; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; margin-right: 10px;'>📊 Go to Dashboard</a></p>";
echo "<p><a href='fix_admin_login.php' style='background: #ffc107; color: black; padding: 10px 15px; text-decoration: none; border-radius: 4px; margin-right: 10px;'>🔧 Fix Admin Login</a></p>";
echo "</div>";

$conn->close();
?>
