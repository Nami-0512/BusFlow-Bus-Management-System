<?php
session_start();

$host = 'localhost';
$dbname = 'bus_management_system';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Database connection failed. Please import database/bus_management.sql and check includes/config.php. Error: ' . $e->getMessage());
}

// Generate secure random bytes
function secure_random_bytes($length) {
    $strong = false;
    $bytes = openssl_random_pseudo_bytes($length, $strong);

    if ($bytes === false || !$strong) {
        throw new Exception('Secure random generation failed.');
    }

    return $bytes;
}

// Safe string comparison for older PHP
function secure_equals($known, $user) {
    if (!is_string($known) || !is_string($user) || strlen($known) !== strlen($user)) {
        return false;
    }

    $result = 0;

    for ($i = 0; $i < strlen($known); $i++) {
        $result |= ord($known[$i]) ^ ord($user[$i]);
    }

    return $result === 0;
}

// Escape output
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Redirect
function redirect($path) {
    header('Location: ' . $path);
    exit;
}

// Admin authentication
function is_admin() {
    return !empty($_SESSION['admin_id']);
}

function is_user() {
    return !empty($_SESSION['user_id']);
}

function clear_admin_session() {
    unset($_SESSION['admin_id'], $_SESSION['admin_name']);
}

function clear_user_session() {
    unset($_SESSION['user_id'], $_SESSION['user_name']);
}

function require_admin() {
    if (!is_admin()) {
        redirect('../admin/login.php');
    }
}

function require_user() {
    if (!is_user()) {
        redirect('../user/login.php');
    }
}

// Generate ticket number
function ticket_no() {
    return 'BMS' . date('Ymd') . strtoupper(substr(bin2hex(secure_random_bytes(3)), 0, 6));
}

// Generate CSRF token
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(secure_random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// Verify CSRF token
function verify_csrf() {
    $token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';

    if (!is_string($token) || empty($_SESSION['csrf_token']) || !secure_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit('Your session token expired or is invalid. Please go back and try again.');
    }
}

// Format time
function format_time($time) {
    return date('h:i A', strtotime($time));
}

// Current page name
function page_name() {
    return basename($_SERVER['PHP_SELF']);
}
?>