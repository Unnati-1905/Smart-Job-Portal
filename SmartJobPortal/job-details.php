<?php
// ============================================
// File: job-details.php
// Purpose: Display single job details + Apply button
// ============================================
require_once 'includes/db.php';
require_once 'includes/header.php';

// Validate and fetch job ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: jobs.php');
    exit;
}

$jobId = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT * FROM jobs WHERE id = ?");
$stmt->bind_param('i', $jobId);
$stmt->execute();
$result = $stmt->get_result();
$job = $result->fetch_assoc();
$stmt->close();

if (!$job) {
    header('Location: jobs.php');
    exit;
}

// Handle Apply Now (POST)
$applyMsg = '';
$applyType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply'])) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
    $userId = (int)$_SESSION['user_id'];

    // Check if already applied
    $check = $conn->prepare("SELECT id FROM applications WHERE user_id = ? AND job_id = ?");
    $check->bind_param('ii', $userId, $jobId);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $applyMsg = 'You have already applied for this job.';
        $applyType = 'error';
    } else {
        $ins = $conn->prepare("INSERT INTO applications (user_id, job_id, status) VALUES (?, ?, 'Pending')");
        $ins->bind_param('ii', $userId, $jobId);
        if ($ins->execute()) {
            $applyMsg = 'Application submitted successfully! We\'ll notify you about the status.';
            $applyType = 'success';
        } else {
            $applyMsg = 'Something went wrong. Please try again.';
            $applyType = 'error';
        }
        $ins->close();
    }
    $check->close();
}

$initials = strtoupper(substr($job['company'], 0, 2));
?>

<div class="job-details-wrapper">

    <?php if ($applyMsg): ?>
    <div class="alert alert-<?= $applyType === 'success' ? 'success' : 'error' ?>">
        <i class="fas fa-<?= $applyType === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
        <?= htmlspecialchars($applyMsg) ?>
    </div>
    <?php endif; ?>

    <!-- Breadcrumb -->
    <nav style="margin-bottom:20px;font-size:0.88rem;color:var(--text-muted);">
        <a href="index.php" style="color:var(--primary);">Home</a> &rsaquo;
        <a href="jobs.php" style="color:var(--primary);">Jobs</a> &rsaquo;
        <?= htmlspecialchars($job['title']) ?>
    </nav>

    <!-- Job Header Card -->
    <div class="job-details-card">
        <div class="job-details-header">
            <div class="job-details-logo"><?= $initials ?></div>
            <div class="job-details-title">
                <h1><?= htmlspecialchars($job['title']) ?></h1>
                <p class="company"><i class="fas fa-building"></i> <?= htmlspecialchars($job['company']) ?></p>
                <p style="color:var(--text-muted);font-size:0.85rem;margin-top:4px;">
                    <i class="fas fa-calendar-alt"></i> Posted <?= date('d M Y', strtotime($job['created_at'])) ?>
                </p>
            </div>
        </div>

        <!-- Meta Pills -->
        <div class="job-details-meta">
            <div class="meta-pill">
                <i class="fas fa-map-marker-alt"></i>
                <?= htmlspecialchars($job['location']) ?>
            </div>
            <div class="meta-pill">
                <i class="fas fa-rupee-sign"></i>
                <?= htmlspecialchars($job['salary']) ?>
            </div>
            <div class="meta-pill">
                <i class="fas fa-briefcase"></i>
                Full Time
            </div>
            <div class="meta-pill" style="background:#e8f5e9;color:#2e7d32;">
                <i class="fas fa-circle" style="font-size:8px;"></i>
                Actively Hiring
            </div>
        </div>

        <!-- Apply Button -->
        <?php if (isset($_SESSION['user_id'])): ?>
            <form method="POST">
                <button type="submit" name="apply" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Apply Now
                </button>
            </form>
        <?php elseif (isset($_SESSION['admin'])): ?>
            <p style="color:var(--text-muted);font-size:0.9rem;"><i class="fas fa-info-circle"></i> Logged in as admin. Applications are for job seekers.</p>
        <?php else: ?>
            <a href="login.php" class="btn btn-primary">
                <i class="fas fa-sign-in-alt"></i> Login to Apply
            </a>
            <a href="register.php" class="btn btn-outline" style="color:var(--primary);border-color:var(--primary);margin-left:10px;">
                Create Free Account
            </a>
        <?php endif; ?>
    </div>

    <!-- Description Card -->
    <div class="job-details-card">
        <div class="job-description">
            <h3><i class="fas fa-align-left" style="color:var(--primary)"></i> Job Description</h3>
            <p style="white-space:pre-line;"><?= nl2br(htmlspecialchars($job['description'])) ?></p>
        </div>
    </div>

    <!-- Back Button -->
    <a href="jobs.php" class="btn btn-outline" style="color:var(--primary);border-color:var(--primary);">
        <i class="fas fa-arrow-left"></i> Back to All Jobs
    </a>
</div>

<?php require_once 'includes/footer.php'; ?>
