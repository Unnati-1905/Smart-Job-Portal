<?php
// ============================================
// File: index.php
// Purpose: Homepage with hero, features, and latest jobs
// ============================================
require_once 'includes/db.php';
require_once 'includes/header.php';

// Fetch latest 6 jobs from database
$stmt = $conn->prepare("SELECT * FROM jobs ORDER BY created_at DESC LIMIT 6");
$stmt->execute();
$result = $stmt->get_result();
$jobs = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Count stats for display
$totalJobs = $conn->query("SELECT COUNT(*) as c FROM jobs")->fetch_assoc()['c'];
$totalUsers = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
$totalApps = $conn->query("SELECT COUNT(*) as c FROM applications")->fetch_assoc()['c'];
?>

<!-- ===== HERO SECTION ===== -->
<section class="hero">
    <div class="hero-content">
        <div class="hero-badge"><i class="fas fa-star"></i> #1 Job Portal in India</div>

        <h1>Find Your <span>Dream Job</span><br>Start a New Journey</h1>

        <p>Connect with top employers and discover thousands of career opportunities across India and beyond.</p>

        <!-- Search Bar -->
        <div class="hero-search">
            <input type="text" id="heroSearch" placeholder="Search job title, company, skills..." />
            <button id="heroSearchBtn"><i class="fas fa-search"></i> Search</button>
        </div>

        <div class="hero-buttons">
            <a href="jobs.php" class="btn btn-white"><i class="fas fa-briefcase"></i> Browse All Jobs</a>
            <a href="register.php" class="btn btn-outline"><i class="fas fa-user-plus"></i> Create Account</a>
        </div>

        <!-- Hero Stats -->
        <div class="hero-stats">
            <div class="stat-item">
                <div class="stat-num"><?= number_format($totalJobs) ?>+</div>
                <div class="stat-label">Active Jobs</div>
            </div>
            <div class="stat-item">
                <div class="stat-num"><?= number_format($totalUsers) ?>+</div>
                <div class="stat-label">Registered Users</div>
            </div>
            <div class="stat-item">
                <div class="stat-num"><?= number_format($totalApps) ?>+</div>
                <div class="stat-label">Applications</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">50+</div>
                <div class="stat-label">Companies</div>
            </div>
        </div>
    </div>
</section>

<!-- ===== FEATURES SECTION ===== -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Why Choose Us</span>
            <h2>Everything You Need to<br>Land Your Next Job</h2>
            <p>SmartJobPortal gives you the tools, connections, and confidence to succeed in your career journey.</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-search"></i></div>
                <h3>Smart Job Search</h3>
                <p>Filter thousands of jobs by title, location, salary, and more. Find exactly what you're looking for in seconds.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-bolt"></i></div>
                <h3>One-Click Apply</h3>
                <p>Apply to your dream job instantly. No lengthy forms — just log in and apply with a single click.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-bell"></i></div>
                <h3>Track Applications</h3>
                <p>Monitor all your applications in real-time. Know when employers view, approve, or reject your profile.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                <h3>Verified Companies</h3>
                <p>Every employer on our platform is verified. Apply with confidence knowing every listing is legitimate.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-mobile-alt"></i></div>
                <h3>Mobile Friendly</h3>
                <p>Search and apply for jobs from any device, anywhere. Our portal is fully responsive and fast.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-lock"></i></div>
                <h3>Secure & Private</h3>
                <p>Your data is encrypted and secure. We never share your personal information without your consent.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===== LATEST JOBS SECTION ===== -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Latest Openings</span>
            <h2>Fresh Job Opportunities</h2>
            <p>Browse the most recently posted jobs from top companies hiring right now.</p>
        </div>

        <?php if (!empty($jobs)): ?>
        <div class="jobs-grid">
            <?php foreach ($jobs as $i => $job):
                $initials = strtoupper(substr($job['company'], 0, 1));
                $delay = $i * 80;
            ?>
            <div class="job-card" style="animation-delay: <?= $delay ?>ms"
                 data-title="<?= htmlspecialchars($job['title']) ?>"
                 data-company="<?= htmlspecialchars($job['company']) ?>"
                 data-location="<?= htmlspecialchars($job['location']) ?>">
                <div class="job-card-header">
                    <div class="job-company-logo"><?= $initials ?></div>
                    <span class="job-badge"><i class="fas fa-circle" style="font-size:7px;color:#4caf50"></i> Active</span>
                </div>
                <h3><?= htmlspecialchars($job['title']) ?></h3>
                <p class="job-company-name"><?= htmlspecialchars($job['company']) ?></p>
                <div class="job-meta">
                    <span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($job['location']) ?></span>
                    <span><i class="fas fa-rupee-sign"></i> <?= htmlspecialchars($job['salary']) ?></span>
                </div>
                <p class="job-desc"><?= htmlspecialchars($job['description']) ?></p>
                <div class="job-card-footer">
                    <span class="job-date"><i class="fas fa-calendar-alt"></i> <?= date('d M Y', strtotime($job['created_at'])) ?></span>
                    <a href="job-details.php?id=<?= $job['id'] ?>" class="btn btn-primary btn-sm">
                        View Details <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-briefcase"></i>
            <h3>No jobs available yet</h3>
            <p>Check back soon for exciting opportunities!</p>
        </div>
        <?php endif; ?>

        <div style="text-align:center;margin-top:40px;">
            <a href="jobs.php" class="btn btn-primary"><i class="fas fa-th-large"></i> View All Jobs</a>
        </div>
    </div>
</section>

<!-- ===== HOW IT WORKS SECTION ===== -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Simple Process</span>
            <h2>How SmartJobPortal Works</h2>
            <p>Get hired in 4 simple steps. It's fast, free, and designed for your success.</p>
        </div>
        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">1</div>
                <h3>Create Account</h3>
                <p>Sign up for free in under 2 minutes. No credit card required.</p>
            </div>
            <div class="step-card">
                <div class="step-number">2</div>
                <h3>Search Jobs</h3>
                <p>Browse thousands of jobs filtered by your skills and preferences.</p>
            </div>
            <div class="step-card">
                <div class="step-number">3</div>
                <h3>Apply Instantly</h3>
                <p>Click "Apply Now" on any job you love. One click is all it takes.</p>
            </div>
            <div class="step-card">
                <div class="step-number">4</div>
                <h3>Get Hired</h3>
                <p>Employers review your profile and reach out when you're a match.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===== CTA SECTION ===== -->
<section class="cta-section">
    <h2>Ready to Launch Your Career?</h2>
    <p>Join thousands of professionals who found their dream job through SmartJobPortal.</p>
    <a href="register.php" class="btn btn-white"><i class="fas fa-rocket"></i> Get Started Free</a>
</section>

<?php require_once 'includes/footer.php'; ?>
