<?php
// ============================================
// File: includes/header.php
// Purpose: Common HTML header + navigation
// ============================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentPage = basename($_SERVER['PHP_SELF']);
// Determine base path for links (admin pages are one level deeper)
$base = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? '../' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Job Portal</title>
    <link rel="stylesheet" href="<?= $base ?>css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- ===== Navigation Bar ===== -->
<nav class="navbar">
    <div class="nav-container">
        <a href="<?= $base ?>index.php" class="nav-logo">
            <i class="fas fa-briefcase"></i> SmartJobPortal
        </a>

        <!-- Hamburger for mobile -->
        <button class="hamburger" id="hamburger" aria-label="Toggle menu">
            <span></span><span></span><span></span>
        </button>

        <ul class="nav-links" id="navLinks">
            <li><a href="<?= $base ?>index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Home</a></li>
            <li><a href="<?= $base ?>jobs.php" class="<?= $currentPage === 'jobs.php' ? 'active' : '' ?>">Browse Jobs</a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="<?= $base ?>apply.php" class="<?= $currentPage === 'apply.php' ? 'active' : '' ?>">My Applications</a></li>
                <li class="nav-user">
                    <span><i class="fas fa-user-circle"></i> <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                </li>
                <li><a href="<?= $base ?>logout.php" class="btn-nav-logout">Logout</a></li>
            <?php elseif (isset($_SESSION['admin'])): ?>
                <li><a href="<?= $base ?>admin/dashboard.php">Admin Panel</a></li>
                <li><a href="<?= $base ?>logout.php" class="btn-nav-logout">Logout</a></li>
            <?php else: ?>
                <li><a href="<?= $base ?>login.php" class="<?= $currentPage === 'login.php' ? 'active' : '' ?>">Login</a></li>
                <li><a href="<?= $base ?>register.php" class="btn-nav-register">Register</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>
