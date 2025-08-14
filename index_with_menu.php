<?php
session_start();
require_once 'config/conn.php';

// Check if user is logged in as admin
$is_admin = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
$user_name = $is_admin ? $_SESSION['admin_username'] : 'User';
$user_type = $is_admin ? 'admin' : 'user';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permintaan Pemeriksaan - Pendaftaran Online Laboratorium</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
    
    <!-- React & ReactDOM -->
    <script crossorigin src="https://unpkg.com/react@18/umd/react.development.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>
    
    <style>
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
        
        .dropdown-item.text-danger:hover {
            background-color: #f8d7da;
            color: #721c24 !important;
        }
        
        .dropdown-item.text-info:hover {
            background-color: #d1ecf1;
            color: #0c5460 !important;
        }
        
        .main-content {
            margin-top: 0;
        }
        
        .demo-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 15px;
            padding: 20px;
            margin: 20px 0;
            border-left: 5px solid #667eea;
        }
    </style>
</head>
<body>
    <!-- React Logout Menu Container -->
    <div id="react-logout-menu" 
         data-user-type="<?php echo $user_type; ?>" 
         data-user-name="<?php echo htmlspecialchars($user_name); ?>">
    </div>
    
    <!-- React Notifications Container -->
    <div id="react-notifications"></div>

    <!-- Main Content Wrapper -->
    <div class="main-content">
        <div class="container-fluid bg-primary text-white py-3">
            <div class="container">
                <h1 class="text-center mb-0">
                    <i class="fas fa-flask me-2"></i>
                    PERMINTAAN PEMERIKSAAN – PENDAFTARAN ONLINE LABORATORIUM
                </h1>
                <p class="text-center mt-2 mb-0">
                    <i class="fas fa-react me-2"></i>
                    Enhanced with React Components
                </p>
            </div>
        </div>

        <!-- Demo Section for React Features -->
        <div class="container my-4">
            <div class="demo-section">
                <h3 class="text-primary mb-3">
                    <i class="fas fa-rocket me-2"></i>React Features Demo
                </h3>
                <div class="row">
                    <div class="col-md-6">
                        <h5><i class="fas fa-bell me-2"></i>Notification System</h5>
                        <p>Test React notification system dengan tombol di bawah:</p>
                        <div class="btn-group mb-3">
                            <button class="btn btn-success btn-sm" onclick="showSuccess('Operasi berhasil!')">
                                <i class="fas fa-check me-1"></i>Success
                            </button>
                            <button class="btn btn-danger btn-sm" onclick="showError('Terjadi kesalahan!')">
                                <i class="fas fa-times me-1"></i>Error
                            </button>
                            <button class="btn btn-info btn-sm" onclick="showInfo('Informasi penting!')">
                                <i class="fas fa-info me-1"></i>Info
                            </button>
                            <button class="btn btn-warning btn-sm" onclick="showWarning('Peringatan!')">
                                <i class="fas fa-exclamation me-1"></i>Warning
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h5><i class="fas fa-user-circle me-2"></i>Logout Menu</h5>
                        <p>Menu logout dengan React di bagian atas halaman menampilkan:</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-clock text-primary me-2"></i>Real-time clock</li>
                            <li><i class="fas fa-user text-success me-2"></i>User information</li>
                            <li><i class="fas fa-cog text-warning me-2"></i>Quick actions</li>
                            <li><i class="fas fa-sign-out-alt text-danger me-2"></i>Logout functionality</li>
                        </ul>
                    </div>
                </div>
                
                <div class="alert alert-info mt-3">
                    <i class="fas fa-lightbulb me-2"></i>
                    <strong>Tips:</strong> Klik pada nama user di pojok kanan atas untuk melihat dropdown menu React!
                </div>
            </div>
        </div>

        <!-- Navigation Cards -->
        <div class="container my-4">
            <div class="row">
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i>Form Pendaftaran</h5>
                        </div>
                        <div class="card-body">
                            <p>Formulir permintaan pemeriksaan laboratorium untuk user.</p>
                            <a href="index.php" class="btn btn-success">
                                <i class="fas fa-arrow-right me-2"></i>Buka Form
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-header bg-danger text-white">
                            <h5 class="mb-0"><i class="fas fa-sign-in-alt me-2"></i>Admin Panel</h5>
                        </div>
                        <div class="card-body">
                            <p>Login ke admin panel untuk mengelola permintaan.</p>
                            <?php if ($is_admin): ?>
                                <a href="dashboard.php" class="btn btn-danger">
                                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                                </a>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-danger">
                                    <i class="fas fa-sign-in-alt me-2"></i>Login Admin
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi</h5>
                        </div>
                        <div class="card-body">
                            <p>Informasi lengkap tentang aplikasi dan fitur.</p>
                            <a href="app_info.php" class="btn btn-info">
                                <i class="fas fa-info me-2"></i>App Info
                            </a>
                            <a href="test_connection.php" class="btn btn-outline-info">
                                <i class="fas fa-plug me-2"></i>Test Connection
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Information -->
        <div class="container my-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Status Aplikasi</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="fas fa-user me-2"></i>Status User:</h6>
                            <?php if ($is_admin): ?>
                                <span class="badge bg-success">
                                    <i class="fas fa-shield-alt me-1"></i>
                                    Logged in as Admin (<?php echo htmlspecialchars($user_name); ?>)
                                </span>
                            <?php else: ?>
                                <span class="badge bg-secondary">
                                    <i class="fas fa-user me-1"></i>
                                    Guest User
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="fas fa-react me-2"></i>React Status:</h6>
                            <span class="badge bg-info">
                                <i class="fas fa-check me-1"></i>
                                React Components Loaded
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-dark text-white text-center py-3 mt-5">
            <div class="container">
                <p class="mb-0">
                    <i class="fas fa-flask me-2"></i>
                    Laboratorium Pemeriksaan Air v1.0.0 - Enhanced with React
                </p>
            </div>
        </footer>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- React Components -->
    <script src="js/react-menu-simple.js"></script>
    
    <!-- Custom JS -->
    <script src="js/script.js"></script>
    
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
            
            // Show welcome message
            setTimeout(function() {
                showInfo('Selamat datang! Menu logout React tersedia di pojok kanan atas.');
            }, 1000);
        });
    </script>
</body>
</html>
