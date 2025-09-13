<?php
// ✅ Manually include PHPMailer classes (no Composer)
require_once __DIR__ . '/../vendor/phpmailer/PHPMailer.php';
require_once __DIR__ . '/../vendor/phpmailer/SMTP.php';
require_once __DIR__ . '/../vendor/phpmailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../db.php';

function sendPasswordResetEmail($email, $token) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'savageshiv21@gmail.com';       // Replace with your Gmail
        $mail->Password   = 'uslv qlxq syys duum';         // Use Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('yourgmail@gmail.com', 'Hostel Management');
        $mail->addAddress($email);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Reset Your Hostel Management Password';
        $mail->Body    = "Hi,<br><br>Click the link below to reset your password:<br>
            <a href='http://localhost/Hostel-Management/students/reset-password.php?token=$token'>
            Reset Password</a><br><br>This link will expire in 15 minutes.";

        $mail->send();
        return true;

    } catch (Exception $e) {
        return "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

// Main logic
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    $stmt = $conn->prepare("SELECT * FROM students WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();

    if ($student) {
        // Generate token
        $token = bin2hex(random_bytes(16));
        $conn->query("UPDATE students SET reset_token = '$token' WHERE email = '$email'");

        // Send email
        $sendResult = sendPasswordResetEmail($email, $token);
        if ($sendResult === true) {
            $success = "A reset link has been sent to your email.";
        } else {
            $error = $sendResult;
        }
    } else {
        $error = "No account found with that email.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrapper">
    <form method="POST">
        <h1>Forgot Password</h1>

        <?php if ($error): ?>
            <div style="color:red;margin-bottom:10px;"><?php echo $error; ?></div>
        <?php elseif ($success): ?>
            <div style="color:green;margin-bottom:10px;"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="input-box">
            <input type="email" name="email" placeholder="Enter your registered email" class="input-field" required />
            <i class="fa fa-envelope icon"></i>
        </div>

        <button type="submit" class="btn">Send Reset Link</button>
        <div class="register-here" style="margin-top:15px;">
            <a href="login.php">Back to Login</a>
        </div>
    </form>
</div>
</body>
</html>
