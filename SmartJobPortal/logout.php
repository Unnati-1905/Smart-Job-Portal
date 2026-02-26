<?php
// ============================================
// File: logout.php
// Purpose: Destroy session and redirect to login
// ============================================
if (session_status() === PHP_SESSION_NONE) session_start();

// Destroy all session data
$_SESSION = [];
session_destroy();

// Redirect to homepage
header('Location: index.php');
exit;
?>
