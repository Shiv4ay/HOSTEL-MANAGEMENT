<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['student_logged_in'])) {
    header("Location: login.php");
    exit();
}

$studentId = $_SESSION['student']['id'];

if (isset($_FILES['profile_img']) && $_FILES['profile_img']['error'] === 0) {
    $fileTmp = $_FILES['profile_img']['tmp_name'];
    $fileName = basename($_FILES['profile_img']['name']);
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowedExts = ['jpg', 'jpeg', 'png', 'gif'];

    if (!in_array($fileExt, $allowedExts)) {
        die("Only image files (jpg, jpeg, png, gif) are allowed.");
    }

    $newFileName = 'profile_' . $studentId . '_' . time() . '.' . $fileExt;
    $uploadDir = '../uploads/';
    $targetPath = $uploadDir . $newFileName;

    if (move_uploaded_file($fileTmp, $targetPath)) {
        $stmt = $conn->prepare("UPDATE students SET profile_img = ? WHERE id = ?");
        $stmt->bind_param("si", $newFileName, $studentId);
        $stmt->execute();

        // Update session
        $_SESSION['student']['profile_img'] = $newFileName;

        header("Location: profile.php");
        exit();
    } else {
        die("Failed to move uploaded file.");
    }
} else {
    die("Image upload failed.");
}
?>
