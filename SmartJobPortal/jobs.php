<?php
// ============================================
// File: jobs.php
// Purpose: Browse & filter all job listings
// ============================================
require_once 'includes/db.php';
require_once 'includes/header.php';

// Get all distinct locations for filter dropdown
$locResult = $conn->query("SELECT DISTINCT location FROM jobs ORDER BY location");
$locations = $locResult->fetch_all(MYSQLI_ASSOC);

// Fetch all jobs (server-side pre-filter from hero search)
$search = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';

if ($search !== '') {
    $stmt = $conn->prepare("SELECT * FROM jobs WHERE title LIKE ? OR company LIKE ? OR location LIKE ? ORDER BY created_at DESC");
    $like = "%$search%";
    $stmt->bind_param('sss', $like, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
    $jobs = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    $result = $conn->query("SELECT * FROM jobs ORDER BY created_at DESC");
    $jobs = $result->fetch_all(MYSQLI_ASSOC);
}

$totalJobs = count($jobs);
?>

<!-- Page Banner -->
<div class="page-banner">
    <h1><i class="fas fa-briefcase"></i> Browse Jobs</h1>
    <p>Discover <?= $totalJobs ?> exciting career opportunities across India</p>
</div>

<section class="section">

    <!-- Filter Bar -->
    <div class="filter-bar">
        <i class="fas fa-filter" style="color:var(--primary);font-size:1.1rem;"></i>
        <input type="text" id="searchFilter"
               placeholder="Search by title or company..."
               value="<?= htmlspecialchars($search) ?>" />

        <select id="locationFilter">
            <option value="">All Locations</option>
            <?php foreach ($locations as $loc): ?>
                <option value="<?= htmlspecialchars($loc['location']) ?>">
                    <?= htmlspecialchars($loc['location']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button class="btn btn-primary btn-sm" onclick="document.getElementById('searchFilter').value='';document.getElementById('locationFilter').value='';document.querySelectorAll('.job-card[data-title]').forEach(c=>c.style.display='');document.getElementById('no-results').style.display='none';">
            <i class="fas fa-times"></i> Clear
        </button>
        <span style="color:var(--text-muted);font-size:0.88rem;white-space:nowrap;">
            <span id="visibleCount"><?= $totalJobs ?></span> jobs found
        </span>
    </div>

    <!-- Jobs Grid -->
    <div class="jobs-grid">
        <?php if (!empty($jobs)): ?>
            <?php foreach ($jobs as $i => $job):
                $initials = strtoupper(substr($job['company'], 0, 1));
            ?>
            <div class="job-card"
                 data-title="<?= htmlspecialchars(strtolower($job['title'])) ?>"
                 data-company="<?= htmlspecialchars(strtolower($job['company'])) ?>"
                 data-location="<?= htmlspecialchars(strtolower($job['location'])) ?>"
                 style="animation-delay: <?= $i * 60 ?>ms">
                <div class="job-card-header">
                    <div class="job-company-logo"><?= $initials ?></div>
                    <span class="job-badge"><i class="fas fa-circle" style="font-size:7px;color:#4caf50"></i> Hiring</span>
                </div>
                <h3><?= htmlspecialchars($job['title']) ?></h3>
                <p class="job-company-name"><?= htmlspecialchars($job['company']) ?></p>
                <div class="job-meta">
                    <span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($job['location']) ?></span>
                    <span><i class="fas fa-rupee-sign"></i> <?= htmlspecialchars($job['salary']) ?></span>
                    <span><i class="fas fa-calendar"></i> <?= date('d M Y', strtotime($job['created_at'])) ?></span>
                </div>
                <p class="job-desc"><?= htmlspecialchars($job['description']) ?></p>
                <div class="job-card-footer">
                    <a href="job-details.php?id=<?= $job['id'] ?>" class="btn btn-primary btn-sm">
                        Details <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="grid-column:1/-1;">
                <div class="empty-state">
                    <i class="fas fa-search"></i>
                    <h3>No jobs found</h3>
                    <p>Try adjusting your search terms or clear the filters.</p>
                </div>
            </div>
        <?php endif; ?>

        <!-- No results (client-side filter) -->
        <div id="no-results">
            <i class="fas fa-search" style="font-size:3rem;opacity:0.3;margin-bottom:12px;display:block;"></i>
            <h3>No jobs match your filter</h3>
            <p>Try different keywords or location.</p>
        </div>
    </div>
</section>

<script>
// Update visible count as user filters
(function () {
    const searchFilter = document.getElementById('searchFilter');
    const locationFilter = document.getElementById('locationFilter');
    const countEl = document.getElementById('visibleCount');
    const cards = document.querySelectorAll('.job-card[data-title]');

    function updateCount() {
        let n = 0;
        cards.forEach(c => { if (c.style.display !== 'none') n++; });
        if (countEl) countEl.textContent = n;
    }

    if (searchFilter) searchFilter.addEventListener('input', () => setTimeout(updateCount, 50));
    if (locationFilter) locationFilter.addEventListener('change', () => setTimeout(updateCount, 50));
})();
</script>

<?php require_once 'includes/footer.php'; ?>
