<?php
session_start();
if (isset($_SESSION['admin'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Login</title>
  <link rel="stylesheet" href="admin-style.css" />
</head>
<body class="login-body"> 

  <div class="wrapper">
    <h1>Admin Login</h1>

    <form action="../php/login.php" method="POST">
      <div class="input-box">
        <input type="text" name="username"
               class="input-field" placeholder="Username" required />
      </div>
      <div class="input-box">
        <input type="password" name="password"
               class="input-field" placeholder="Password" required />
      </div>

      <button type="submit" class="btn">Login</button>

      <?php if (isset($_GET['error']) && $_GET['error'] === 'invalid'): ?>
        <p style="color:red;text-align:center;margin-top:10px">
          Invalid username or password
        </p>
      <?php endif; ?>

      <div class="register-here" style="margin-top: 15px;">
        <a href="forgot-password.php">Forgot Password?</a>
      </div>
    </form>
  </div>

</body>
</html>
