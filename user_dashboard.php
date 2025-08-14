<?php
/**
 * User Dashboard for OAuth Users
 * Dashboard untuk user yang login via Google/Facebook
 */

session_start();
require_once 'config/conn.php';

// Check if user is logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header('Location: auth_login.php?error=' . urlencode('Please login first'));
    exit();
}

$user_name = $_SESSION['user_name'] ?? 'User';
$user_email = $_SESSION['user_email'] ?? '';
$user_provider = $_SESSION['user_provider'] ?? '';
$user_picture = $_SESSION['user_picture'] ?? '';

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: auth_login.php?success=' . urlencode('Successfully logged out'));
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Laboratorium</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .dashboard-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            margin: 2rem auto;
            max-width: 800px;
        }
        
        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            border: 4px solid #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .provider-badge {
            position: absolute;
            bottom: -5px;
            right: -5px;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
            border: 2px solid white;
        }
        
        .provider-google { background: #4285f4; }
        .provider-facebook { background: #1877f2; }
        
        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        
        .btn-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="dashboard-container p-4">
            <!-- Header -->
            <div class="text-center mb-4">
                <div class="position-relative d-inline-block mb-3">
                    <?php if (!empty($user_picture)): ?>
                        <img src="<?php echo htmlspecialchars($user_picture); ?>" alt="User Avatar" class="user-avatar">
                    <?php else: ?>
                        <div class="user-avatar bg-secondary d-flex align-items-center justify-content-center">
                            <i class="fas fa-user text-white" style="font-size: 2rem;"></i>
                        </div>
                    <?php endif; ?>
                    
                    <div class="provider-badge provider-<?php echo $user_provider; ?>">
                        <?php if ($user_provider === 'google'): ?>
                            <i class="fab fa-google"></i>
                        <?php elseif ($user_provider === 'facebook'): ?>
                            <i class="fab fa-facebook-f"></i>
                        <?php endif; ?>
                    </div>
                </div>
                
                <h2 class="mb-1">Selamat Datang, <?php echo htmlspecialchars($user_name); ?>!</h2>
                <p class="text-muted mb-0"><?php echo htmlspecialchars($user_email); ?></p>
                <small class="text-muted">Masuk via <?php echo ucfirst($user_provider); ?></small>
            </div>
            
            <!-- Success/Error Messages -->
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo htmlspecialchars($_GET['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <?php echo htmlspecialchars($_GET['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <!-- Features -->
            <div class="row">
                <div class="col-md-6">
                    <div class="feature-card text-center">
                        <i class="fas fa-flask text-primary mb-3" style="font-size: 3rem;"></i>
                        <h5>Permintaan Pemeriksaan</h5>
                        <p class="text-muted">Ajukan permintaan pemeriksaan laboratorium air</p>
                        <a href="index.php" class="btn btn-custom">
                            <i class="fas fa-plus me-2"></i>Buat Permintaan
                        </a>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="feature-card text-center">
                        <i class="fas fa-history text-success mb-3" style="font-size: 3rem;"></i>
                        <h5>Riwayat Permintaan</h5>
                        <p class="text-muted">Lihat status dan riwayat permintaan Anda</p>
                        <a href="user_history.php" class="btn btn-custom">
                            <i class="fas fa-list me-2"></i>Lihat Riwayat
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- User Info -->
            <div class="feature-card mt-4">
                <h5><i class="fas fa-user-circle me-2"></i>Informasi Akun</h5>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Nama:</strong> <?php echo htmlspecialchars($user_name); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($user_email); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Provider:</strong> <?php echo ucfirst($user_provider); ?></p>
                        <p><strong>Status:</strong> <span class="badge bg-success">Aktif</span></p>
                    </div>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="text-center mt-4">
                <a href="home.php" class="btn btn-outline-primary me-2">
                    <i class="fas fa-home me-2"></i>Beranda
                </a>
                <a href="?logout=1" class="btn btn-outline-danger" onclick="return confirm('Yakin ingin logout?')">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </a>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
