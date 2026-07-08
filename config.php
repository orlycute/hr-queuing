<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'hr_queuing_system');

// Application configuration
define('SITE_NAME', 'HR Queuing System');
define('COMPANY_NAME', 'Human Resource Management Office');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set timezone
date_default_timezone_set('Asia/Manila');

// Start session only if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Set dark mode preference
if (!isset($_SESSION['dark_mode'])) {
    $_SESSION['dark_mode'] = false;
}

if (isset($_GET['toggle_dark'])) {
    $_SESSION['dark_mode'] = !$_SESSION['dark_mode'];
    header('Location: ' . strtok($_SERVER['HTTP_REFERER'], '?'));
    exit;
}
?>