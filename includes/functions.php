<?php
/**
 * Common helper functions used across the site
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Sanitize any user input
function clean($conn, $data) {
    return htmlspecialchars(trim($conn->real_escape_string($data)));
}

// Is a customer logged in?
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Is an admin logged in?
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

// Force login for protected customer pages
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

// Force login for protected admin pages
function requireAdmin() {
    if (!isAdminLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

// Format price consistently (PKR)
function formatPrice($price) {
    return "Rs. " . number_format($price, 0);
}

// Count items currently in the logged-in user's cart
function getCartCount($conn) {
    if (!isLoggedIn()) return 0;
    $stmt = $conn->prepare("SELECT COALESCE(SUM(quantity),0) AS total FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    return $result['total'];
}

// Flash message helpers (success/error banners after redirects)
function setFlash($type, $message) {
    $_SESSION['flash_' . $type] = $message;
}

function showFlash() {
    foreach (['success', 'error'] as $type) {
        if (!empty($_SESSION['flash_' . $type])) {
            $class = $type === 'success' ? 'alert-success' : 'alert-danger';
            echo '<div class="alert ' . $class . ' alert-dismissible fade show m-3" role="alert">'
                . htmlspecialchars($_SESSION['flash_' . $type])
                . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
            unset($_SESSION['flash_' . $type]);
        }
    }
}
