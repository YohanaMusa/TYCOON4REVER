<?php
// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Function to generate CSRF token
 */
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); // Generate a secure random token
    }
    return $_SESSION['csrf_token'];
}

/**
 * Function to verify CSRF token
 */
function verify_csrf($token) {
    if (empty($token) || empty($_SESSION['csrf_token'])) {
        return false;  // CSRF token missing
    }
    return hash_equals($_SESSION['csrf_token'], $token); // Secure comparison
}

/**
 * Function to print hidden CSRF token input field
 */
function csrf_input() {
    $token = generate_csrf_token();
    echo '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
}
?>
