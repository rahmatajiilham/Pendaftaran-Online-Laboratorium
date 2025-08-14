<?php
require_once 'config/conn.php';

echo "<h2>🔧 Fix Admin Login</h2>";

// Check if admin_user table exists
$check_table = "SHOW TABLES LIKE 'admin_user'";
$result = $conn->query($check_table);

if ($result->num_rows == 0) {
    echo "<p>❌ Tabel admin_user tidak ditemukan. Membuat tabel...</p>";
    
    // Create admin_user table
    $create_table = "CREATE TABLE admin_user (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($create_table)) {
        echo "<p>✅ Tabel admin_user berhasil dibuat</p>";
    } else {
        echo "<p>❌ Error membuat tabel: " . $conn->error . "</p>";
        exit();
    }
} else {
    echo "<p>✅ Tabel admin_user sudah ada</p>";
}

// Check if admin user exists
$check_admin = "SELECT id, username, password FROM admin_user WHERE username = 'admin'";
$result = $conn->query($check_admin);

if ($result->num_rows == 0) {
    echo "<p>❌ User admin tidak ditemukan. Membuat user admin...</p>";
    
    // Create admin user with hashed password
    $username = 'admin';
    $password = 'admin123';
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $insert_admin = "INSERT INTO admin_user (username, password) VALUES (?, ?)";
    $stmt = $conn->prepare($insert_admin);
    $stmt->bind_param("ss", $username, $hashed_password);
    
    if ($stmt->execute()) {
        echo "<p>✅ User admin berhasil dibuat</p>";
        echo "<p><strong>Username:</strong> admin</p>";
        echo "<p><strong>Password:</strong> admin123</p>";
    } else {
        echo "<p>❌ Error membuat user admin: " . $conn->error . "</p>";
    }
    $stmt->close();
} else {
    $admin = $result->fetch_assoc();
    echo "<p>✅ User admin sudah ada (ID: " . $admin['id'] . ")</p>";
    
    // Check if password is properly hashed
    if (password_verify('admin123', $admin['password'])) {
        echo "<p>✅ Password admin123 sudah benar dan ter-hash</p>";
    } else {
        echo "<p>❌ Password tidak cocok atau tidak ter-hash. Memperbaiki...</p>";
        
        // Update password with proper hash
        $new_password = 'admin123';
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        $update_password = "UPDATE admin_user SET password = ? WHERE username = 'admin'";
        $stmt = $conn->prepare($update_password);
        $stmt->bind_param("s", $hashed_password);
        
        if ($stmt->execute()) {
            echo "<p>✅ Password admin berhasil diperbaiki</p>";
            echo "<p><strong>Username:</strong> admin</p>";
            echo "<p><strong>Password:</strong> admin123</p>";
        } else {
            echo "<p>❌ Error memperbaiki password: " . $conn->error . "</p>";
        }
        $stmt->close();
    }
}

// Test login credentials
echo "<hr>";
echo "<h3>🧪 Test Login Credentials</h3>";

$test_username = 'admin';
$test_password = 'admin123';

$sql = "SELECT id, username, password FROM admin_user WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $test_username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $admin = $result->fetch_assoc();
    
    if (password_verify($test_password, $admin['password'])) {
        echo "<p>✅ <strong>LOGIN TEST BERHASIL!</strong></p>";
        echo "<p>Username: <code>admin</code></p>";
        echo "<p>Password: <code>admin123</code></p>";
        echo "<p>Hash di database: <code>" . substr($admin['password'], 0, 50) . "...</code></p>";
    } else {
        echo "<p>❌ Password verification gagal</p>";
        echo "<p>Password hash: " . $admin['password'] . "</p>";
    }
} else {
    echo "<p>❌ User admin tidak ditemukan</p>";
}

$stmt->close();

// Show all admin users
echo "<hr>";
echo "<h3>👥 Daftar Admin Users</h3>";

$all_admins = "SELECT id, username, created_at FROM admin_user";
$result = $conn->query($all_admins);

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10'>";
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
    echo "<p>Tidak ada admin user ditemukan</p>";
}

$conn->close();

echo "<hr>";
echo "<h3>🚀 Next Steps</h3>";
echo "<p>1. <a href='login.php'>🔐 Test Login</a> - Coba login dengan admin/admin123</p>";
echo "<p>2. <a href='dashboard.php'>📊 Dashboard</a> - Akses dashboard admin</p>";

echo "<p>3. <a href='index.php'>🏠 Home</a> - Kembali ke halaman utama</p>";
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; width: 100%; }
th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
th { background-color: #f2f2f2; }
code { background-color: #f4f4f4; padding: 2px 4px; border-radius: 3px; }
</style>
