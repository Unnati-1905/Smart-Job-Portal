<?php
// ============================================
// File: admin/manage-jobs.php
// Purpose: Admin can add, view, delete jobs
//          and update application statuses
// ============================================
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Admin guard
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}

$success = '';
$error   = '';

// ---- ADD JOB ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_job'])) {
    $title       = trim($_POST['title'] ?? '');
    $company     = trim($_POST['company'] ?? '');
    $location    = trim($_POST['location'] ?? '');
    $salary      = trim($_POST['salary'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (empty($title) || empty($company) || empty($location) || empty($salary) || empty($description)) {
        $error = 'All fields are required.';
    } else {
        $stmt = $conn->prepare("INSERT INTO jobs (title, company, location, salary, description) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('sssss', $title, $company, $location, $salary, $description);
        if ($stmt->execute()) {
            $success = 'Job posted successfully!';
        } else {
            $error = 'Failed to post job. Please try again.';
        }
        $stmt->close();
    }
}

// ---- DELETE JOB ----
if (isset($_GET['delete_job']) && is_numeric($_GET['delete_job'])) {
    $delId = (int)$_GET['delete_job'];
    $stmt = $conn->prepare("DELETE FROM jobs WHERE id = ?");
    $stmt->bind_param('i', $delId);
    $stmt->execute();
    $stmt->close();
    $success = 'Job deleted successfully.';
}

// ---- UPDATE APPLICATION STATUS ----
if (isset($_GET['app_id']) && isset($_GET['status'])) {
    $appId = (int)$_GET['app_id'];
    $newStatus = $_GET['status'];
    if (in_array($newStatus, ['Pending', 'Approved', 'Rejected'])) {
        $stmt = $conn->prepare("UPDATE applications SET status = ? WHERE id = ?");
        $stmt->bind_param('si', $newStatus, $appId);
        $stmt->execute();
        $stmt->close();
        $success = 'Application status updated to ' . $newStatus;
    }
}

// Fetch all jobs
$jobs = $conn->query("SELECT * FROM jobs ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

// Fetch all applications with details
$applications = $conn->query("
    SELECT a.id, a.status, a.applied_at,
           u.name AS user_name, u.email AS user_email,
           j.title AS job_title, j.company
    FROM applications a
    JOIN users u ON a.user_id = u.id
    JOIN jobs j ON a.job_id = j.id
    ORDER BY a.applied_at DESC
")->fetch_all(MYSQLI_ASSOC);

require_once '../includes/header.php';
?>

<div class="admin-layout">
    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <h3><i class="fas fa-user-shield"></i> Admin Panel</h3>
            <p><?= htmlspecialchars($_SESSION['admin_email'] ?? 'admin') ?></p>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="manage-jobs.php" class="active"><i class="fas fa-briefcase"></i> Manage Jobs</a>
            <a href="../jobs.php"><i class="fas fa-search"></i> View Portal</a>
            <a href="../logout.php" style="color:#ff6b6b;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="admin-content">

        <?php if ($success): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- ===== ADD JOB FORM ===== -->
        <h2><i class="fas fa-plus-circle" style="color:var(--primary)"></i> Post a New Job</h2>

        <div class="admin-form-card" style="margin-bottom:35px;">
            <form method="POST" id="jobForm" novalidate>
                <div class="form-row">
                    <div class="form-group">
                        <label for="title">Job Title *</label>
                        <input type="text" id="title" name="title" placeholder="e.g. Senior PHP Developer" required>
                    </div>
                    <div class="form-group">
                        <label for="company">Company Name *</label>
                        <input type="text" id="company" name="company" placeholder="e.g. TechCorp Solutions" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="location">Location *</label>
                        <input type="text" id="location" name="location" placeholder="e.g. Mumbai, India" required>
                    </div>
                    <div class="form-group">
                        <label for="salary">Salary Range *</label>
                        <input type="text" id="salary" name="salary" placeholder="e.g. ₹8,00,000 - ₹12,00,000/yr" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="description">Job Description *</label>
                    <textarea id="description" name="description" rows="5"
                              placeholder="Describe the role, responsibilities, and requirements..." required></textarea>
                </div>
                <button type="submit" name="add_job" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Post Job
                </button>
            </form>
        </div>

        <!-- ===== ALL JOBS TABLE ===== -->
        <h2><i class="fas fa-list" style="color:var(--primary)"></i> All Job Listings</h2>

        <div class="admin-table-wrap" style="margin-bottom:35px;">
            <div class="admin-table-header">
                <h3>Total: <?= count($jobs) ?> Jobs</h3>
                <input type="text" id="jobSearch" placeholder="Search jobs..."
                       style="padding:8px 14px;border:2px solid var(--border);border-radius:8px;outline:none;"
                       oninput="filterTable('jobSearch','jobTableBody')">
            </div>
            <?php if (!empty($jobs)): ?>
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Company</th>
                            <th>Location</th>
                            <th>Salary</th>
                            <th>Posted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="jobTableBody">
                        <?php foreach ($jobs as $job): ?>
                        <tr>
                            <td><?= $job['id'] ?></td>
                            <td><strong><?= htmlspecialchars($job['title']) ?></strong></td>
                            <td><?= htmlspecialchars($job['company']) ?></td>
                            <td><?= htmlspecialchars($job['location']) ?></td>
                            <td><?= htmlspecialchars($job['salary']) ?></td>
                            <td><?= date('d M Y', strtotime($job['created_at'])) ?></td>
                            <td style="white-space:nowrap;">
                                <a href="../job-details.php?id=<?= $job['id'] ?>" class="btn btn-primary btn-sm" target="_blank">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="manage-jobs.php?delete_job=<?= $job['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete this job? All applications will also be removed.')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state"><i class="fas fa-briefcase"></i><h3>No jobs posted yet</h3></div>
            <?php endif; ?>
        </div>

        <!-- ===== APPLICATIONS TABLE ===== -->
        <h2><i class="fas fa-file-alt" style="color:var(--primary)"></i> Manage Applications</h2>

        <div class="admin-table-wrap">
            <div class="admin-table-header">
                <h3>Total: <?= count($applications) ?> Applications</h3>
                <input type="text" id="appSearch" placeholder="Search applicants..."
                       style="padding:8px 14px;border:2px solid var(--border);border-radius:8px;outline:none;"
                       oninput="filterTable('appSearch','appTableBody')">
            </div>
            <?php if (!empty($applications)): ?>
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Applicant</th>
                            <th>Email</th>
                            <th>Job</th>
                            <th>Company</th>
                            <th>Status</th>
                            <th>Applied</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="appTableBody">
                        <?php foreach ($applications as $app):
                            $cls = ['Pending'=>'status-pending','Approved'=>'status-approved','Rejected'=>'status-rejected'];
                        ?>
                        <tr>
                            <td><?= $app['id'] ?></td>
                            <td><strong><?= htmlspecialchars($app['user_name']) ?></strong></td>
                            <td style="font-size:0.82rem;"><?= htmlspecialchars($app['user_email']) ?></td>
                            <td><?= htmlspecialchars($app['job_title']) ?></td>
                            <td><?= htmlspecialchars($app['company']) ?></td>
                            <td><span class="status-badge <?= $cls[$app['status']] ?? '' ?>"><?= $app['status'] ?></span></td>
                            <td><?= date('d M Y', strtotime($app['applied_at'])) ?></td>
                            <td style="white-space:nowrap;">
                                <?php if ($app['status'] !== 'Approved'): ?>
                                <a href="?app_id=<?= $app['id'] ?>&status=Approved"
                                   class="btn btn-sm" style="background:#e8f5e9;color:#2e7d32;border:1px solid #c8e6c9;"
                                   onclick="return confirm('Approve this application?')">
                                    <i class="fas fa-check"></i>
                                </a>
                                <?php endif; ?>
                                <?php if ($app['status'] !== 'Rejected'): ?>
                                <a href="?app_id=<?= $app['id'] ?>&status=Rejected"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Reject this application?')">
                                    <i class="fas fa-times"></i>
                                </a>
                                <?php endif; ?>
                                <?php if ($app['status'] !== 'Pending'): ?>
                                <a href="?app_id=<?= $app['id'] ?>&status=Pending"
                                   class="btn btn-sm" style="background:#fff8e1;color:#f57c00;border:1px solid #ffe0b2;">
                                    <i class="fas fa-undo"></i>
                                </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state"><i class="fas fa-inbox"></i><h3>No applications yet</h3></div>
            <?php endif; ?>
        </div>

    </main>
</div>

<script>
// Quick table filter function
function filterTable(inputId, tbodyId) {
    const query = document.getElementById(inputId).value.toLowerCase();
    const rows = document.getElementById(tbodyId).querySelectorAll('tr');
    rows.forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(query) ? '' : 'none';
    });
}
</script>

<?php require_once '../includes/footer.php'; ?>
