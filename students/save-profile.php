<?php
session_start();
require_once __DIR__ . '/../db.php';

// Check if student is logged in
if (!isset($_SESSION['student_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Get student ID from session
$student_id = $_SESSION['student']['id'];

// Get updated data from POST
$name  = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');

// Validate fields (basic)
if ($name && $email && $phone) {
    // Update student data
    $stmt = $conn->prepare("UPDATE students SET name = ?, email = ?, phone = ? WHERE id = ?");
    $stmt->bind_param("sssi", $name, $email, $phone, $student_id);
    $stmt->execute();

    // Refresh session data with updated info
    $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $_SESSION['student'] = $result->fetch_assoc();

    // Redirect back to profile
    header("Location: profile.php?updated=1");
    exit();
} else {
    // Incomplete form submission
    header("Location: profile.php?error=1");
    exit();
}
?>
