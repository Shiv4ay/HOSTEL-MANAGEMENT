<?php
require_once '../db.php';

$success = '';
$error = '';
$token = $_GET['token'] ?? '';

if (!$token) {
    $error = "Invalid or missing token.";
} else {
    // Check token
    $stmt = $conn->prepare("SELECT * FROM students WHERE reset_token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();

    if (!$student) {
        $error = "Invalid or expired token.";
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirmPassword'] ?? '';

        if (!$password || !$confirm) {
            $error = "Both fields are required.";
        } elseif ($password !== $confirm) {
            $error = "Passwords do not match.";
        } else {
            $hashed = password_hash($password, PASSWORD_BCRYPT);

            // Update password and clear token
            $update = $conn->prepare("UPDATE students SET password = ?, reset_token = NULL WHERE id = ?");
            $update->bind_param("si", $hashed, $student['id']);
            $update->execute();

            $success = "Password reset successful. <a href='login.php'>Login now</a>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrapper">
    <form method="POST">
        <h1>Reset Password</h1>

        <?php if ($error): ?>
            <div style="color:red;margin-bottom:10px;"><?php echo $error; ?></div>
        <?php elseif ($success): ?>
            <div style="color:green;margin-bottom:10px;"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if (!$success && $student): ?>
        <div class="input-box">
            <input type="password" name="password" placeholder="New Password" class="input-field" required />
            <i class="fa fa-lock icon"></i>
        </div>

        <div class="input-box">
            <input type="password" name="confirmPassword" placeholder="Confirm Password" class="input-field" required />
            <i class="fa fa-lock icon"></i>
        </div>

        <button type="submit" class="btn">Reset Password</button>
        <?php endif; ?>

        <div class="register-here" style="margin-top:15px;">
            <a href="login.php">Back to Login</a>
        </div>
    </form>
</div>
</body>
</html>
