<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireAdmin() {
    if (!isAdmin()) {
        http_response_code(403);
        echo '<p style="color:red;padding:20px;">Access denied. Admins only.</p>';
        exit;
    }
}

function getUsername() {
    return $_SESSION['username'] ?? '';
}
?>
