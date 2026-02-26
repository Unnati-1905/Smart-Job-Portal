<?php
// ============================================
// File: includes/db.php
// Purpose: Secure database connection using mysqli
// ============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Change to your MySQL username
define('DB_PASS', '');           // Change to your MySQL password
define('DB_NAME', 'smart_job_portal');

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die('<div style="font-family:sans-serif;color:red;padding:20px;">
        <h3>Database Connection Failed</h3>
        <p>' . mysqli_connect_error() . '</p>
        <p>Please ensure MySQL is running and credentials in <code>includes/db.php</code> are correct.</p>
    </div>');
}

// Set charset to prevent encoding issues
mysqli_set_charset($conn, 'utf8mb4');
?>
