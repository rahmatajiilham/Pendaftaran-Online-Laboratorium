<?php
/**
 * Facebook OAuth Callback
 * Handle Facebook OAuth callback and user authentication
 */

session_start();
require_once 'config/conn.php';
require_once 'config/oauth.php';

// Check for errors
if (isset($_GET['error'])) {
    $error = $_GET['error'];
    $error_description = $_GET['error_description'] ?? 'Unknown error occurred';
    
    header('Location: auth_login.php?error=' . urlencode('Facebook login failed: ' . $error_description));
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
    $tokenData = getFacebookAccessToken($code);
    
    if (!$tokenData || !isset($tokenData['access_token'])) {
        throw new Exception('Failed to get access token from Facebook');
    }
    
    $accessToken = $tokenData['access_token'];
    
    // Get user information
    $userInfo = getFacebookUserInfo($accessToken);
    
    if (!$userInfo) {
        throw new Exception('Failed to get user information from Facebook');
    }
    
    // Validate required fields
    if (empty($userInfo['email']) || empty($userInfo['id'])) {
        throw new Exception('Incomplete user information from Facebook');
    }
    
    // Create or update user in database
    $user = createOrUpdateOAuthUser($conn, 'facebook', $userInfo);
    
    if (!$user) {
        throw new Exception('Failed to create or update user in database');
    }
    
    // Set session variables
    $_SESSION['user_logged_in'] = true;
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_provider'] = 'facebook';
    $_SESSION['user_picture'] = $user['picture'] ?? '';
    
    // Clear OAuth state
    unset($_SESSION['oauth_state']);
    
    // Redirect to user dashboard or form
    $success_message = 'Berhasil masuk dengan Facebook sebagai ' . $user['name'];
    header('Location: user_dashboard.php?success=' . urlencode($success_message));
    exit();
    
} catch (Exception $e) {
    error_log('Facebook OAuth Error: ' . $e->getMessage());
    header('Location: auth_login.php?error=' . urlencode('Facebook login failed: ' . $e->getMessage()));
    exit();
}
?>
