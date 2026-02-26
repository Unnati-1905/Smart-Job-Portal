<?php
// ============================================
// File: includes/footer.php
// Purpose: Common HTML footer
// ============================================
$base = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? '../' : '';
?>
<!-- ===== Footer ===== -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-brand">
            <h3><i class="fas fa-briefcase"></i> SmartJobPortal</h3>
            <p>Connecting talent with opportunity. Find your dream job today.</p>
        </div>
        <div class="footer-links">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="<?= $base ?>index.php">Home</a></li>
                <li><a href="<?= $base ?>jobs.php">Browse Jobs</a></li>
                <li><a href="<?= $base ?>register.php">Register</a></li>
                <li><a href="<?= $base ?>login.php">Login</a></li>
            </ul>
        </div>
        <div class="footer-contact">
            <h4>Contact</h4>
            <p><i class="fas fa-envelope"></i> support@smartjobportal.com</p>
            <p><i class="fas fa-phone"></i> +91 98765 43210</p>
            <p><i class="fas fa-map-marker-alt"></i> Mumbai, India</p>
        </div>
        <div class="footer-social">
            <h4>Follow Us</h4>
            <div class="social-icons">
                <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin"></i></a>
                <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> SmartJobPortal. All rights reserved. Built with <i class="fas fa-heart" style="color:#e74c3c"></i> in India.</p>
    </div>
</footer>

<script src="<?= $base ?>js/script.js"></script>
</body>
</html>
