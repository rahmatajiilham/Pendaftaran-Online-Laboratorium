<?php
session_start();
require_once 'config/conn.php';

// Redirect if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit();
}

$error_message = '';
$success_message = '';

// Process login form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize_input($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error_message = 'Username dan password harus diisi';
    } else {
        // Check credentials
        $sql = "SELECT id, username, password FROM admin_user WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $admin = $result->fetch_assoc();
            
            // Verify password
            if (password_verify($password, $admin['password'])) {
                // Set session variables
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                
                $success_message = 'Login berhasil! Mengalihkan ke dashboard...';
                header('refresh:2;url=dashboard.php');
            } else {
                $error_message = 'Username atau password salah';
            }
        } else {
            $error_message = 'Username atau password salah';
        }
        
        $stmt->close();
    }
}

// Check for URL parameters
if (isset($_GET['message'])) {
    $success_message = urldecode($_GET['message']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Laboratorium</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    

    
    <style>
        body {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .login-header {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            border-radius: 20px 20px 0 0;
        }
        
        .btn-admin-login {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-admin-login:hover {
            background: linear-gradient(135deg, #c82333 0%, #a71e2a 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(220, 53, 69, 0.3);
            color: white;
        }
        
        .form-control:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }
        
        .main-content {
            flex: 1;
            display: flex;
            align-items: center;
            margin-top: 0;
        }
        
        .logout-menu-container {
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .admin-icon {
            font-size: 4rem;
            color: #dc3545;
            margin-bottom: 20px;
        }
        
        .back-home {
            position: absolute;
            top: 20px;
            left: 20px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 10px 15px;
            border-radius: 25px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .back-home:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <!-- Back to Home Button -->
    <a href="home.php" class="back-home">
        <i class="fas fa-arrow-left me-2"></i>
        Kembali ke Home
    </a>
    
    <!-- React Notifications Container -->
    <div id="react-notifications"></div>

    <!-- Main Content Wrapper -->
    <div class="main-content">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5 col-lg-4">
                    <div class="card login-card">
                        <div class="card-header login-header text-center py-4">
                            <div class="admin-icon">
                                <i class="fas fa-user-shield"></i>
                            </div>
                            <h3 class="mb-0 fw-bold">
                                Admin Login
                            </h3>
                            <p class="mb-0 mt-2 opacity-75">
                                Akses Panel Administrator
                            </p>
                        </div>
                        <div class="card-body p-4">
                            <?php if (!empty($error_message)): ?>
                                <div class="alert alert-danger alert-dismissible fade show">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <?php echo $error_message; ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($success_message)): ?>
                                <div class="alert alert-success alert-dismissible fade show">
                                    <i class="fas fa-check-circle me-2"></i>
                                    <?php echo $success_message; ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>
                            
                            <form method="POST" action="admin_login.php">
                                <div class="mb-3">
                                    <label for="username" class="form-label fw-semibold">
                                        <i class="fas fa-user me-2 text-danger"></i>Username
                                    </label>
                                    <input type="text" class="form-control form-control-lg" 
                                           id="username" name="username" 
                                           placeholder="Masukkan username admin"
                                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                                           required>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="password" class="form-label fw-semibold">
                                        <i class="fas fa-lock me-2 text-danger"></i>Password
                                    </label>
                                    <input type="password" class="form-control form-control-lg" 
                                           id="password" name="password" 
                                           placeholder="Masukkan password"
                                           required>
                                </div>
                                
                                <div class="d-grid mb-3">
                                    <button type="submit" class="btn btn-admin-login btn-lg">
                                        <i class="fas fa-sign-in-alt me-2"></i>
                                        Login sebagai Admin
                                    </button>
                                </div>
                            </form>
                            
                            <hr class="my-4">
                            
                            <div class="text-center">
                                <h6 class="text-muted mb-3">Default Admin Credentials:</h6>
                                <div class="bg-light p-3 rounded">
                                    <small class="text-muted">
                                        <strong>Username:</strong> <code>admin</code><br>
                                        <strong>Password:</strong> <code>admin123</code>
                                    </small>
                                </div>
                            </div>
                            
                            <div class="mt-4 text-center">
                                <small class="text-muted">
                                    <i class="fas fa-question-circle me-1"></i>
                                    Butuh bantuan? 
                                    <a href="fix_admin_login.php" class="text-danger">Fix Admin Login</a>
                                </small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="text-center mt-4">
                        <div class="btn-group" role="group">
                            <a href="home.php" class="btn btn-outline-light">
                                <i class="fas fa-home me-1"></i>Home
                            </a>
                            <a href="user_form.php" class="btn btn-outline-light">
                                <i class="fas fa-user me-1"></i>User Portal
                            </a>
                            <a href="debug_login.php" class="btn btn-outline-light">
                                <i class="fas fa-bug me-1"></i>Debug
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    

    
    <script>
        // Global notification functions
        window.showSuccess = function(message) {
            if (window.showNotification) {
                window.showNotification(message, 'success');
            }
        };
        
        window.showError = function(message) {
            if (window.showNotification) {
                window.showNotification(message, 'danger');
            }
        };
        
        window.showInfo = function(message) {
            if (window.showNotification) {
                window.showNotification(message, 'info');
            }
        };
        
        window.showWarning = function(message) {
            if (window.showNotification) {
                window.showNotification(message, 'warning');
            }
        };
        
        // Auto-show notifications based on URL parameters
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            
            if (urlParams.get('success')) {
                showSuccess(decodeURIComponent(urlParams.get('success')));
            }
            
            if (urlParams.get('error')) {
                showError(decodeURIComponent(urlParams.get('error')));
            }
            
            if (urlParams.get('info')) {
                showInfo(decodeURIComponent(urlParams.get('info')));
            }
            
            if (urlParams.get('warning')) {
                showWarning(decodeURIComponent(urlParams.get('warning')));
            }
        });
    </script>
</body>
</html>
