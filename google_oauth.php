<?php
/**
 * Google OAuth Redirect
 * Redirect user to Google OAuth authorization
 */

session_start();
require_once 'config/oauth.php';

// Generate and redirect to Google OAuth URL
$googleAuthUrl = getGoogleAuthUrl();
header('Location: ' . $googleAuthUrl);
exit();
?>
