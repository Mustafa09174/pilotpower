<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if the user is currently logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Check if the currently logged in user is an admin
 */
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Redirects the user to the login page if they are not logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: /pilot%20power/login.php");
        exit;
    }
}

/**
 * Redirects the user to the homepage if they are not an admin
 */
function requireAdmin() {
    if (!isAdmin()) {
        header("Location: /pilot%20power/index.php");
        exit;
    }
}

/**
 * Get the currently logged in user's ID
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}
?>
