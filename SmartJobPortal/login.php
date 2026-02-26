<?php
// ============================================
// File: login.php
// Purpose: User & Admin login with session
// ============================================
require_once 'includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// If already logged in, redirect
if (isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }
if (isset($_SESSION['admin'])) { header('Location: admin/dashboard.php'); exit; }

$error = '';

// Admin hardcoded credentials (demo)
define('ADMIN_EMAIL', 'admin@smartjobportal.com');
define('ADMIN_PASS',  'admin123');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format.';
    } else {
        // Check admin credentials first
        if ($email === ADMIN_EMAIL && $password === ADMIN_PASS) {
            $_SESSION['admin'] = true;
            $_SESSION['admin_email'] = $email;
            header('Location: admin/dashboard.php');
            exit;
        }

        // Check user in database (prepared statement)
        $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $name, $hashedPass);
            $stmt->fetch();

            if (password_verify($password, $hashedPass)) {
                $_SESSION['user_id']   = $id;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                header('Location: index.php');
                exit;
            } else {
                $error = 'Incorrect password. Please try again.';
            }
        } else {
            $error = 'No account found with this email.';
        }
        $stmt->close();
    }
}

require_once 'includes/header.php';
?>

<div class="auth-page">
    <div class="auth-card">
        <div class="auth-icon">🔐</div>
        <h2>Welcome Back</h2>
        <p class="auth-sub">Sign in to your SmartJobPortal account</p>

        <?php if ($error): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" id="loginForm" novalidate>
            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-icon-wrap">
                    <i class="fas fa-envelope"></i>
                    <input type="email" id="email" name="email"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           placeholder="you@example.com" required autocomplete="email">
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-icon-wrap">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password" name="password"
                           placeholder="Enter your password" required>
                    <button type="button" class="toggle-password" aria-label="Toggle password">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-full" style="margin-top:8px;">
                <i class="fas fa-sign-in-alt"></i> Sign In
            </button>
        </form>

        <div class="auth-footer">
            <p>Don't have an account? <a href="register.php">Register here</a></p>
            <p style="margin-top:10px;font-size:0.8rem;background:var(--primary-light);padding:8px 12px;border-radius:8px;color:var(--primary);">
                <i class="fas fa-info-circle"></i>
                <strong>Admin demo:</strong> admin@smartjobportal.com / admin123
            </p>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
