<?php
session_start();

// Get admin username before destroying session
$admin_username = isset($_SESSION['admin_username']) ? $_SESSION['admin_username'] : 'Admin';

// Destroy all session data
session_unset();
session_destroy();

// Redirect to home page with success message
header('Location: home.php?success=' . urlencode("Logout berhasil! Sampai jumpa, $admin_username."));
exit();
?>
