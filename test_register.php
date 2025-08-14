<?php
session_start();
require_once 'config/conn.php';

echo "<h2>Test User Registration</h2>";

// Create users table if not exists
$create_table_sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($create_table_sql)) {
    echo "✅ Users table ready<br><br>";
} else {
    echo "❌ Table creation failed: " . $conn->error . "<br><br>";
}

// Test registration
if ($_POST) {
    $username = sanitize_input($_POST['username']);
    $email = sanitize_input($_POST['email']);
    $password = $_POST['password'];
    
    echo "<h3>Registration Attempt:</h3>";
    echo "Username: " . $username . "<br>";
    echo "Email: " . $email . "<br>";
    echo "Password: " . str_repeat('*', strlen($password)) . "<br><br>";
    
    // Check if username or email already exists
    $check_sql = "SELECT id FROM users WHERE username = ? OR email = ?";
    $check_stmt = $conn->prepare($check_sql);
    
    if ($check_stmt) {
        $check_stmt->bind_param("ss", $username, $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            echo "❌ Username atau email sudah digunakan<br>";
        } else {
            // Insert new user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert_sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
            $insert_stmt = $conn->prepare($insert_sql);
            
            if ($insert_stmt) {
                $insert_stmt->bind_param("sss", $username, $email, $hashed_password);
                
                if ($insert_stmt->execute()) {
                    echo "✅ Akun berhasil dibuat!<br>";
                    echo "User ID: " . $insert_stmt->insert_id . "<br>";
                } else {
                    echo "❌ Gagal membuat akun: " . $insert_stmt->error . "<br>";
                }
                $insert_stmt->close();
            } else {
                echo "❌ Database error: " . $conn->error . "<br>";
            }
        }
        $check_stmt->close();
    } else {
        echo "❌ Database error: " . $conn->error . "<br>";
    }
    
    echo "<hr>";
}

// Show current users
echo "<h3>Current Users:</h3>";
$users_sql = "SELECT id, username, email, created_at FROM users ORDER BY created_at DESC";
$users_result = $conn->query($users_sql);
if ($users_result && $users_result->num_rows > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Created</th></tr>";
    while ($user = $users_result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $user['id'] . "</td>";
        echo "<td>" . $user['username'] . "</td>";
        echo "<td>" . $user['email'] . "</td>";
        echo "<td>" . $user['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "No users found.<br>";
}
?>

<hr>
<h3>Test Registration Form:</h3>
<form method="POST">
    <table>
        <tr>
            <td>Username:</td>
            <td><input type="text" name="username" required></td>
        </tr>
        <tr>
            <td>Email:</td>
            <td><input type="email" name="email" required></td>
        </tr>
        <tr>
            <td>Password:</td>
            <td><input type="password" name="password" required></td>
        </tr>
        <tr>
            <td colspan="2">
                <input type="submit" value="Register Test User">
            </td>
        </tr>
    </table>
</form>

<hr>
<a href="auth_login.php?type=user">Go to User Login</a> | 
<a href="test_auth.php">Back to Auth Test</a> | 
<a href="home.php">Back to Home</a>
