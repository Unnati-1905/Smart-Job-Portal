/**
 * File: js/script.js
 * Smart Job Portal - Main JavaScript
 * Features: Form validation, show/hide password, animated counters, job filtering
 */

document.addEventListener('DOMContentLoaded', function () {

    // ============================================
    // 1. HAMBURGER MENU TOGGLE
    // ============================================
    const hamburger = document.getElementById('hamburger');
    const navLinks = document.getElementById('navLinks');

    if (hamburger && navLinks) {
        hamburger.addEventListener('click', function () {
            navLinks.classList.toggle('open');
            // Animate hamburger spans
            const spans = hamburger.querySelectorAll('span');
            hamburger.classList.toggle('active');
            if (hamburger.classList.contains('active')) {
                spans[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
                spans[1].style.opacity = '0';
                spans[2].style.transform = 'rotate(-45deg) translate(5px, -5px)';
            } else {
                spans[0].style.transform = '';
                spans[1].style.opacity = '';
                spans[2].style.transform = '';
            }
        });

        // Close nav on outside click
        document.addEventListener('click', function (e) {
            if (!hamburger.contains(e.target) && !navLinks.contains(e.target)) {
                navLinks.classList.remove('open');
                hamburger.classList.remove('active');
                hamburger.querySelectorAll('span').forEach(s => s.style.transform = s.style.opacity = '');
            }
        });
    }

    // ============================================
    // 2. SHOW / HIDE PASSWORD TOGGLE
    // ============================================
    document.querySelectorAll('.toggle-password').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const input = this.closest('.input-icon-wrap').querySelector('input');
            if (input.type === 'password') {
                input.type = 'text';
                this.innerHTML = '<i class="fas fa-eye-slash"></i>';
            } else {
                input.type = 'password';
                this.innerHTML = '<i class="fas fa-eye"></i>';
            }
        });
    });

    // ============================================
    // 3. FORM VALIDATION - Register
    // ============================================
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function (e) {
            const name = document.getElementById('name');
            const email = document.getElementById('email');
            const password = document.getElementById('password');
            const confirm = document.getElementById('confirm_password');
            let valid = true;

            clearErrors();

            if (!name.value.trim() || name.value.trim().length < 2) {
                showError(name, 'Name must be at least 2 characters.');
                valid = false;
            }

            if (!isValidEmail(email.value)) {
                showError(email, 'Please enter a valid email address.');
                valid = false;
            }

            if (password.value.length < 6) {
                showError(password, 'Password must be at least 6 characters.');
                valid = false;
            }

            if (password.value !== confirm.value) {
                showError(confirm, 'Passwords do not match.');
                valid = false;
            }

            if (!valid) e.preventDefault();
        });
    }

    // ============================================
    // 4. FORM VALIDATION - Login
    // ============================================
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function (e) {
            const email = document.getElementById('email');
            const password = document.getElementById('password');
            let valid = true;

            clearErrors();

            if (!isValidEmail(email.value)) {
                showError(email, 'Please enter a valid email address.');
                valid = false;
            }

            if (password.value.trim() === '') {
                showError(password, 'Password is required.');
                valid = false;
            }

            if (!valid) e.preventDefault();
        });
    }

    // ============================================
    // 5. FORM VALIDATION - Add Job (Admin)
    // ============================================
    const jobForm = document.getElementById('jobForm');
    if (jobForm) {
        jobForm.addEventListener('submit', function (e) {
            const fields = ['title', 'company', 'location', 'salary', 'description'];
            let valid = true;
            clearErrors();

            fields.forEach(function (id) {
                const el = document.getElementById(id);
                if (el && !el.value.trim()) {
                    showError(el, 'This field is required.');
                    valid = false;
                }
            });

            if (!valid) e.preventDefault();
        });
    }

    // ============================================
    // 6. LIVE JOB FILTER (Jobs Page)
    // ============================================
    const searchInput = document.getElementById('searchFilter');
    const locationFilter = document.getElementById('locationFilter');
    const jobCards = document.querySelectorAll('.job-card[data-title]');
    const noResults = document.getElementById('no-results');

    function filterJobs() {
        const query = (searchInput ? searchInput.value.toLowerCase() : '');
        const location = (locationFilter ? locationFilter.value.toLowerCase() : '');
        let visible = 0;

        jobCards.forEach(function (card) {
            const title = (card.dataset.title || '').toLowerCase();
            const company = (card.dataset.company || '').toLowerCase();
            const loc = (card.dataset.location || '').toLowerCase();

            const matchSearch = !query || title.includes(query) || company.includes(query);
            const matchLocation = !location || loc.includes(location);

            if (matchSearch && matchLocation) {
                card.style.display = '';
                card.style.animation = 'fadeInUp 0.4s ease both';
                visible++;
            } else {
                card.style.display = 'none';
            }
        });

        if (noResults) {
            noResults.style.display = visible === 0 ? 'block' : 'none';
        }
    }

    if (searchInput) searchInput.addEventListener('input', filterJobs);
    if (locationFilter) locationFilter.addEventListener('change', filterJobs);

    // ============================================
    // 7. ANIMATED COUNTERS (Admin Dashboard)
    // ============================================
    function animateCounter(el, target, duration) {
        let start = 0;
        const step = target / (duration / 16);
        const timer = setInterval(function () {
            start += step;
            if (start >= target) {
                el.textContent = target;
                clearInterval(timer);
            } else {
                el.textContent = Math.floor(start);
            }
        }, 16);
    }

    const counters = document.querySelectorAll('.counter-num');
    if (counters.length > 0) {
        // Use IntersectionObserver for trigger on scroll
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    const target = parseInt(entry.target.dataset.target || entry.target.textContent);
                    animateCounter(entry.target, target, 1200);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.3 });

        counters.forEach(function (counter) { observer.observe(counter); });
    }

    // ============================================
    // 8. FADE IN ON SCROLL (Intersection Observer)
    // ============================================
    const fadeEls = document.querySelectorAll('.job-card, .feature-card, .step-card, .stat-card');

    if ('IntersectionObserver' in window) {
        const fadeObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry, i) {
                if (entry.isIntersecting) {
                    setTimeout(function () {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, i * 80);
                    fadeObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        fadeEls.forEach(function (el) {
            el.style.opacity = '0';
            el.style.transform = 'translateY(24px)';
            el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            fadeObserver.observe(el);
        });
    }

    // ============================================
    // 9. HERO SEARCH -> redirect to jobs page
    // ============================================
    const heroSearchBtn = document.getElementById('heroSearchBtn');
    const heroSearchInput = document.getElementById('heroSearch');

    if (heroSearchBtn && heroSearchInput) {
        heroSearchBtn.addEventListener('click', function () {
            const q = heroSearchInput.value.trim();
            if (q) {
                window.location.href = 'jobs.php?q=' + encodeURIComponent(q);
            } else {
                window.location.href = 'jobs.php';
            }
        });

        heroSearchInput.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') heroSearchBtn.click();
        });
    }

    // ============================================
    // 10. AUTO-DISMISS ALERTS
    // ============================================
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(function () { alert.remove(); }, 500);
        }, 4000);
    });

    // ============================================
    // HELPERS
    // ============================================
    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function showError(input, message) {
        input.style.borderColor = '#f44336';
        let err = input.closest('.form-group') && input.closest('.form-group').querySelector('.field-error');
        if (!err) {
            err = document.createElement('p');
            err.className = 'field-error';
            err.style.cssText = 'color:#f44336;font-size:0.8rem;margin-top:5px;';
            const parent = input.closest('.input-icon-wrap') || input;
            parent.parentNode.appendChild(err);
        }
        err.textContent = message;
    }

    function clearErrors() {
        document.querySelectorAll('.field-error').forEach(function (e) { e.remove(); });
        document.querySelectorAll('input, textarea').forEach(function (el) {
            el.style.borderColor = '';
        });
    }

});
