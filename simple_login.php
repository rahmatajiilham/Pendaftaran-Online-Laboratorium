<?php
session_start();
require_once 'config/conn.php';

// Redirect if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit();
}

$error_message = '';
$debug_info = [];

// Process login form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    $debug_info[] = "POST data received";
    $debug_info[] = "Username: '$username'";
    $debug_info[] = "Password length: " . strlen($password);
    
    if (empty($username) || empty($password)) {
        $error_message = 'Username dan password harus diisi';
        $debug_info[] = "Empty username or password";
    } else {
        // Check credentials - simple version without sanitize_input
        $sql = "SELECT id, username, password FROM admin_user WHERE username = ?";
        $stmt = $conn->prepare($sql);
        
        if (!$stmt) {
            $error_message = 'Database prepare error: ' . $conn->error;
            $debug_info[] = "Prepare failed: " . $conn->error;
        } else {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            
            $debug_info[] = "Query executed, rows found: " . $result->num_rows;
            
            if ($result->num_rows == 1) {
                $admin = $result->fetch_assoc();
                $debug_info[] = "Admin found: ID=" . $admin['id'] . ", Username=" . $admin['username'];
                $debug_info[] = "Password hash: " . substr($admin['password'], 0, 20) . "...";
                
                // Verify password
                if (password_verify($password, $admin['password'])) {
                    $debug_info[] = "Password verification successful";
                    
                    // Set session variables
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_username'] = $admin['username'];
                    
                    $debug_info[] = "Session variables set";
                    $debug_info[] = "Redirecting to dashboard...";
                    
                    // Add a small delay to see debug info
                    if (isset($_GET['debug'])) {
                        echo "<h2>🎉 LOGIN SUCCESSFUL!</h2>";
                        echo "<p>Redirecting to dashboard in 3 seconds...</p>";
                        echo "<ul>";
                        foreach ($debug_info as $info) {
                            echo "<li>$info</li>";
                        }
                        echo "</ul>";
                        echo "<script>setTimeout(function(){ window.location.href = 'dashboard.php'; }, 3000);</script>";
                        exit();
                    }
                    
                    header('Location: dashboard.php');
                    exit();
                } else {
                    $error_message = 'Username atau password salah (password verification failed)';
                    $debug_info[] = "Password verification failed";
                    
                    // Test with manual hash
                    $test_hash = password_hash($password, PASSWORD_DEFAULT);
                    $debug_info[] = "Test hash created: " . substr($test_hash, 0, 20) . "...";
                    $debug_info[] = "Test verify: " . (password_verify($password, $test_hash) ? 'SUCCESS' : 'FAILED');
                }
            } else {
                $error_message = 'Username atau password salah (user not found)';
                $debug_info[] = "User not found in database";
            }
            
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Login - Laboratorium</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }
        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0;
        }
        .debug-info {
            background: #f8f9fa;
            border-radius: 5px;
            padding: 10px;
            margin: 10px 0;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card login-card">
                    <div class="card-header login-header text-center py-4">
                        <h3 class="mb-0">
                            <i class="fas fa-flask me-2"></i>
                            Simple Login Test
                        </h3>
                    </div>
                    <div class="card-body p-4">
                        <?php if (!empty($error_message)): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <?php echo $error_message; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($debug_info)): ?>
                            <div class="debug-info">
                                <strong>Debug Info:</strong>
                                <ul class="mb-0 mt-2">
                                    <?php foreach ($debug_info as $info): ?>
                                        <li><?php echo htmlspecialchars($info); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="simple_login.php?debug=1">
                            <div class="mb-3">
                                <label for="username" class="form-label">
                                    <i class="fas fa-user me-2"></i>Username
                                </label>
                                <input type="text" class="form-control" id="username" name="username" 
                                       value="admin" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">
                                    <i class="fas fa-lock me-2"></i>Password
                                </label>
                                <input type="password" class="form-control" id="password" name="password" 
                                       value="admin123" required>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-sign-in-alt me-2"></i>Login
                                </button>
                            </div>
                        </form>
                        
                        <hr>
                        <div class="text-center">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Default: admin / admin123
                            </small>
                        </div>
                        
                        <div class="mt-3">
                            <a href="debug_login.php" class="btn btn-outline-info btn-sm">
                                <i class="fas fa-bug me-1"></i>Debug Info
                            </a>
                            <a href="fix_admin_login.php" class="btn btn-outline-warning btn-sm">
                                <i class="fas fa-wrench me-1"></i>Fix Admin
                            </a>
                            <a href="login.php" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-arrow-left me-1"></i>Original Login
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
