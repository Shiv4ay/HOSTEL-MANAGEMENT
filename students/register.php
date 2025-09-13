<?php
session_start();
require_once __DIR__ . '/../db.php';

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirmPassword'] ?? '';

    // --- basic validation ---
    if (!$username || !$email || !$password || !$confirm) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid e‑mail address.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        // --- check uniqueness ---
        $stmt = $conn->prepare("SELECT id FROM students WHERE name = ? OR email = ?");
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows) {
            $error = 'Username or e‑mail already exists.';
        } else {
            // --- insert user ---
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare(
                "INSERT INTO students (name, email, password)
                 VALUES (?, ?, ?)"
            );
            $stmt->bind_param('sss', $username, $email, $hash);
            $stmt->execute();
            $success = 'Registered! Please log in.';
            header('Location: login.php?registered=1');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Register</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body style="display:flex;justify-content:center;align-items:center;height:100vh;margin:0;background:linear-gradient(to right,black,rgb(95,94,94));font-family:'Segoe UI',sans-serif;">

<div style="background:#fff;padding:40px 90px;border-radius:12px;box-shadow:0 0 20px rgba(0,0,0,.2);width:100%;max-width:400px;text-align:center;">
  <?php if($error): ?><p style="color:red;margin-bottom:18px;"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <form method="POST">
    <h1 style="margin-bottom:24px;font-size:28px;color:#333;">Register</h1>

    <div style="margin-bottom:20px;position:relative;">
      <input name="username" placeholder="Username" required
             style="width:100%;padding:12px 15px 12px 40px;border:1px solid #ccc;border-radius:8px;font-size:14px;">
      <i class="fa fa-user" style="position:absolute;top:50%;left:12px;transform:translateY(-50%);color:#888;"></i>
    </div>

    <div style="margin-bottom:20px;position:relative;">
      <input type="email" name="email" placeholder="Email" required
             style="width:100%;padding:12px 15px 12px 40px;border:1px solid #ccc;border-radius:8px;font-size:14px;">
      <i class="fa fa-envelope" style="position:absolute;top:50%;left:12px;transform:translateY(-50%);color:#888;"></i>
    </div>

    <div style="margin-bottom:20px;position:relative;">
      <input type="password" name="password" placeholder="Password" required
             style="width:100%;padding:12px 15px 12px 40px;border:1px solid #ccc;border-radius:8px;font-size:14px;">
      <i class="fa fa-lock" style="position:absolute;top:50%;left:12px;transform:translateY(-50%);color:#888;"></i>
    </div>

    <div style="margin-bottom:20px;position:relative;">
      <input type="password" name="confirmPassword" placeholder="Confirm Password" required
             style="width:100%;padding:12px 15px 12px 40px;border:1px solid #ccc;border-radius:8px;font-size:14px;">
      <i class="fa fa-lock" style="position:absolute;top:50%;left:12px;transform:translateY(-50%);color:#888;"></i>
    </div>

    <button style="width:100%;background:#0dc7f1;color:#000;padding:12px;border:none;border-radius:6px;font-size:16px;font-weight:bold;cursor:pointer;">Register</button>

    <p style="margin-top:20px;font-size:14px;">Already have an account?
      <a href="login.php" style="color:#007bff;text-decoration:none;">Login here</a>
    </p>
  </form>
</div>
</body>
</html>
