<?php
/**
 * Facebook OAuth Redirect
 * Redirect user to Facebook OAuth authorization
 */

session_start();
require_once 'config/oauth.php';

// Generate and redirect to Facebook OAuth URL
$facebookAuthUrl = getFacebookAuthUrl();
header('Location: ' . $facebookAuthUrl);
exit();
?>
