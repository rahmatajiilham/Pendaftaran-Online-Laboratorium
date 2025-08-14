<?php
session_start();
require_once 'config/conn.php';

// Check if user is logged in
$is_admin = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
$user_name = $is_admin ? $_SESSION['admin_username'] : 'User';
$user_type = $is_admin ? 'admin' : 'user';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>App Info - Laboratorium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

    <!-- React & ReactDOM -->
    <script crossorigin src="https://unpkg.com/react@18/umd/react.development.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>
</head>

<body class="bg-light">
    <!-- React Logout Menu Container -->
    <div id="react-logout-menu"
        data-user-type="<?php echo $user_type; ?>"
        data-user-name="<?php echo htmlspecialchars($user_name); ?>">
    </div>

    <!-- React Notifications Container -->
    <div id="react-notifications"></div>
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Header -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white text-center py-4">
                        <h1 class="mb-0">
                            <i class="fas fa-flask me-3"></i>
                            PERMINTAAN PEMERIKSAAN – PENDAFTARAN ONLINE LABORATORIUM
                        </h1>
                        <p class="mb-0 mt-2">Aplikasi Web Lengkap dengan PHP + MySQL</p>
                    </div>
                    <div class="card-body text-center">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="text-primary">
                                    <i class="fas fa-code fa-3x mb-3"></i>
                                    <h5>Native PHP</h5>
                                    <p class="text-muted">Backend dengan PHP murni tanpa framework</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-success">
                                    <i class="fas fa-database fa-3x mb-3"></i>
                                    <h5>MySQL Database</h5>
                                    <p class="text-muted">Database relational dengan keamanan tinggi</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-info">
                                    <i class="fas fa-mobile-alt fa-3x mb-3"></i>
                                    <h5>Responsive Design</h5>
                                    <p class="text-muted">Bootstrap 5 dengan desain modern</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Access -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-rocket me-2"></i>Quick Access</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="text-primary">👤 User Area</h5>
                                <div class="d-grid gap-2">
                                    <a href="index.php" class="btn btn-outline-primary">
                                        <i class="fas fa-file-alt me-2"></i>Form Pendaftaran
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-danger">🔐 Admin Area</h5>
                                <div class="d-grid gap-2">
                                    <a href="login.php" class="btn btn-outline-danger">
                                        <i class="fas fa-sign-in-alt me-2"></i>Login Admin
                                    </a>
                                    <a href="dashboard.php" class="btn btn-outline-secondary">
                                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                                    </a>
                                    <a href="statistics.php" class="btn btn-outline-info">
                                        <i class="fas fa-chart-bar me-2"></i>Statistik
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Features -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="fas fa-user me-2"></i>Fitur User</h5>
                            </div>
                            <div class="card-body">
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-check text-success me-2"></i>Form pendaftaran lengkap</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Upload KTP (PDF/JPG/PNG)</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Email konfirmasi otomatis</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Validasi form real-time</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Date picker untuk tanggal</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Parameter pemeriksaan lengkap</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Responsive design</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header bg-danger text-white">
                                <h5 class="mb-0"><i class="fas fa-user-shield me-2"></i>Fitur Admin</h5>
                            </div>
                            <div class="card-body">
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-check text-success me-2"></i>Login sistem dengan session</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Dashboard dengan statistik</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Filter dan pencarian data</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Export ke Excel</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Grafik statistik</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Manajemen status</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Reset password</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Technical Info -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-cogs me-2"></i>Teknologi yang Digunakan</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <h6 class="text-primary">Frontend</h6>
                                <ul class="list-unstyled">
                                    <li>• HTML5</li>
                                    <li>• CSS3 + Bootstrap 5</li>
                                    <li>• JavaScript (ES6+)</li>
                                    <li>• Font Awesome 6</li>
                                    <li>• Chart.js</li>
                                </ul>
                            </div>
                            <div class="col-md-4">
                                <h6 class="text-success">Backend</h6>
                                <ul class="list-unstyled">
                                    <li>• PHP 7.4+ (Native)</li>
                                    <li>• MySQL 5.7+</li>
                                    <li>• Session Management</li>
                                    <li>• File Upload System</li>
                                    <li>• Email System</li>
                                </ul>
                            </div>
                            <div class="col-md-4">
                                <h6 class="text-warning">Security</h6>
                                <ul class="list-unstyled">
                                    <li>• Password Hashing</li>
                                    <li>• SQL Injection Protection</li>
                                    <li>• File Upload Validation</li>
                                    <li>• Input Sanitization</li>
                                    <li>• .htaccess Protection</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Testing Tools -->
                <div class="card mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0"><i class="fas fa-tools me-2"></i>Testing & Development Tools</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="d-grid">
                                    <a href="test_connection.php" class="btn btn-outline-primary">
                                        <i class="fas fa-plug me-2"></i>Test Connection
                                    </a>
                                </div>
                                <small class="text-muted">Test database dan konfigurasi sistem</small>
                            </div>
                            <div class="col-md-4">
                                <div class="d-grid">
                                    <a href="add_sample_data.php" class="btn btn-outline-success">
                                        <i class="fas fa-database me-2"></i>Add Sample Data
                                    </a>
                                </div>
                                <small class="text-muted">Tambahkan data sample untuk testing</small>
                            </div>
                            <div class="col-md-4">
                                <div class="d-grid">
                                    <a href="cleanup.php" class="btn btn-outline-danger">
                                        <i class="fas fa-broom me-2"></i>Cleanup System
                                    </a>
                                </div>
                                <small class="text-muted">Bersihkan data testing</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Login Info -->
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h4 class="mb-0"><i class="fas fa-key me-2"></i>Login Admin Default</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Username:</h6>
                                <code class="bg-light p-2 rounded">admin</code>
                            </div>
                            <div class="col-md-6">
                                <h6>Password:</h6>
                                <code class="bg-light p-2 rounded">admin123</code>
                            </div>
                        </div>
                        <div class="alert alert-warning mt-3 mb-0">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Penting:</strong> Segera ubah password default setelah login pertama!
                        </div>
                    </div>
                </div>

                <!-- Documentation -->
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-book me-2"></i>Dokumentasi</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6><i class="fas fa-file-alt me-2"></i>README.md</h6>
                                <p class="text-muted">Dokumentasi lengkap aplikasi dan fitur</p>
                            </div>
                            <div class="col-md-6">
                                <h6><i class="fas fa-download me-2"></i>INSTALLATION_GUIDE.md</h6>
                                <p class="text-muted">Panduan instalasi step-by-step</p>
                            </div>
                        </div>
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            Baca dokumentasi lengkap untuk panduan instalasi dan penggunaan aplikasi.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <div class="container">
            <p class="mb-0">
                <i class="fas fa-flask me-2"></i>
                Permintaan Pemeriksaan Laboratorium v1.0.0 -
                Dibuat dengan ❤️ menggunakan PHP + MySQL
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- React Components -->
    <script src="js/react-menu-simple.js"></script>

    <script>
        // Show welcome message
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                if (window.showInfo) {
                    showInfo('Selamat datang di halaman informasi aplikasi!');
                }
            }, 1000);
        });
    </script>
</body>

</html>