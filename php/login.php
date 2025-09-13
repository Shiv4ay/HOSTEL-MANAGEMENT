<?php
session_start();
require_once '../db.php';

$username = trim($_POST['username']);
$password = trim($_POST['password']);

$stmt = $conn->prepare("SELECT id, password_hash FROM admins WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

if ($admin && password_verify($password, $admin['password_hash'])) {
    $_SESSION['admin_id'] = $admin['id'];  // CRITICAL: session key used in auth.php
    header('Location: ../admin/admin-dashboard.php');

    exit;
} else {
    header("Location: ../admin-login.php?error=1");
    exit;
}
?>
