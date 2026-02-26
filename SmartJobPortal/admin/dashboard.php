<?php
// ============================================
// File: admin/dashboard.php
// Purpose: Admin dashboard with stats and overview
// ============================================
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Admin guard
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}

// Fetch statistics
$totalJobs  = $conn->query("SELECT COUNT(*) AS c FROM jobs")->fetch_assoc()['c'];
$totalUsers = $conn->query("SELECT COUNT(*) AS c FROM users")->fetch_assoc()['c'];
$totalApps  = $conn->query("SELECT COUNT(*) AS c FROM applications")->fetch_assoc()['c'];
$pendingApps = $conn->query("SELECT COUNT(*) AS c FROM applications WHERE status='Pending'")->fetch_assoc()['c'];
$approvedApps = $conn->query("SELECT COUNT(*) AS c FROM applications WHERE status='Approved'")->fetch_assoc()['c'];
$rejectedApps = $conn->query("SELECT COUNT(*) AS c FROM applications WHERE status='Rejected'")->fetch_assoc()['c'];

// Recent applications (latest 10)
$recentApps = $conn->query("
    SELECT a.id, a.status, a.applied_at, u.name AS user_name, j.title AS job_title, j.company
    FROM applications a
    JOIN users u ON a.user_id = u.id
    JOIN jobs j ON a.job_id = j.id
    ORDER BY a.applied_at DESC
    LIMIT 10
")->fetch_all(MYSQLI_ASSOC);

require_once '../includes/header.php';
?>

<div class="admin-layout">
    <!-- ===== SIDEBAR ===== -->
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <h3><i class="fas fa-user-shield"></i> Admin Panel</h3>
            <p><?= htmlspecialchars($_SESSION['admin_email'] ?? 'admin') ?></p>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="manage-jobs.php"><i class="fas fa-briefcase"></i> Manage Jobs</a>
            <a href="../jobs.php"><i class="fas fa-search"></i> View Portal</a>
            <a href="../logout.php" style="color:#ff6b6b;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <!-- ===== MAIN CONTENT ===== -->
    <main class="admin-content">
        <h2>📊 Dashboard Overview</h2>

        <!-- Stat Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-card-icon icon-blue"><i class="fas fa-briefcase"></i></div>
                <div class="stat-card-info">
                    <h3 class="counter-num" data-target="<?= $totalJobs ?>"><?= $totalJobs ?></h3>
                    <p>Total Jobs</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon icon-green"><i class="fas fa-users"></i></div>
                <div class="stat-card-info">
                    <h3 class="counter-num" data-target="<?= $totalUsers ?>"><?= $totalUsers ?></h3>
                    <p>Registered Users</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon icon-orange"><i class="fas fa-file-alt"></i></div>
                <div class="stat-card-info">
                    <h3 class="counter-num" data-target="<?= $totalApps ?>"><?= $totalApps ?></h3>
                    <p>Applications</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon icon-red"><i class="fas fa-clock"></i></div>
                <div class="stat-card-info">
                    <h3 class="counter-num" data-target="<?= $pendingApps ?>"><?= $pendingApps ?></h3>
                    <p>Pending Review</p>
                </div>
            </div>
        </div>

        <!-- Application Summary Bar -->
        <div style="background:white;border-radius:12px;padding:24px;box-shadow:var(--shadow);margin-bottom:28px;">
            <h3 style="margin-bottom:16px;font-weight:700;">Application Status Overview</h3>
            <?php if ($totalApps > 0):
                $pendingPct  = round(($pendingApps  / $totalApps) * 100);
                $approvedPct = round(($approvedApps / $totalApps) * 100);
                $rejectedPct = round(($rejectedApps / $totalApps) * 100);
            ?>
            <div style="display:flex;height:20px;border-radius:10px;overflow:hidden;margin-bottom:12px;">
                <div style="width:<?= $pendingPct ?>%;background:#ff9800;" title="Pending <?= $pendingPct ?>%"></div>
                <div style="width:<?= $approvedPct ?>%;background:#4caf50;" title="Approved <?= $approvedPct ?>%"></div>
                <div style="width:<?= $rejectedPct ?>%;background:#f44336;" title="Rejected <?= $rejectedPct ?>%"></div>
            </div>
            <div style="display:flex;gap:20px;font-size:0.85rem;flex-wrap:wrap;">
                <span><span style="display:inline-block;width:12px;height:12px;background:#ff9800;border-radius:50%;margin-right:5px;"></span>Pending: <?= $pendingApps ?> (<?= $pendingPct ?>%)</span>
                <span><span style="display:inline-block;width:12px;height:12px;background:#4caf50;border-radius:50%;margin-right:5px;"></span>Approved: <?= $approvedApps ?> (<?= $approvedPct ?>%)</span>
                <span><span style="display:inline-block;width:12px;height:12px;background:#f44336;border-radius:50%;margin-right:5px;"></span>Rejected: <?= $rejectedApps ?> (<?= $rejectedPct ?>%)</span>
            </div>
            <?php else: ?>
            <p style="color:var(--text-muted);">No applications yet.</p>
            <?php endif; ?>
        </div>

        <!-- Recent Applications Table -->
        <div class="admin-table-wrap">
            <div class="admin-table-header">
                <h3><i class="fas fa-clock" style="color:var(--primary)"></i> Recent Applications</h3>
                <a href="manage-jobs.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add New Job</a>
            </div>

            <?php if (!empty($recentApps)): ?>
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Applicant</th>
                            <th>Job Title</th>
                            <th>Company</th>
                            <th>Status</th>
                            <th>Applied On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentApps as $i => $app): ?>
                        <tr>
                            <td><?= $app['id'] ?></td>
                            <td><strong><?= htmlspecialchars($app['user_name']) ?></strong></td>
                            <td><?= htmlspecialchars($app['job_title']) ?></td>
                            <td><?= htmlspecialchars($app['company']) ?></td>
                            <td>
                                <?php
                                $cls = ['Pending'=>'status-pending','Approved'=>'status-approved','Rejected'=>'status-rejected'];
                                ?>
                                <span class="status-badge <?= $cls[$app['status']] ?? '' ?>"><?= $app['status'] ?></span>
                            </td>
                            <td><?= date('d M Y', strtotime($app['applied_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>No applications yet</h3>
            </div>
            <?php endif; ?>
        </div>

    </main>
</div>

<?php require_once '../includes/footer.php'; ?>
