<?php
// ============================================
// File: apply.php
// Purpose: User's application history & status
// ============================================
require_once 'includes/db.php';
require_once 'includes/header.php';

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = (int)$_SESSION['user_id'];

// Fetch user's applications with job details
$stmt = $conn->prepare("
    SELECT a.id, a.status, a.applied_at,
           j.title, j.company, j.location, j.salary, j.id AS job_id
    FROM applications a
    INNER JOIN jobs j ON a.job_id = j.id
    WHERE a.user_id = ?
    ORDER BY a.applied_at DESC
");
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();
$applications = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Status badge helper
function statusBadge($status) {
    $map = [
        'Pending'  => 'status-pending',
        'Approved' => 'status-approved',
        'Rejected' => 'status-rejected',
    ];
    $icons = [
        'Pending'  => 'fa-clock',
        'Approved' => 'fa-check-circle',
        'Rejected' => 'fa-times-circle',
    ];
    $class = $map[$status] ?? 'status-pending';
    $icon  = $icons[$status] ?? 'fa-clock';
    return "<span class='status-badge $class'><i class='fas $icon'></i> $status</span>";
}
?>

<div class="page-banner">
    <h1><i class="fas fa-clipboard-list"></i> My Applications</h1>
    <p>Track the status of all your job applications in one place</p>
</div>

<div class="applications-page">

    <!-- Quick Stats -->
    <div style="display:flex;gap:16px;flex-wrap:wrap;margin-bottom:30px;">
        <?php
        $counts = ['Pending' => 0, 'Approved' => 0, 'Rejected' => 0];
        foreach ($applications as $app) $counts[$app['status']]++;
        $statStyle = [
            'Pending'  => ['icon-orange', 'fa-clock'],
            'Approved' => ['icon-green', 'fa-check-circle'],
            'Rejected' => ['icon-red', 'fa-times-circle'],
        ];
        foreach ($counts as $status => $count):
            [$iconClass, $faIcon] = $statStyle[$status];
        ?>
        <div style="background:white;border-radius:12px;padding:16px 24px;box-shadow:var(--shadow);display:flex;align-items:center;gap:14px;flex:1;min-width:140px;">
            <div class="stat-card-icon <?= $iconClass ?>"><i class="fas <?= $faIcon ?>"></i></div>
            <div>
                <div style="font-size:1.6rem;font-weight:800;"><?= $count ?></div>
                <div style="font-size:0.82rem;color:var(--text-muted);"><?= $status ?></div>
            </div>
        </div>
        <?php endforeach; ?>
        <div style="background:white;border-radius:12px;padding:16px 24px;box-shadow:var(--shadow);display:flex;align-items:center;gap:14px;flex:1;min-width:140px;">
            <div class="stat-card-icon icon-blue"><i class="fas fa-layer-group"></i></div>
            <div>
                <div style="font-size:1.6rem;font-weight:800;"><?= count($applications) ?></div>
                <div style="font-size:0.82rem;color:var(--text-muted);">Total Applied</div>
            </div>
        </div>
    </div>

    <h2><i class="fas fa-list" style="color:var(--primary)"></i> Application History</h2>

    <?php if (!empty($applications)): ?>
        <?php foreach ($applications as $i => $app): ?>
        <div class="application-item" style="animation-delay:<?= $i * 80 ?>ms">
            <div class="app-info">
                <h4><?= htmlspecialchars($app['title']) ?></h4>
                <p>
                    <i class="fas fa-building" style="color:var(--primary)"></i>
                    <?= htmlspecialchars($app['company']) ?> &nbsp;&bull;&nbsp;
                    <i class="fas fa-map-marker-alt" style="color:var(--primary)"></i>
                    <?= htmlspecialchars($app['location']) ?> &nbsp;&bull;&nbsp;
                    <?= htmlspecialchars($app['salary']) ?>
                </p>
                <p style="margin-top:5px;font-size:0.8rem;color:var(--text-muted);">
                    <i class="fas fa-calendar-check"></i> Applied on <?= date('d M Y, h:i A', strtotime($app['applied_at'])) ?>
                </p>
            </div>
            <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                <?= statusBadge($app['status']) ?>
                <a href="job-details.php?id=<?= $app['job_id'] ?>" class="btn btn-primary btn-sm">
                    View Job
                </a>
            </div>
        </div>
        <?php endforeach; ?>

    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-clipboard"></i>
            <h3>No applications yet</h3>
            <p>You haven't applied to any jobs yet. Start browsing and apply today!</p>
            <a href="jobs.php" class="btn btn-primary" style="margin-top:18px;">
                <i class="fas fa-search"></i> Browse Jobs
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
