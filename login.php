<?php
session_start();
require_once 'config/conn.php';

// Redirect if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit();
}

$error_message = '';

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
                
                header('Location: dashboard.php');
                exit();
            } else {
                $error_message = 'Username atau password salah';
            }
        } else {
            $error_message = 'Username atau password salah';
        }
        
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Laboratorium</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <!-- React & ReactDOM -->
    <script crossorigin src="https://unpkg.com/react@18/umd/react.development.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>

    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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

        .dropdown-menu.show {
            display: block;
            position: absolute;
            right: 0;
            top: 100%;
            min-width: 200px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .quick-actions {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        }

        .btn-outline-light:hover {
            background-color: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <!-- React Notifications Container -->
    <div id="react-notifications"></div>
    <!-- Main Content Wrapper -->
    <div class="main-content">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-4">
                <div class="card login-card border-0">
                    <div class="card-header login-header text-center py-4">
                        <h3 class="mb-0">
                            <i class="fas fa-user-shield me-2"></i>
                            Admin Login
                        </h3>
                        <p class="mb-0 mt-2">Laboratorium Pemeriksaan Air</p>
                    </div>
                    <div class="card-body p-4">
                        <?php if (!empty($error_message)): ?>
                            <div class="alert alert-danger" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <?php echo $error_message; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="username" class="form-label">
                                    <i class="fas fa-user me-2"></i>Username
                                </label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                            
                            <div class="mb-4">
                                <label for="password" class="form-label">
                                    <i class="fas fa-lock me-2"></i>Password
                                </label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-sign-in-alt me-2"></i>Login
                                </button>
                            </div>
                        </form>
                        
                        <hr class="my-4">
                        
                        <div class="text-center">
                            <a href="index.php" class="text-decoration-none">
                                <i class="fas fa-arrow-left me-2"></i>Kembali ke Beranda
                            </a>
                        </div>
                        
                        <!-- Default credentials info (remove in production) -->
                        <div class="mt-4">
                            <div class="alert alert-info" role="alert">
                                <small>
                                    <strong>Default Login:</strong><br>
                                    Username: admin<br>
                                    Password: admin123
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- React Components -->
    <script src="js/react-menu-simple.js"></script>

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
