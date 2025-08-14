<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Login - Laboratorium Pemeriksaan Air</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
    
    <style>
        .login-hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        .role-card {
            transition: all 0.3s ease;
            border-radius: 15px;
            cursor: pointer;
        }
        .role-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }
        .role-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }
        .floating-animation {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
    </style>
</head>
<body>
    <div class="login-hero d-flex align-items-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="login-card p-5">
                        <!-- Header -->
                        <div class="text-center mb-5">
                            <div class="floating-animation">
                                <i class="fas fa-flask text-primary role-icon"></i>
                            </div>
                            <h1 class="h2 mb-3">Laboratorium Pemeriksaan Air</h1>
                            <p class="text-muted">Silakan pilih jenis akses untuk melanjutkan</p>
                        </div>

                        <!-- Role Selection -->
                        <div class="row g-4">
                            <!-- User Access -->
                            <div class="col-md-6">
                                <div class="role-card card h-100 border-0 shadow" onclick="selectRole('user')">
                                    <div class="card-body text-center p-4">
                                        <div class="text-primary mb-3">
                                            <i class="fas fa-user-circle role-icon"></i>
                                        </div>
                                        <h3 class="h4 mb-3">Pengguna</h3>
                                        <p class="text-muted mb-4">
                                            Ajukan permintaan pemeriksaan air untuk keperluan pribadi atau instansi
                                        </p>
                                        <ul class="list-unstyled text-start">
                                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Formulir permintaan pemeriksaan</li>
                                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Upload dokumen KTP</li>
                                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Pilih parameter pemeriksaan</li>
                                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Konfirmasi email otomatis</li>
                                        </ul>
                                        <button class="btn btn-primary btn-lg w-100">
                                            <i class="fas fa-arrow-right me-2"></i>Masuk sebagai Pengguna
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Admin Access -->
                            <div class="col-md-6">
                                <div class="role-card card h-100 border-0 shadow" onclick="selectRole('admin')">
                                    <div class="card-body text-center p-4">
                                        <div class="text-success mb-3">
                                            <i class="fas fa-user-shield role-icon"></i>
                                        </div>
                                        <h3 class="h4 mb-3">Administrator</h3>
                                        <p class="text-muted mb-4">
                                            Kelola data permintaan dan administrasi sistem laboratorium
                                        </p>
                                        <ul class="list-unstyled text-start">
                                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Dashboard administratif</li>
                                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Manajemen permintaan</li>
                                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Export data ke Excel</li>
                                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Statistik dan laporan</li>
                                        </ul>
                                        <button class="btn btn-success btn-lg w-100">
                                            <i class="fas fa-shield-alt me-2"></i>Masuk sebagai Admin
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Info -->
                        <div class="text-center mt-5">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center justify-content-center">
                                        <i class="fas fa-shield-alt text-primary me-2"></i>
                                        <small class="text-muted">Sistem Aman</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center justify-content-center">
                                        <i class="fas fa-clock text-primary me-2"></i>
                                        <small class="text-muted">24/7 Online</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center justify-content-center">
                                        <i class="fas fa-certificate text-primary me-2"></i>
                                        <small class="text-muted">Terakreditasi</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function selectRole(role) {
            // Add loading animation
            const cards = document.querySelectorAll('.role-card');
            cards.forEach(card => {
                card.style.opacity = '0.5';
                card.style.pointerEvents = 'none';
            });
            
            // Show loading
            const loadingDiv = document.createElement('div');
            loadingDiv.innerHTML = `
                <div class="text-center">
                    <div class="spinner-border text-primary mb-3" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p>Mengarahkan ke halaman ${role === 'admin' ? 'administrator' : 'pengguna'}...</p>
                </div>
            `;
            loadingDiv.className = 'position-fixed top-50 start-50 translate-middle bg-white p-4 rounded shadow';
            loadingDiv.style.zIndex = '9999';
            document.body.appendChild(loadingDiv);
            
            // Redirect after animation
            setTimeout(() => {
                if (role === 'admin') {
                    window.location.href = 'login.php';
                } else {
                    window.location.href = 'user_login.php';
                }
            }, 1500);
        }

        // Add entrance animation
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.role-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(50px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.6s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 200);
            });
        });
    </script>
</body>
</html>
