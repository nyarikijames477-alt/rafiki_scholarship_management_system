<?php
// ============================================================
// Shared helper functions (session, security, formatting)
// ============================================================

// Start session once for the whole site
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Escape output to prevent XSS attacks
function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

// ---- CSRF protection (stops forged form submissions) ----
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function verify_csrf() {
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

// ---- Login helpers ----
function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

// Stop and redirect if the visitor is not logged in
function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

// Stop and redirect unless the visitor is a logged-in ADMIN.
// Only called from pages inside /admin, so 'login.php' resolves to admin/login.php
function require_admin() {
    if (empty($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
        header('Location: login.php');
        exit;
    }
}

// Human-readable status labels
function status_label($status) {
    $labels = [
        'draft'         => 'Draft',
        'submitted'     => 'Submitted',
        'under_review'  => 'Under Review',
        'shortlisted'   => 'Shortlisted',
        'approved'      => 'Approved',
        'rejected'      => 'Not Successful',
    ];
    return $labels[$status] ?? ucfirst($status);
}

// CSS class for the status badge colour
function status_class($status) {
    $classes = [
        'draft'         => 'badge-gray',
        'submitted'     => 'badge-blue',
        'under_review'  => 'badge-yellow',
        'shortlisted'   => 'badge-green',
        'approved'      => 'badge-green',
        'rejected'      => 'badge-red',
    ];
    return $classes[$status] ?? 'badge-gray';
}
