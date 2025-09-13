<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['student'])) {
    header("Location: ../index.html");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_SESSION['student']['id'];
    $message = trim($_POST['description']);

    if (!empty($message)) {
        $stmt = $conn->prepare("INSERT INTO complaints (student_id, message, status, submitted_at) VALUES (?, ?, 'Pending', NOW())");
        $stmt->bind_param("ss", $student_id, $message);
        if ($stmt->execute()) {
            header("Location: complaint.php?success=1");
            exit;
        } else {
            header("Location: complaint.php?error=1");
            exit;
        }
    } else {
        header("Location: complaint.php?error=2");
        exit;
    }
}
?>
