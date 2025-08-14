<?php
session_start();
require_once 'config/conn.php';

// Redirect if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit();
}

if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
    header('Location: user_form.php');
    exit();
}

// Get user type from URL parameter or form submission
$user_type = isset($_GET['type']) ? $_GET['type'] : (isset($_POST['user_type']) ? $_POST['user_type'] : 'user');
$is_admin_login = ($user_type === 'admin');
$show_type_selection = false; // Always show unified login, no type selection needed

$error_message = '';
$success_message = '';
$show_register = isset($_GET['register']) && $_GET['register'] === '1';

// Process login form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'login') {
            // Handle unified login - automatically detect admin vs user
            $username = sanitize_input($_POST['username']);
            $password = $_POST['password'];

            if (empty($username) || empty($password)) {
                $error_message = 'Username dan password harus diisi';
            } else {
                $login_successful = false;

                // First, try admin login
                $sql = "SELECT id, username, password FROM admin_user WHERE username = ?";
                $stmt = $conn->prepare($sql);

                if ($stmt) {
                    $stmt->bind_param("s", $username);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result->num_rows == 1) {
                        $admin = $result->fetch_assoc();
                        if (password_verify($password, $admin['password'])) {
                            $_SESSION['admin_logged_in'] = true;
                            $_SESSION['admin_id'] = $admin['id'];
                            $_SESSION['admin_username'] = $admin['username'];

                            // Add success message for debugging
                            $success_message = 'Login admin berhasil! Mengalihkan ke dashboard...';

                            // Use JavaScript redirect with delay to show message
                            echo "<script>
                                setTimeout(function() {
                                    window.location.href = 'dashboard.php';
                                }, 2000);
                            </script>";
                            $login_successful = true;
                        }
                    }
                    $stmt->close();
                }

                // If admin login failed, try user login
                if (!$login_successful) {
                    // Create users table if it doesn't exist
                    $create_table_sql = "CREATE TABLE IF NOT EXISTS users (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        username VARCHAR(50) UNIQUE NOT NULL,
                        email VARCHAR(100) UNIQUE NOT NULL,
                        password VARCHAR(255) NOT NULL,
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                    )";

                    if ($conn->query($create_table_sql)) {
                        $sql = "SELECT id, username, email, password FROM users WHERE username = ? OR email = ?";
                        $stmt = $conn->prepare($sql);

                        if ($stmt) {
                            $stmt->bind_param("ss", $username, $username);
                            $stmt->execute();
                            $result = $stmt->get_result();

                            if ($result->num_rows == 1) {
                                $user = $result->fetch_assoc();
                                if (password_verify($password, $user['password'])) {
                                    $_SESSION['user_logged_in'] = true;
                                    $_SESSION['user_id'] = $user['id'];
                                    $_SESSION['user_username'] = $user['username'];
                                    $_SESSION['user_email'] = $user['email'];
                                    $login_successful = true;
                                    header('Location: user_form.php');
                                    exit();
                                }
                            }
                            $stmt->close();
                        }
                    }
                }

                // If both admin and user login failed
                if (!$login_successful) {
                    $error_message = 'Username/email atau password salah';
                }
            }
        } elseif ($_POST['action'] === 'register') {
            // Handle registration
            $username = sanitize_input($_POST['reg_username']);
            $email = sanitize_input($_POST['reg_email']);
            $password = $_POST['reg_password'];
            $confirm_password = $_POST['reg_confirm_password'];

            if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
                $error_message = 'Semua field harus diisi';
            } elseif ($password !== $confirm_password) {
                $error_message = 'Password dan konfirmasi password tidak sama';
            } elseif (strlen($password) < 6) {
                $error_message = 'Password minimal 6 karakter';
            } else {
                // Create users table if not exists
                $create_table_sql = "CREATE TABLE IF NOT EXISTS users (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    username VARCHAR(50) UNIQUE NOT NULL,
                    email VARCHAR(100) UNIQUE NOT NULL,
                    password VARCHAR(255) NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )";

                if ($conn->query($create_table_sql)) {
                    // Check if username or email already exists
                    $check_sql = "SELECT id FROM users WHERE username = ? OR email = ?";
                    $check_stmt = $conn->prepare($check_sql);

                    if ($check_stmt) {
                        $check_stmt->bind_param("ss", $username, $email);
                        $check_stmt->execute();
                        $check_result = $check_stmt->get_result();

                        if ($check_result->num_rows > 0) {
                            $error_message = 'Username atau email sudah digunakan';
                        } else {
                            // Insert new user
                            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                            $insert_sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
                            $insert_stmt = $conn->prepare($insert_sql);

                            if ($insert_stmt) {
                                $insert_stmt->bind_param("sss", $username, $email, $hashed_password);

                                if ($insert_stmt->execute()) {
                                    $success_message = 'Akun berhasil dibuat! Silakan login.';
                                    $show_register = false;
                                } else {
                                    $error_message = 'Gagal membuat akun: ' . $insert_stmt->error;
                                }
                                $insert_stmt->close();
                            } else {
                                $error_message = 'Database error: ' . $conn->error;
                            }
                        }
                        $check_stmt->close();
                    } else {
                        $error_message = 'Database error: ' . $conn->error;
                    }
                } else {
                    $error_message = 'Database error: ' . $conn->error;
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title><?php echo $is_admin_login ? 'Admin' : 'User'; ?> Login - Laboratorium</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #667eea;
            --primary-dark: #5a67d8;
            --primary-light: #e6fffa;
            --shadow-color: 102, 126, 234;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 50%, #9b59b6 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', 'Roboto', sans-serif;
            margin: 0;
            padding: 20px;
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

        /* Professional floating particles */
        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image:
                radial-gradient(2px 2px at 20px 30px, rgba(255, 255, 255, 0.1), transparent),
                radial-gradient(2px 2px at 40px 70px, rgba(255, 255, 255, 0.1), transparent),
                radial-gradient(1px 1px at 90px 40px, rgba(255, 255, 255, 0.1), transparent),
                radial-gradient(1px 1px at 130px 80px, rgba(255, 255, 255, 0.1), transparent),
                radial-gradient(2px 2px at 160px 30px, rgba(255, 255, 255, 0.1), transparent);
            background-repeat: repeat;
            background-size: 200px 100px;
            animation: sparkle 20s linear infinite;
            pointer-events: none;
            z-index: 0;
        }

        @keyframes sparkle {
            0% {
                transform: translateY(0px);
            }

            100% {
                transform: translateY(-100px);
            }
        }

        .auth-container {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(25px);
            border-radius: 28px;
            box-shadow:
                0 48px 96px rgba(0, 0, 0, 0.2),
                0 24px 48px rgba(0, 0, 0, 0.15),
                0 12px 24px rgba(0, 0, 0, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.3);
            max-width: 500px;
            width: 100%;
            overflow: hidden;
            position: relative;
            margin: 2rem auto;
            z-index: 1;
        }

        .auth-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            animation: containerShimmer 4s ease-in-out infinite;
        }

        @keyframes containerShimmer {
            0% {
                left: -100%;
            }

            50% {
                left: 100%;
            }

            100% {
                left: 100%;
            }
        }

        .auth-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            color: white;
            padding: 3.5rem 2rem 2.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .auth-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background:
                radial-gradient(circle at 30% 30%, rgba(255, 255, 255, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 70% 70%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            animation: headerShimmer 4s ease-in-out infinite;
        }

        @keyframes headerShimmer {

            0%,
            100% {
                transform: translateX(-100%) translateY(-100%) rotate(0deg);
            }

            50% {
                transform: translateX(0%) translateY(0%) rotate(180deg);
            }
        }

        .auth-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.5), transparent);
        }

        .auth-icon {
            font-size: 5rem;
            margin-bottom: 1.5rem;
            position: relative;
            z-index: 1;
            text-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
            display: inline-block;
            animation: iconFloat 3s ease-in-out infinite;
        }

        @keyframes iconFloat {

            0%,
            100% {
                transform: translateY(0px) scale(1);
            }

            50% {
                transform: translateY(-10px) scale(1.05);
            }
        }

        .auth-header h3 {
            position: relative;
            z-index: 1;
            margin-bottom: 0.8rem;
            font-weight: 800;
            font-size: 2rem;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            letter-spacing: -0.5px;
        }

        .auth-header p {
            position: relative;
            z-index: 1;
            margin: 0;
            opacity: 0.95;
            font-weight: 500;
            font-size: 1.1rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .auth-body {
            padding: 3rem;
            position: relative;
        }

        .auth-body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
            border-radius: 2px;
        }

        .tab-buttons {
            display: flex;
            margin-bottom: 2.5rem;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 16px;
            padding: 6px;
            box-shadow:
                inset 0 2px 4px rgba(0, 0, 0, 0.1),
                0 2px 8px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .tab-btn {
            flex: 1;
            padding: 16px 24px;
            border: none;
            background: transparent;
            color: #6c757d;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            position: relative;
            overflow: hidden;
        }

        .tab-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .tab-btn:hover::before {
            left: 100%;
        }

        .tab-btn.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            color: white;
            box-shadow:
                0 8px 16px rgba(102, 126, 234, 0.4),
                0 4px 8px rgba(240, 147, 251, 0.3);
            transform: translateY(-2px);
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #2c3e50;
            font-size: 0.9rem;
        }

        .form-label i {
            margin-right: 8px;
            width: 16px;
            text-align: center;
        }

        .form-control {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e9ecef;
            border-radius: 14px;
            font-size: 1rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            font-family: inherit;
            position: relative;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow:
                0 0 0 4px rgba(102, 126, 234, 0.15),
                0 8px 16px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 1);
        }

        .form-control:hover {
            border-color: #bbb;
            transform: translateY(-1px);
        }

        .form-control::placeholder {
            color: #adb5bd;
            font-weight: 400;
        }

        .btn {
            width: 100%;
            padding: 14px 24px;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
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

        .btn-auth {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            color: white;
            margin-bottom: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .btn-auth::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s;
        }

        .btn-auth:hover::before {
            left: 100%;
        }

        .btn-auth:hover {
            transform: translateY(-3px);
            box-shadow:
                0 20px 40px rgba(102, 126, 234, 0.4),
                0 10px 20px rgba(240, 147, 251, 0.3);
            background: linear-gradient(135deg, #f093fb 0%, #764ba2 50%, #667eea 100%);
        }



        .back-home-container {
            text-align: center;
            margin: 2rem 0;
            position: relative;
            z-index: 1000;
        }

        .back-home {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(20px);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.4);
            padding: 16px 28px;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 600;
            font-size: 1rem;
            box-shadow:
                0 8px 16px rgba(0, 0, 0, 0.2),
                0 4px 8px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .back-home::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .back-home:hover::before {
            left: 100%;
        }

        .back-home:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            transform: translateY(-4px) scale(1.02);
            box-shadow:
                0 16px 32px rgba(0, 0, 0, 0.3),
                0 8px 16px rgba(0, 0, 0, 0.2);
            text-decoration: none;
        }

        .back-home:active {
            transform: translateY(-1px);
        }

        .alert {
            border-radius: 12px;
            border: none;
            padding: 16px 20px;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }

        .alert-danger {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .credentials-info {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 12px;
            padding: 1.5rem;
            margin-top: 2rem;
            border-left: 4px solid var(--primary-color);
        }

        .credentials-info h6 {
            color: #495057;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .credentials-info code {
            background: rgba(var(--shadow-color), 0.1);
            padding: 4px 8px;
            border-radius: 6px;
            font-weight: 600;
            color: var(--primary-color);
        }

        .help-link {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
        }

        .help-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .help-link a:hover {
            color: var(--primary-dark);
            text-decoration: none;
            transform: translateY(-1px);
        }

        .help-link small {
            color: #6c757d;
            font-size: 0.85rem;
        }

        /* Responsive Design */
        @media (max-width: 576px) {
            body {
                padding: 10px;
            }

            .auth-container {
                border-radius: 16px;
                margin: 0;
            }

            .auth-header {
                padding: 2rem 1.5rem 1.5rem;
            }

            .auth-body {
                padding: 2rem 1.5rem;
            }

            .auth-icon {
                font-size: 3.5rem;
            }

            .auth-header h3 {
                font-size: 1.5rem;
            }

            .back-home-container {
                margin: 1rem 0;
            }

            .back-home {
                padding: 12px 20px;
                font-size: 0.9rem;
            }
        }

        /* Form Validation */
        .form-control.is-invalid {
            border-color: #dc3545;
            box-shadow: 0 0 0 4px rgba(220, 53, 69, 0.1);
            animation: shake 0.5s ease-in-out;
        }

        .form-group.focused .form-label {
            color: var(--primary-color);
            transform: translateY(-2px);
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-5px);
            }

            75% {
                transform: translateX(5px);
            }
        }

        /* Loading Animation */
        .btn.loading {
            pointer-events: none;
            opacity: 0.8;
            position: relative;
        }

        .btn.loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            border: 2px solid transparent;
            border-top: 2px solid currentColor;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
        }

        @keyframes spin {
            0% {
                transform: translateY(-50%) rotate(0deg);
            }

            100% {
                transform: translateY(-50%) rotate(360deg);
            }
        }

        /* Notification Toast */
        .notification-toast {
            backdrop-filter: blur(10px);
            border: none !important;
        }

        .alert-primary {
            background: linear-gradient(135deg, #cce7ff 0%, #b3d9ff 100%);
            color: #004085;
            border-left: 4px solid #007bff;
        }

        /* Enhanced Form Styling */
        .form-control:valid,
        .form-control.is-valid {
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }

        .form-control:valid+.form-feedback,
        .form-control.is-valid+.form-feedback {
            display: block;
            color: #28a745;
        }

        .form-feedback {
            display: none;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        /* Auto-fill animation */
        .form-control.is-valid {
            animation: validPulse 0.6s ease;
        }

        @keyframes validPulse {
            0% {
                box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
            }

            50% {
                box-shadow: 0 0 0 0.4rem rgba(40, 167, 69, 0.4);
            }

            100% {
                box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
            }
        }

        /* Improved Button Interactions */
        .btn:active {
            transform: translateY(0) scale(0.98);
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }



        /* Micro-interactions */
        .form-label {
            transition: all 0.3s ease;
        }

        .tab-btn:hover:not(.active) {
            background: rgba(var(--shadow-color), 0.1);
            color: var(--primary-color);
        }

        /* Focus indicators */
        .btn:focus-visible {
            outline: 2px solid var(--primary-color);
            outline-offset: 2px;
        }

        .form-control:focus-visible {
            outline: none;
        }

        /* Accessibility improvements */
        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* User Type Selection */
        #typeSelection {
            text-align: center;
            padding: 2rem 0;
        }

        #typeSelection .btn {
            height: 120px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            border-radius: 16px;
            transition: all 0.3s ease;
        }

        #typeSelection .btn i {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        #typeSelection .btn:hover {
            transform: translateY(-4px) scale(1.05);
        }

        /* Hide forms when showing type selection */
        .show-type-selection .tab-buttons,
        .show-type-selection #loginForm,
        .show-type-selection #registerForm {
            display: none !important;
        }



        .form-check-input {
            width: 3rem;
            height: 1.5rem;
            background-color: rgba(108, 117, 125, 0.3);
            border: 2px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }

        .form-check-input:checked {
            background-color: #dc3545;
            border-color: #dc3545;
            box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25);
        }

        .form-check-input:focus {
            border-color: rgba(255, 255, 255, 0.5);
            box-shadow: 0 0 0 0.25rem rgba(255, 255, 255, 0.25);
        }

        .form-check-label {
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .admin-mode .form-check-label {
            color: #dc3545;
        }

        .admin-credentials-info {
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .admin-credentials-info .alert {
            background: linear-gradient(135deg, rgba(13, 202, 240, 0.1) 0%, rgba(13, 110, 253, 0.1) 100%);
            border: 1px solid rgba(13, 202, 240, 0.3);
            color: #0dcaf0;
        }

        .admin-credentials-info .alert code {
            background: rgba(13, 202, 240, 0.2);
            color: #0dcaf0;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: 600;
        }

        /* Admin mode styling changes */
        .admin-mode .auth-header {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        }

        .admin-mode .auth-icon {
            background: rgba(255, 255, 255, 0.2);
        }

        .admin-mode .btn-auth {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        }

        .admin-mode .btn-auth:hover {
            background: linear-gradient(135deg, #c82333 0%, #a71e2a 100%);
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.4);
        }

        /* High contrast mode support */
        @media (prefers-contrast: high) {
            .auth-container {
                border: 2px solid;
            }

            .btn {
                border: 2px solid currentColor;
            }
        }
    </style>
</head>
<body<?php echo $show_type_selection ? ' class="show-type-selection"' : ''; ?>>
    <!-- React Notifications Container -->
    <div id="react-notifications"></div>

    <!-- Main Content -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="auth-container">
                    <div class="auth-header">
                        <div class="auth-icon">
                            <i class="fas fa-<?php
                                                if ($show_type_selection) {
                                                    echo 'sign-in-alt';
                                                } else {
                                                    echo $is_admin_login ? 'user-shield' : 'user-circle';
                                                }
                                                ?>"></i>
                        </div>
                        <h3 class="mb-0 fw-bold" style="color: white;">
                            Masuk atau Buat Akun
                        </h3>
                        <p class="mb-0 mt-2 opacity-75">
                            Sistem akan otomatis mendeteksi jenis akun Anda
                        </p>
                    </div>

                    <div class="auth-body">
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

                        <?php if ($show_type_selection): ?>
                            <!-- User Type Selection -->
                            <div id="typeSelection">
                                <h4 class="text-center mb-4">Pilih Jenis Akses</h4>
                                <div class="row">
                                    <div class="col-6">
                                        <button type="button" class="btn btn-user w-100 mb-3" onclick="selectUserType('user')">
                                            <i class="fas fa-user"></i>
                                            <br><small>Pengguna</small>
                                        </button>
                                    </div>
                                    <div class="col-6">
                                        <button type="button" class="btn btn-admin w-100 mb-3" onclick="selectUserType('admin')">
                                            <i class="fas fa-user-shield"></i>
                                            <br><small>Administrator</small>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>

                            <!-- Back Button -->
                            <div id="backButton" style="display: none; text-align: center; margin-bottom: 1rem;">
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="showTypeSelection()">
                                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Pilihan
                                </button>
                            </div>

                            <!-- Tab Buttons -->
                            <?php if (!$show_type_selection): ?>
                                <div class="tab-buttons">
                                    <button class="tab-btn <?php echo !$show_register ? 'active' : ''; ?>" onclick="showLogin()">
                                        <i class="fas fa-sign-in-alt me-2"></i>Masuk
                                    </button>
                                    <?php if (!$is_admin_login): ?>
                                        <button class="tab-btn <?php echo $show_register ? 'active' : ''; ?>" onclick="showRegister()">
                                            <i class="fas fa-user-plus me-2"></i>Buat Akun
                                        </button>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <!-- Login Form -->
                            <div id="loginForm" style="display: <?php echo !$show_register ? 'block' : 'none'; ?>;">
                                <form method="POST" action="" id="loginFormElement">
                                    <input type="hidden" name="action" value="login">



                                    <div class="form-group">
                                        <label for="username" class="form-label">
                                            <i class="fas fa-user text-primary"></i>
                                            Username atau Email
                                        </label>
                                        <input type="text" class="form-control"
                                            id="username" name="username"
                                            placeholder="Masukkan username atau email"
                                            required>
                                    </div>

                                    <div class="form-group">
                                        <label for="password" class="form-label">
                                            <i class="fas fa-lock text-primary"></i>Password
                                        </label>
                                        <input type="password" class="form-control"
                                            id="password" name="password"
                                            placeholder="Masukkan password"
                                            required>
                                    </div>

                                    <!-- Admin Credentials Info (Hidden by default) -->
                                    <div id="adminCredentialsInfo" class="admin-credentials-info mb-3" style="display: none;">
                                        <div class="alert alert-info">
                                            <h6 class="mb-2"><i class="fas fa-info-circle me-1"></i>Kredensial Admin Default:</h6>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <strong>Username:</strong> <code>admin</code><br>
                                                    <strong>Password:</strong> <code>admin123</code>
                                                </div>
                                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="fillAdminCredentials()">
                                                    <i class="fas fa-magic me-1"></i>Isi Otomatis
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-auth" id="loginButton">
                                        <i class="fas fa-sign-in-alt"></i>
                                        <span id="loginButtonText">Masuk ke Sistem</span>
                                    </button>
                                </form>

                                <?php if (!$is_admin_login): ?>
                                    <!-- Back to Home Button -->
                                    <div class="back-home-container" style="margin-top: 1.5rem;">
                                        <a href="home.php" class="back-home" style="background: rgba(108, 117, 125, 0.15); color: #6c757d; border-color: rgba(108, 117, 125, 0.3);">
                                            <i class="fas fa-arrow-left"></i>
                                            Kembali ke Home
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Register Form -->
                            <?php if (!$is_admin_login): ?>
                                <div id="registerForm" style="display: <?php echo $show_register ? 'block' : 'none'; ?>;">
                                    <form method="POST" action="" id="registerFormElement">
                                        <input type="hidden" name="action" value="register">
                                        <input type="hidden" name="user_type" value="<?php echo $user_type; ?>" id="registerUserType">

                                        <div class="form-group">
                                            <label for="reg_username" class="form-label">
                                                <i class="fas fa-user text-success"></i>Username
                                            </label>
                                            <input type="text" class="form-control"
                                                id="reg_username" name="reg_username"
                                                placeholder="Pilih username unik"
                                                required>
                                        </div>

                                        <div class="form-group">
                                            <label for="reg_email" class="form-label">
                                                <i class="fas fa-envelope text-success"></i>Email
                                            </label>
                                            <input type="email" class="form-control"
                                                id="reg_email" name="reg_email"
                                                placeholder="Masukkan alamat email"
                                                required>
                                        </div>

                                        <div class="form-group">
                                            <label for="reg_password" class="form-label">
                                                <i class="fas fa-lock text-success"></i>Password
                                            </label>
                                            <input type="password" class="form-control"
                                                id="reg_password" name="reg_password"
                                                placeholder="Buat password (minimal 6 karakter)"
                                                required>
                                        </div>

                                        <div class="form-group">
                                            <label for="reg_confirm_password" class="form-label">
                                                <i class="fas fa-lock text-success"></i>Konfirmasi Password
                                            </label>
                                            <input type="password" class="form-control"
                                                id="reg_confirm_password" name="reg_confirm_password"
                                                placeholder="Ulangi password yang sama"
                                                required>
                                        </div>

                                        <button type="submit" class="btn btn-auth">
                                            <i class="fas fa-user-plus"></i>
                                            Buat Akun Baru
                                        </button>
                                    </form>
                                </div>
                            <?php endif; ?>

                            <?php if ($is_admin_login): ?>
                                <div class="credentials-info">
                                    <h6>Default Admin Credentials:</h6>
                                    <div>
                                        <strong>Username:</strong> <code>admin</code><br>
                                        <strong>Password:</strong> <code>admin123</code>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="help-link">
                                <small class="text-muted">
                                    <i class="fas fa-question-circle me-1"></i>
                                    Butuh bantuan?
                                    <a href="fix_admin_login.php">
                                        Fix Login Issues
                                    </a>
                                </small>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Enhanced tab switching with animations
        function showLogin() {
            const loginForm = document.getElementById('loginForm');
            const registerForm = document.getElementById('registerForm');
            const tabs = document.querySelectorAll('.tab-btn');

            // Fade out current form
            registerForm.style.opacity = '0';
            registerForm.style.transform = 'translateY(10px)';

            setTimeout(() => {
                registerForm.style.display = 'none';
                loginForm.style.display = 'block';
                loginForm.style.opacity = '0';
                loginForm.style.transform = 'translateY(10px)';

                // Fade in new form
                setTimeout(() => {
                    loginForm.style.opacity = '1';
                    loginForm.style.transform = 'translateY(0)';
                }, 50);
            }, 150);

            // Update tab states
            tabs.forEach(btn => btn.classList.remove('active'));
            tabs[0].classList.add('active');

            // Update URL
            const url = new URL(window.location);
            url.searchParams.delete('register');
            window.history.replaceState({}, '', url);
        }

        function showRegister() {
            const loginForm = document.getElementById('loginForm');
            const registerForm = document.getElementById('registerForm');
            const tabs = document.querySelectorAll('.tab-btn');

            // Fade out current form
            loginForm.style.opacity = '0';
            loginForm.style.transform = 'translateY(10px)';

            setTimeout(() => {
                loginForm.style.display = 'none';
                registerForm.style.display = 'block';
                registerForm.style.opacity = '0';
                registerForm.style.transform = 'translateY(10px)';

                // Fade in new form
                setTimeout(() => {
                    registerForm.style.opacity = '1';
                    registerForm.style.transform = 'translateY(0)';
                }, 50);
            }, 150);

            // Update tab states
            tabs.forEach(btn => btn.classList.remove('active'));
            tabs[1].classList.add('active');

            // Update URL
            const url = new URL(window.location);
            url.searchParams.set('register', '1');
            window.history.replaceState({}, '', url);
        }

        // User type selection
        function selectUserType(type) {
            // Hide type selection
            document.getElementById('typeSelection').style.display = 'none';

            // Remove show-type-selection class from body
            document.body.classList.remove('show-type-selection');

            // Update URL and form values
            const url = new URL(window.location);
            url.searchParams.set('type', type);
            window.history.replaceState({}, '', url);

            // Update hidden inputs
            document.getElementById('loginUserType').value = type;
            document.getElementById('registerUserType').value = type;

            // Update page styling based on type
            const root = document.documentElement;
            if (type === 'admin') {
                root.style.setProperty('--primary-color', '#dc3545');
                root.style.setProperty('--primary-dark', '#c82333');
                root.style.setProperty('--shadow-color', '220, 53, 69');
            } else {
                root.style.setProperty('--primary-color', '#28a745');
                root.style.setProperty('--primary-dark', '#20c997');
                root.style.setProperty('--shadow-color', '40, 167, 69');
            }

            // Update header
            const headerIcon = document.querySelector('.auth-icon');
            const headerTitle = document.querySelector('.auth-header h3');
            const headerSubtitle = document.querySelector('.auth-header p');

            if (type === 'admin') {
                headerIcon.innerHTML = '<i class="fas fa-user-shield"></i>';
                headerTitle.textContent = 'Admin Panel';
                headerSubtitle.textContent = 'Akses Administrator';
            } else {
                headerIcon.innerHTML = '<i class="fas fa-user-circle"></i>';
                headerTitle.textContent = 'User Portal';
                headerSubtitle.textContent = 'Akses Pengguna';
            }

            // Show back button
            document.getElementById('backButton').style.display = 'block';

            // Show tab buttons and forms
            const tabButtons = document.querySelector('.tab-buttons');
            if (tabButtons) {
                tabButtons.style.display = 'flex';
            }

            // Show appropriate forms
            if (type === 'admin') {
                // Admin only has login
                showLogin();
                const registerTab = document.querySelector('.tab-btn:last-child');
                if (registerTab) {
                    registerTab.style.display = 'none';
                }
            } else {
                // User has both login and register
                showLogin();
                const registerTab = document.querySelector('.tab-btn:last-child');
                if (registerTab) {
                    registerTab.style.display = 'block';
                }
            }
        }

        // Show type selection again
        function showTypeSelection() {
            // Show type selection
            document.getElementById('typeSelection').style.display = 'block';

            // Add show-type-selection class to body
            document.body.classList.add('show-type-selection');

            // Hide back button
            document.getElementById('backButton').style.display = 'none';

            // Update URL
            const url = new URL(window.location);
            url.searchParams.delete('type');
            window.history.replaceState({}, '', url);

            // Reset header
            const headerIcon = document.querySelector('.auth-icon');
            const headerTitle = document.querySelector('.auth-header h3');
            const headerSubtitle = document.querySelector('.auth-header p');

            headerIcon.innerHTML = '<i class="fas fa-sign-in-alt"></i>';
            headerTitle.textContent = 'Masuk atau Buat Akun';
            headerSubtitle.textContent = 'Pilih jenis akses Anda';

            // Reset CSS variables
            const root = document.documentElement;
            root.style.removeProperty('--primary-color');
            root.style.removeProperty('--primary-dark');
            root.style.removeProperty('--shadow-color');
        }



        // Fill admin credentials automatically
        function fillAdminCredentials() {
            document.getElementById('username').value = 'admin';
            document.getElementById('password').value = 'admin123';

            // Add visual feedback
            const usernameField = document.getElementById('username');
            const passwordField = document.getElementById('password');

            usernameField.classList.add('is-valid');
            passwordField.classList.add('is-valid');

            setTimeout(() => {
                usernameField.classList.remove('is-valid');
                passwordField.classList.remove('is-valid');
            }, 2000);

            showNotification('Kredensial admin berhasil diisi!', 'success');
        }



        // Form submission with loading states
        function handleFormSubmit(formId) {
            const form = document.getElementById(formId);
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;

            submitBtn.classList.add('loading');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
            submitBtn.disabled = true;

            // Reset after 5 seconds if no response
            setTimeout(() => {
                submitBtn.classList.remove('loading');
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 5000);
        }

        // Enhanced notification system
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `alert alert-${type === 'info' ? 'primary' : type} notification-toast`;
            notification.innerHTML = `
                <i class="fas fa-${type === 'info' ? 'info-circle' : type === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i>
                ${message}
            `;

            // Add toast styles
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 9999;
                min-width: 300px;
                opacity: 0;
                transform: translateX(100%);
                transition: all 0.3s ease;
                border-radius: 12px;
                box-shadow: 0 8px 16px rgba(0,0,0,0.2);
            `;

            document.body.appendChild(notification);

            // Animate in
            setTimeout(() => {
                notification.style.opacity = '1';
                notification.style.transform = 'translateX(0)';
            }, 100);

            // Auto remove
            setTimeout(() => {
                notification.style.opacity = '0';
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }, 4000);
        }

        // Form validation
        function validateForm(formId) {
            const form = document.getElementById(formId);
            const inputs = form.querySelectorAll('input[required]');
            let isValid = true;

            inputs.forEach(input => {
                if (!input.value.trim()) {
                    input.classList.add('is-invalid');
                    isValid = false;
                } else {
                    input.classList.remove('is-invalid');
                }
            });

            // Password confirmation check for register form
            if (formId === 'registerFormElement') {
                const password = form.querySelector('#reg_password').value;
                const confirmPassword = form.querySelector('#reg_confirm_password').value;

                if (password !== confirmPassword) {
                    form.querySelector('#reg_confirm_password').classList.add('is-invalid');
                    showNotification('Password dan konfirmasi password tidak sama!', 'danger');
                    isValid = false;
                }
            }

            return isValid;
        }

        // Initialize when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            // Add form transitions
            const forms = document.querySelectorAll('#loginForm, #registerForm');
            forms.forEach(form => {
                form.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
            });

            // Add form submit handlers
            const loginForm = document.getElementById('loginFormElement');
            const registerForm = document.getElementById('registerFormElement');

            if (loginForm) {
                loginForm.addEventListener('submit', function(e) {
                    if (!validateForm('loginFormElement')) {
                        e.preventDefault();
                        return;
                    }
                    handleFormSubmit('loginFormElement');
                });
            }

            if (registerForm) {
                registerForm.addEventListener('submit', function(e) {
                    if (!validateForm('registerFormElement')) {
                        e.preventDefault();
                        return;
                    }
                    handleFormSubmit('registerFormElement');
                });
            }

            // Add input focus effects
            const inputs = document.querySelectorAll('.form-control');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentNode.classList.add('focused');
                });

                input.addEventListener('blur', function() {
                    this.parentNode.classList.remove('focused');
                    if (this.value.trim()) {
                        this.classList.remove('is-invalid');
                    }
                });
            });

            // Auto-show notifications based on URL parameters
            const urlParams = new URLSearchParams(window.location.search);

            if (urlParams.get('success')) {
                showNotification(decodeURIComponent(urlParams.get('success')), 'success');
            }

            if (urlParams.get('error')) {
                showNotification(decodeURIComponent(urlParams.get('error')), 'danger');
            }

            // Welcome animation
            setTimeout(() => {
                document.querySelector('.auth-container').style.transform = 'scale(1)';
                document.querySelector('.auth-container').style.opacity = '1';
            }, 100);
        });

        // Add initial styles for container animation
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.querySelector('.auth-container');
            container.style.transform = 'scale(0.95)';
            container.style.opacity = '0';
            container.style.transition = 'all 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
        });
    </script>
    </body>

</html>