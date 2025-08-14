<?php
session_start();
require_once 'config/conn.php';

// Check if already logged in
$is_admin = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
$admin_username = $is_admin ? $_SESSION['admin_username'] : null;
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Home - PERMINTAAN PEMERIKSAAN PENDAFTARAN ONLINE LABORATORIUM</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <!-- React & ReactDOM -->
    <script crossorigin src="https://unpkg.com/react@18/umd/react.development.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>


    <style>
        body {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 50%, #9b59b6 100%);
            min-height: 100vh;
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background:
                radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(120, 219, 255, 0.2) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        .hero-section {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow:
                0 32px 64px rgba(0, 0, 0, 0.12),
                0 16px 32px rgba(0, 0, 0, 0.08),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.3);
            margin: 20px 0;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            animation: shimmer 3s ease-in-out infinite;
        }

        @keyframes shimmer {
            0% {
                left: -100%;
            }

            100% {
                left: 100%;
            }
        }

        .access-cards {
            margin: 3rem 0;
        }

        .access-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(25px);
            border-radius: 28px;
            padding: 3rem;
            margin-bottom: 2rem;
            box-shadow:
                0 32px 64px rgba(0, 0, 0, 0.15),
                0 16px 32px rgba(0, 0, 0, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.4);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .access-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.6s;
        }

        .access-card:hover::before {
            left: 100%;
        }

        .access-card:hover {
            transform: translateY(-16px) scale(1.03);
            box-shadow:
                0 48px 96px rgba(0, 0, 0, 0.25),
                0 24px 48px rgba(0, 0, 0, 0.15),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
        }

        .card-icon {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            font-size: 2.5rem;
            color: white;
            position: relative;
            box-shadow:
                0 16px 32px rgba(0, 0, 0, 0.25),
                0 8px 16px rgba(0, 0, 0, 0.15),
                inset 0 2px 4px rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }

        .access-card:hover .card-icon {
            transform: scale(1.1) rotateY(10deg);
            box-shadow:
                0 24px 48px rgba(0, 0, 0, 0.3),
                0 12px 24px rgba(0, 0, 0, 0.2),
                inset 0 2px 4px rgba(255, 255, 255, 0.3);
        }

        .admin-icon {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        }

        .user-icon {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        }

        .login-icon {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            position: relative;
        }

        .login-icon::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #667eea, #764ba2, #f093fb, #667eea);
            border-radius: 50%;
            z-index: -1;
            animation: rotate 3s linear infinite;
        }

        @keyframes rotate {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .card-title {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            color: #2c3e50;
            text-align: center;
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
        }

        .card-description {
            color: #6c757d;
            margin-bottom: 1.5rem;
            line-height: 1.6;
            font-size: 1rem;
            text-align: center;
        }

        .card-features {
            margin-bottom: 2rem;
            text-align: left;
        }

        .card-features small {
            display: block;
            margin-bottom: 0.8rem;
            color: #495057;
            font-weight: 500;
            line-height: 1.4;
        }

        .btn {
            padding: 14px 28px;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
            width: 100%;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-admin {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
        }

        .btn-admin:hover {
            background: linear-gradient(135deg, #c82333 0%, #a71e2a 100%);
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(220, 53, 69, 0.3);
            color: white;
            text-decoration: none;
        }

        .btn-user {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }

        .btn-user:hover {
            background: linear-gradient(135deg, #20c997 0%, #17a2b8 100%);
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(40, 167, 69, 0.3);
            color: white;
            text-decoration: none;
        }

        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #f093fb 0%, #764ba2 50%, #667eea 100%);
            transform: translateY(-3px);
            box-shadow:
                0 20px 40px rgba(102, 126, 234, 0.4),
                0 10px 20px rgba(240, 147, 251, 0.3);
            color: white;
            text-decoration: none;
        }

        .btn-login::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s;
        }

        .btn-login:hover::after {
            left: 100%;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 2rem;
            margin: 1rem 0;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow:
                0 16px 32px rgba(0, 0, 0, 0.1),
                0 8px 16px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow:
                0 24px 48px rgba(0, 0, 0, 0.15),
                0 12px 24px rgba(0, 0, 0, 0.1);
        }

        .logout-menu-container {
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .status-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(40, 167, 69, 0.95);
            backdrop-filter: blur(10px);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .admin-status {
            background: rgba(220, 53, 69, 0.95);
        }

        /* Animation for page load */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s ease forwards;
        }

        .fade-in:nth-child(1) {
            animation-delay: 0.1s;
        }

        .fade-in:nth-child(2) {
            animation-delay: 0.2s;
        }

        .fade-in:nth-child(3) {
            animation-delay: 0.3s;
        }

        .fade-in:nth-child(4) {
            animation-delay: 0.4s;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-section {
                padding: 3rem 1.5rem;
                margin: 1rem 0;
            }

            .access-card {
                margin-bottom: 1.5rem;
                padding: 2rem 1.5rem;
            }

            .card-icon {
                width: 70px;
                height: 70px;
                font-size: 1.8rem;
            }

            .card-title {
                font-size: 1.5rem;
            }

            .status-badge {
                position: relative;
                top: auto;
                right: auto;
                display: inline-block;
                margin-bottom: 1rem;
            }
        }

        @media (max-width: 576px) {
            .hero-section {
                padding: 2rem 1rem;
            }

            .access-card {
                padding: 1.5rem;
            }

            .card-features small {
                font-size: 0.9rem;
            }
        }

        /* Enhanced interactions */
        .btn:active {
            transform: translateY(0) scale(0.98);
        }

        .card-features small:hover {
            color: #28a745;
            transform: translateX(4px);
            transition: all 0.3s ease;
        }

        .container {
            position: relative;
            z-index: 1;
        }

        /* Professional floating elements */
        .floating-element {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            animation: float 6s ease-in-out infinite;
        }

        .floating-element:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }

        .floating-element:nth-child(2) {
            width: 120px;
            height: 120px;
            top: 70%;
            right: 10%;
            animation-delay: 2s;
        }

        .floating-element:nth-child(3) {
            width: 60px;
            height: 60px;
            top: 40%;
            left: 80%;
            animation-delay: 4s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(180deg);
            }
        }

        /* Location & Contact Styling */
        .location-card {
            transition: all 0.3s ease;
            border: 1px solid #e9ecef;
        }

        .location-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border-color: #007bff;
        }

        .contact-item {
            transition: all 0.3s ease;
            padding: 0.5rem;
            border-radius: 8px;
        }

        .contact-item:hover {
            background: rgba(0, 123, 255, 0.05);
            transform: translateX(5px);
        }

        .contact-icon {
            transition: all 0.3s ease;
        }

        .contact-item:hover .contact-icon {
            transform: scale(1.1);
        }

        /* Google Maps Button Styling */
        .btn-maps {
            background: linear-gradient(135deg, #4285f4 0%, #34a853 100%);
            border: none;
            color: white;
            transition: all 0.3s ease;
        }

        .btn-maps:hover {
            background: linear-gradient(135deg, #3367d6 0%, #2d8f47 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(66, 133, 244, 0.3);
            color: white;
        }

        /* Enhanced Footer */
        footer {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%) !important;
        }

        footer .btn-outline-light:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.3);
            transform: translateY(-1px);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .location-card {
                text-align: center;
            }

            .contact-item {
                justify-content: center;
                text-align: center;
            }
        }
    </style>
