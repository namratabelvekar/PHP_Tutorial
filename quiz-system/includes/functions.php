<?php
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/SessionManager.php';

SessionManager::start();

$conn = db();

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function isLoggedIn() {
    return SessionManager::isLoggedIn();
}

function isAdminLoggedIn() {
    return SessionManager::isAdminLoggedIn();
}

function flash($type, $message) {
    SessionManager::flash($type, $message);
}

function getFlash() {
    SessionManager::getFlash();
}

function formatDate($date) {
    return date('d M Y, h:i A', strtotime($date));
}

function calculatePercentage($score, $total) {
    return $total > 0 ? round(($score / $total) * 100, 2) : 0;
}

function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function csrfField() {
    $token = generateCSRFToken();
    return '<input type="hidden" name="csrf_token" value="' . $token . '">';
}

function getBaseUrl() {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scriptPath = dirname($_SERVER['SCRIPT_NAME'] ?? '');
    $baseUrl = rtrim(str_replace(['\\', '/Admin', '/includes'], ['', '', ''], $scriptPath), '/');
    return $baseUrl;
}
?>
