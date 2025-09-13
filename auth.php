<?php
/**
 * auth.php — Protects admin-only pages
 * Place this file in: C:/xampp/htdocs/Hostel-Management/auth.php
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start(); // Start session if not already started
}

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    // Not logged in → redirect to login page
    header('Location: ../admin/admin-login.php');  // relative path if admin-login.php is inside /admin
    exit;
}
