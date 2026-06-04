<?php
// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'courier_db';

// Create connection using PDO only (most compatible)
try {
    $conn = new PDO("mysql:host=$host;dbname=$database;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // If database doesn't exist, try to create it
    try {
        $conn = new PDO("mysql:host=$host;charset=utf8", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->exec("CREATE DATABASE IF NOT EXISTS $database");
        $conn->exec("USE $database");
        $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    } catch(Exception $e2) {
        die("Database connection failed. Please check your database configuration: " . $e->getMessage());
    }
}

// Helper functions
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data; // PDO uses prepared statements, so no manual escaping needed
}

function generate_tracking_id() {
    return 'CRT' . date('Y') . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
}

function redirect($url, $message = '') {
    if ($message) {
        $_SESSION['message'] = $message;
    }
    header("Location: $url");
    exit();
}

function display_message() {
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];
        unset($_SESSION['message']);
        return $message;
    }
    return '';
}

function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin';
}

function is_staff() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'staff';
}

function require_login() {
    if (!is_logged_in()) {
        redirect('../index.php', 'Please login to access this page.');
    }
}

function require_admin() {
    require_login();
    if (!is_admin()) {
        redirect('../index.php', 'Access denied. Admin privileges required.');
    }
}

function require_staff() {
    require_login();
    if (!is_staff() && !is_admin()) {
        redirect('../index.php', 'Access denied. Staff privileges required.');
    }
}
?>
