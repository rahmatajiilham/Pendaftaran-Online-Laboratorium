<?php
/**
 * Google OAuth Callback
 * Handle Google OAuth callback and user authentication
 */

session_start();
require_once 'config/conn.php';
require_once 'config/oauth.php';

// Check for errors
if (isset($_GET['error'])) {
    $error = $_GET['error'];
    $error_description = $_GET['error_description'] ?? 'Unknown error occurred';
    
    header('Location: auth_login.php?error=' . urlencode('Google login failed: ' . $error_description));
    exit();
}

// Check for authorization code
if (!isset($_GET['code'])) {
    header('Location: auth_login.php?error=' . urlencode('Authorization code not received'));
    exit();
}

// Verify state parameter
if (!isset($_GET['state']) || !verifyState($_GET['state'])) {
    header('Location: auth_login.php?error=' . urlencode('Invalid state parameter'));
    exit();
}

$code = $_GET['code'];

try {
    // Exchange code for access token
    $tokenData = getGoogleAccessToken($code);
    
    if (!$tokenData || !isset($tokenData['access_token'])) {
        throw new Exception('Failed to get access token from Google');
    }
    
    $accessToken = $tokenData['access_token'];
    
    // Get user information
    $userInfo = getGoogleUserInfo($accessToken);
    
    if (!$userInfo) {
        throw new Exception('Failed to get user information from Google');
    }
    
    // Validate required fields
    if (empty($userInfo['email']) || empty($userInfo['id'])) {
        throw new Exception('Incomplete user information from Google');
    }
    
    // Create or update user in database
    $user = createOrUpdateOAuthUser($conn, 'google', $userInfo);
    
    if (!$user) {
        throw new Exception('Failed to create or update user in database');
    }
    
    // Set session variables
    $_SESSION['user_logged_in'] = true;
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_provider'] = 'google';
    $_SESSION['user_picture'] = $user['picture'] ?? '';
    
    // Clear OAuth state
    unset($_SESSION['oauth_state']);
    
    // Redirect to user dashboard or form
    $success_message = 'Berhasil masuk dengan Google sebagai ' . $user['name'];
    header('Location: user_dashboard.php?success=' . urlencode($success_message));
    exit();
    
} catch (Exception $e) {
    error_log('Google OAuth Error: ' . $e->getMessage());
    header('Location: auth_login.php?error=' . urlencode('Google login failed: ' . $e->getMessage()));
    exit();
}
?>
