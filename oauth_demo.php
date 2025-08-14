<?php
/**
 * OAuth Demo - Simulate OAuth Login
 * Demo untuk testing OAuth tanpa credentials sesungguhnya
 */

session_start();
require_once 'config/conn.php';

$provider = $_GET['provider'] ?? '';
$action = $_GET['action'] ?? '';

if ($action === 'login' && in_array($provider, ['google', 'facebook'])) {
    // Simulate OAuth login
    $demo_users = [
        'google' => [
            'id' => 'demo_google_123',
            'email' => 'demo.google@example.com',
            'name' => 'Demo Google User',
            'picture' => 'https://lh3.googleusercontent.com/a/default-user'
        ],
        'facebook' => [
            'id' => 'demo_facebook_456',
            'email' => 'demo.facebook@example.com',
            'name' => 'Demo Facebook User',
            'picture' => 'https://graph.facebook.com/demo_facebook_456/picture'
        ]
    ];
    
    $userData = $demo_users[$provider];
    
    // Create or update demo user
    require_once 'config/oauth.php';
    $user = createOrUpdateOAuthUser($conn, $provider, $userData);
    
    if ($user) {
        // Set session variables
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_provider'] = $provider;
        $_SESSION['user_picture'] = $user['picture'] ?? '';
        
        $success_message = 'Demo login berhasil dengan ' . ucfirst($provider) . ' sebagai ' . $user['name'];
        header('Location: user_dashboard.php?success=' . urlencode($success_message));
        exit();
    } else {
        header('Location: auth_login.php?error=' . urlencode('Demo login failed'));
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OAuth Demo - Laboratorium</title>
    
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
        
        .demo-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            margin: 2rem auto;
            max-width: 600px;
            padding: 2rem;
        }
        
        .btn-google-demo {
            background: linear-gradient(135deg, #4285f4 0%, #357ae8 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
            margin-bottom: 1rem;
        }
        
        .btn-google-demo:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(66, 133, 244, 0.3);
            color: white;
        }
        
        .btn-facebook-demo {
            background: linear-gradient(135deg, #1877f2 0%, #166fe5 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
            margin-bottom: 1rem;
        }
        
        .btn-facebook-demo:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(24, 119, 242, 0.3);
            color: white;
        }
        
        .demo-badge {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 1rem;
        }
        
        .feature-list {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 1.5rem;
            margin: 1.5rem 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="demo-container">
            <div class="text-center mb-4">
                <span class="demo-badge">
                    <i class="fas fa-flask me-1"></i>DEMO MODE
                </span>
                <h2><i class="fas fa-sign-in-alt me-2"></i>OAuth Login Demo</h2>
                <p class="text-muted">Test OAuth login functionality tanpa setup credentials</p>
            </div>
            
            <div class="alert alert-info" role="alert">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Demo Mode:</strong> Ini adalah simulasi OAuth login. Untuk production, 
                silakan setup credentials Google dan Facebook yang sesungguhnya.
            </div>
            
            <!-- Demo Login Buttons -->
            <div class="mb-4">
                <h5 class="mb-3">Pilih Provider untuk Demo Login:</h5>
                
                <a href="?provider=google&action=login" class="btn btn-google-demo">
                    <i class="fab fa-google me-2"></i>
                    Demo Login dengan Google
                </a>
                
                <a href="?provider=facebook&action=login" class="btn btn-facebook-demo">
                    <i class="fab fa-facebook-f me-2"></i>
                    Demo Login dengan Facebook
                </a>
            </div>
            
            <!-- Features -->
            <div class="feature-list">
                <h6><i class="fas fa-check-circle text-success me-2"></i>Fitur yang Sudah Aktif:</h6>
                <ul class="mb-0">
                    <li>✅ OAuth integration framework</li>
                    <li>✅ Database table untuk OAuth users</li>
                    <li>✅ Session management</li>
                    <li>✅ User dashboard</li>
                    <li>✅ Callback handlers</li>
                    <li>✅ Error handling</li>
                </ul>
            </div>
            
            <!-- Setup Info -->
            <div class="alert alert-warning" role="alert">
                <h6><i class="fas fa-cog me-2"></i>Untuk Aktivasi Penuh:</h6>
                <ol class="mb-0">
                    <li>Setup Google OAuth credentials di <a href="oauth_setup.php">OAuth Setup</a></li>
                    <li>Setup Facebook App credentials</li>
                    <li>Update <code>config/oauth.php</code> dengan credentials asli</li>
                    <li>Test dengan <a href="auth_login.php">halaman login</a></li>
                </ol>
            </div>
            
            <!-- Navigation -->
            <div class="text-center mt-4">
                <a href="auth_login.php" class="btn btn-outline-primary me-2">
                    <i class="fas fa-sign-in-alt me-2"></i>Login Page
                </a>
                <a href="oauth_setup.php" class="btn btn-outline-success me-2">
                    <i class="fas fa-cog me-2"></i>OAuth Setup
                </a>
                <a href="dashboard.php" class="btn btn-outline-warning">
                    <i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard
                </a>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