</head>

<body>
    <!-- React Logout Menu Container -->
    <div id="react-logout-menu"
        data-user-type="<?php echo $is_admin ? 'admin' : 'user'; ?>"
        data-user-name="<?php echo $is_admin ? htmlspecialchars($admin_username) : 'User'; ?>">
    </div>

    <!-- React Notifications Container -->
    <div id="react-notifications"></div>

    <!-- Main Content -->
    <div class="container py-4">
        <!-- Hero Section -->
        <div class="hero-section p-5 text-center">
            <?php if ($is_admin): ?>
                <div class="status-badge admin-status">
                    <i class="fas fa-shield-alt me-1"></i>
                    Logged in as Admin: <?php echo htmlspecialchars($admin_username); ?>
                </div>
            <?php endif; ?>

            <div class="mb-4">
                <i class="fas fa-flask text-primary" style="font-size: 5rem;"></i>
            </div>
            <h1 class="display-4 fw-bold text-primary mb-3">
                PERMINTAAN PEMERIKSAAN PENDAFTARAN ONLINE LABORATORIUM
            </h1>
            <p class="lead text-muted mb-4">
                Sistem Permintaan Pemeriksaan Air - Pendaftaran Online
            </p>
            <p class="text-muted">
                Pilih jenis akses sesuai dengan kebutuhan Anda
            </p>
        </div>

        <!-- Unified Access Card -->
        <div class="access-cards">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8 mb-4">
                    <div class="access-card fade-in">
                        <div class="card-icon login-icon">
                            <i class="fas fa-sign-in-alt"></i>
                        </div>
                        <!-- UPDATED: Changed from Portal Login to Masuk atau Buat Akun -->
                        <h3 class="card-title" style="color: #667eea;">Masuk atau Buat Akun</h3>
                        <p class="card-description">
                            Masuk ke sistem untuk mengakses layanan laboratorium.
                            Admin dan pengguna dapat masuk melalui menu yang sama.
                        </p>

                        <div class="card-features">
                            <small>
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Form permintaan online yang mudah
                            </small>
                            <small>
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Upload dokumen KTP digital
                            </small>
                            <small>
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Dashboard admin untuk pengelolaan sistem
                            </small>
                            <small>
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Konfirmasi email otomatis
                            </small>
                        </div>

                        <?php if ($is_admin): ?>
                            <a href="dashboard.php" class="btn btn-login">
                                <i class="fas fa-tachometer-alt"></i>
                                Buka Dashboard Admin
                            </a>
                        <?php else: ?>
                            <a href="auth_login.php" class="btn btn-login">
                                <i class="fas fa-sign-in-alt"></i>
                                Masuk atau Buat Akun
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="row mt-5">
            <div class="col-12">
                <h2 class="text-center text-white mb-4">
                    <i class="fas fa-star me-2"></i>
                    Fitur Unggulan
                </h2>
            </div>

            <div class="col-md-4">
                <div class="feature-card text-center">
                    <i class="fas fa-upload text-primary mb-3" style="font-size: 2rem;"></i>
                    <h5>Upload Dokumen</h5>
                    <p class="text-muted small">
                        Upload file KTP dengan validasi otomatis dan penyimpanan aman
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card text-center">
                    <i class="fas fa-envelope text-primary mb-3" style="font-size: 2rem;"></i>
                    <h5>Email Otomatis</h5>
                    <p class="text-muted small">
                        Konfirmasi dan update status dikirim otomatis ke email Anda
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card text-center">
                    <i class="fas fa-chart-line text-primary mb-3" style="font-size: 2rem;"></i>
                    <h5>Statistik Real-time</h5>
                    <p class="text-muted small">
                        Dashboard admin dengan statistik dan grafik real-time
                    </p>
                </div>
            </div>
        </div>

        <!-- Quick Access -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="hero-section p-4 text-center">
                    <h4 class="text-primary mb-3">
                        <i class="fas fa-rocket me-2"></i>
                        Quick Access
                    </h4>
                    <div class="btn-group flex-wrap" role="group">
                        <a href="index.php" class="btn btn-primary">
                            <i class="fas fa-flask me-1"></i>
                            Buat Permintaan
                        </a>
                        <a href="check_status.php" class="btn btn-success">
                            <i class="fas fa-search me-1"></i>
                            Cek Status
                        </a>
                        <a href="app_info.php" class="btn btn-outline-primary">
                            <i class="fas fa-info-circle me-1"></i>
                            Info Aplikasi
                        </a>
                        <a href="test_connection.php" class="btn btn-outline-success">
                            <i class="fas fa-plug me-1"></i>
                            Test Koneksi
                        </a>
                        <a href="test_react.html" class="btn btn-outline-info">
                            <i class="fas fa-react me-1"></i>
                            Test React
                        </a>
                        <?php if ($is_admin): ?>
                            <a href="statistics.php" class="btn btn-outline-warning">
                                <i class="fas fa-chart-bar me-1"></i>
                                Statistik
                            </a>
                            <a href="logout.php" class="btn btn-outline-danger">
                                <i class="fas fa-sign-out-alt me-1"></i>
                                Logout
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact & Location Section -->
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-gradient text-white text-center py-4">
                        <h4 class="mb-0">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Lokasi & Kontak Laboratorium
                        </h4>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-building me-2"></i>Alamat Laboratorium
                                </h5>
                                <div class="location-card p-3 bg-light rounded-3 mb-3">
                                    <div class="d-flex align-items-start">
                                        <i class="fas fa-map-marker-alt text-danger me-3 mt-1" style="font-size: 1.2rem;"></i>
                                        <div class="flex-grow-1">
                                            <p class="mb-2 fw-medium">
                                                Jl.Brigjend Katamso No 70<br>
                                                Purworejo 54114
                                            </p>
                                            <button class="btn btn-primary btn-sm" onclick="openGoogleMaps()" title="Buka Lokasi di Google Maps">
                                                <i class="fas fa-map-marker-alt me-2"></i>
                                                Buka Lokasi di Maps
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-phone me-2"></i>Informasi Kontak
                                </h5>
                                <div class="contact-info">
                                    <div class="contact-item d-flex align-items-center mb-3">
                                        <div class="contact-icon bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="fab fa-whatsapp"></i>
                                        </div>
                                        <div>
                                            <div class="fw-medium">WhatsApp</div>
                                            <a href="https://wa.me/6281234567890" class="text-success text-decoration-none" target="_blank">
                                                +62 812-3456-7890
                                            </a>
                                        </div>
                                    </div>
                                    <div class="contact-item d-flex align-items-center mb-3">
                                        <div class="contact-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="fas fa-phone"></i>
                                        </div>
                                        <div>
                                            <div class="fw-medium">Telepon</div>
                                            <a href="tel:+62275123456" class="text-primary text-decoration-none">
                                                (0275) 123-456
                                            </a>
                                        </div>
                                    </div>
                                    <div class="contact-item d-flex align-items-center mb-3">
                                        <div class="contact-icon bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="fas fa-envelope"></i>
                                        </div>
                                        <div>
                                            <div class="fw-medium">Email</div>
                                            <a href="mailto:info@labpurworejo.com" class="text-info text-decoration-none">
                                                labkesdapwr@gmail.com
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Operating Hours -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6 class="mb-2">
                                                <i class="fas fa-clock me-2"></i>Jam Operasional
                                            </h6>
                                            <ul class="list-unstyled mb-0">
                                                <li><strong>Senin - Jumat:</strong> 07:30 - 15:00 WIB</li>
                                            </ul>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="mb-2">
                                                <i class="fas fa-info-circle me-2"></i>Catatan Penting
                                            </h6>
                                            <ul class="list-unstyled mb-0">
                                                <li>• Pendaftaran online 24/7</li>
                                                <li>• Sampling dapat dijadwalkan</li>
                                                <li>• Hasil tersedia dalam 3-5 hari kerja</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center text-white py-4 mt-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h6 class="fw-bold">Permintaan Pemeriksaan Pendaftaran Online Laboratorium</h6>
                    <p class="small mb-0">Sistem Permintaan Pemeriksaan Air</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h6 class="fw-bold">Lokasi</h6>
                    <p class="small mb-1">Jl.Brigjend Katamso No 70</p>
                    <p class="small mb-1">Purworejo 54114</p>
                    <button class="btn btn-outline-light btn-sm" onclick="openGoogleMaps()">
                        <i class="fas fa-map-marker-alt me-1"></i>Maps
                    </button>
                </div>
                <div class="col-md-4 mb-3">
                    <h6 class="fw-bold">Kontak</h6>
                    <p class="small mb-1">
                        <i class="fab fa-whatsapp me-1"></i>
                        <a href="https://wa.me/6281234567890" class="text-white text-decoration-none">+62 812-3456-7890</a>
                    </p>
                    <p class="small mb-0">
                        <i class="fas fa-envelope me-1"></i>
                        <a href="mailto:labkesdapwr@gmail.com" class="text-white text-decoration-none">labkesdapwr@gmail.com</a>
                    </p>
                </div>
            </div>
            <hr class="my-3">
            <p class="mb-0">
                <i class="fas fa-flask me-2"></i>
                Permintaan Pemeriksaan Pendaftaran Online Laboratorium v2.0.0 
            </p>
            <small class="text-white-50">
                &copy; 2024 All rights reserved.
            </small>
        </div>
    </footer>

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
            } else if (urlParams.get('error')) {
                showError(decodeURIComponent(urlParams.get('error')));
            } else if (urlParams.get('info')) {
                showInfo(decodeURIComponent(urlParams.get('info')));
            } else if (urlParams.get('warning')) {
                showWarning(decodeURIComponent(urlParams.get('warning')));
            } else {
                // Show welcome message only if no URL parameters
                setTimeout(function() {
                    showInfo('Selamat datang! Pilih jenis akses sesuai kebutuhan Anda.');
                }, 1000);
            }
        });

        // Google Maps Integration
        function openGoogleMaps() {
            const googleMapsUrl = "https://maps.app.goo.gl/S2H7j3y5QvCFqcsW7";

            // Show notification
            if (window.showInfo) {
                showInfo('Membuka Google Maps...');
            }

            // Open in new tab
            window.open(googleMapsUrl, '_blank');
        }

        // Contact Actions
        function openWhatsApp() {
            const phoneNumber = "6281234567890";
            const message = "Halo, saya ingin menanyakan tentang layanan pemeriksaan air di laboratorium.";
            const whatsappUrl = `https://wa.me/${phoneNumber}?text=${encodeURIComponent(message)}`;

            if (window.showInfo) {
                showInfo('Membuka WhatsApp...');
            }

            window.open(whatsappUrl, '_blank');
        }

        function callPhone() {
            const phoneNumber = "+62275123456";
            window.location.href = `tel:${phoneNumber}`;

            if (window.showInfo) {
                showInfo('Membuka aplikasi telepon...');
            }
        }

        function sendEmail() {
            const email = "info@labpurworejo.com";
            const subject = "Pertanyaan tentang Layanan Laboratorium";
            const body = "Halo,\n\nSaya ingin menanyakan tentang layanan pemeriksaan air di laboratorium.\n\nTerima kasih.";
            const mailtoUrl = `mailto:${email}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;

            window.location.href = mailtoUrl;

            if (window.showInfo) {
                showInfo('Membuka aplikasi email...');
            }
        }

        // Enhanced contact interactions
        document.addEventListener('DOMContentLoaded', function() {
            // Add click events to contact links
            const whatsappLinks = document.querySelectorAll('a[href*="wa.me"]');
            whatsappLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    if (window.showSuccess) {
                        showSuccess('Menghubungkan ke WhatsApp...');
                    }
                });
            });

            const phoneLinks = document.querySelectorAll('a[href^="tel:"]');
            phoneLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    if (window.showInfo) {
                        showInfo('Membuka aplikasi telepon...');
                    }
                });
            });

            const emailLinks = document.querySelectorAll('a[href^="mailto:"]');
            emailLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    if (window.showInfo) {
                        showInfo('Membuka aplikasi email...');
                    }
                });
            });
        });
    </script>

    <!-- React Components -->
    <script src="js/react-menu-simple.js"></script>
</body>

</html>