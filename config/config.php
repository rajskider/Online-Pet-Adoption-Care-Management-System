<?php
session_start();

// Site Configuration
define('SITE_NAME', 'PetCare - Online Pet Adoption');
define('SITE_URL', 'http://localhost/PET');
define('ADMIN_EMAIL', 'admin@petcare.com');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'petcare_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// File Upload Configuration
define('UPLOAD_PATH', 'uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'pdf']);

// Security
define('HASH_ALGO', PASSWORD_DEFAULT);
define('SESSION_TIMEOUT', 3600); // 1 hour

// Include database connection
require_once 'database.php';

// Helper functions
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function redirect($url) {
    header("Location: " . SITE_URL . "/" . $url);
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function checkAuth() {
    if (!isLoggedIn()) {
        redirect('auth/login.php');
    }
}

function checkAdminAuth() {
    if (!isAdmin()) {
        redirect('index.php');
    }
}
?>
