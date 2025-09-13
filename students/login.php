<?php
session_start();
require_once '../db.php';

if (isset($_SESSION['student_logged_in'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = trim($_POST['loginInput']);
    $password = $_POST['loginPassword'];

    $stmt = $conn->prepare("SELECT * FROM students WHERE name = ? OR email = ?");
    $stmt->bind_param("ss", $input, $input);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['student_logged_in'] = true;
        $_SESSION['student'] = $user;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid name/email or password.";
    }

    $stmt->close();
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>
  <div class="wrapper">
    <form id="loginForm" method="POST" action="">
      <h1>Login</h1>

      <?php if ($error): ?>
        <div style="color: red; margin-bottom: 10px;"><?php echo $error; ?></div>
      <?php endif; ?>

      <div class="input-box">
        <input type="text" name="loginInput" placeholder="Username or Email" class="input-field" required />
        <i class="fa fa-user icon"></i>
      </div>
      <div class="input-box">
        <input type="password" name="loginPassword" placeholder="Password" class="input-field" required />
        <i class="fa fa-lock icon"></i>
      </div>
      <div class="remember-forgot">
        <label><input type="checkbox" /> Remember me</label>
        <a href="forgot-password.php">Forgot password?</a>
      </div><br>
      <button type="submit" class="btn">Login</button>
      <div class="register-here">
        <p>Don't have an account? <a href="register.php">Register here</a></p>
      </div>
    </form>
  </div>
</body>
</html>
