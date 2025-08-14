<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pengguna - Laboratorium Pemeriksaan Air</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
    
    <style>
        .user-login-hero {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            min-height: 100vh;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        .form-floating .form-control {
            border-radius: 10px;
        }
        .btn-user {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            border: none;
            border-radius: 10px;
        }
        .btn-user:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(79, 172, 254, 0.3);
        }
    </style>
</head>
<body>
    <div class="user-login-hero d-flex align-items-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-8">
                    <div class="login-card p-5">
                        <!-- Back Button -->
                        <div class="mb-4">
                            <a href="main_login.php" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                        </div>

                        <!-- Header -->
                        <div class="text-center mb-4">
                            <i class="fas fa-user-circle text-primary mb-3" style="font-size: 3rem;"></i>
                            <h2 class="h3 mb-2">Login Pengguna</h2>
                            <p class="text-muted">Masuk untuk mengajukan permintaan pemeriksaan air</p>
                        </div>

                        <!-- Login Options -->
                        <div class="row g-3 mb-4">
                            <div class="col-12">
                                <div class="card border-primary">
                                    <div class="card-body text-center p-4">
                                        <h5 class="card-title text-primary mb-3">
                                            <i class="fas fa-file-alt me-2"></i>Formulir Langsung
                                        </h5>
                                        <p class="card-text text-muted mb-3">
                                            Langsung ke formulir permintaan pemeriksaan tanpa perlu mendaftar akun
                                        </p>
                                        <a href="index.php" class="btn btn-user text-white btn-lg w-100">
                                            <i class="fas fa-arrow-right me-2"></i>Isi Formulir Sekarang
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Alternative Login (for future implementation) -->
                        <div class="text-center">
                            <div class="border-top pt-4">
                                <h6 class="text-muted mb-3">Atau</h6>
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Info:</strong> Sistem saat ini menggunakan formulir langsung tanpa registrasi untuk kemudahan pengguna.
                                </div>
                                
                                <!-- Future Login Form (disabled) -->
                                <div style="opacity: 0.5; pointer-events: none;">
                                    <div class="form-floating mb-3">
                                        <input type="email" class="form-control" id="email" placeholder="Email">
                                        <label for="email">Email</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <input type="password" class="form-control" id="password" placeholder="Password">
                                        <label for="password">Password</label>
                                    </div>
                                    <button class="btn btn-secondary w-100" disabled>
                                        <i class="fas fa-sign-in-alt me-2"></i>Login (Coming Soon)
                                    </button>
                                    <p class="text-muted mt-2 small">
                                        Belum punya akun? <a href="#" style="pointer-events: none;">Daftar di sini</a>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="text-center mt-4">
                            <small class="text-muted">
                                <i class="fas fa-shield-alt me-1"></i>
                                Sistem aman dan terpercaya
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Add entrance animation
        document.addEventListener('DOMContentLoaded', function() {
            const card = document.querySelector('.login-card');
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            
            setTimeout(() => {
                card.style.transition = 'all 0.6s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 100);
        });
    </script>
</body>
</html>
