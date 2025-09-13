<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Create Account</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>
  <div class="wrapper">
    <form action="create_account.php" method="POST">
      <h1>Create Account</h1>

      <div class="input-box">
        <input type="text" name="username" class="input-field" placeholder="Username" required />
        <i class="fa fa-user icon"></i>
      </div>

      <div class="input-box">
        <input type="email" name="email" class="input-field" placeholder="Email ID" required />
        <i class="fa fa-envelope icon"></i>
      </div>

      <div class="input-box">
        <input type="password" name="password" class="input-field" placeholder="Password" required />
        <i class="fa fa-lock icon"></i>
      </div>

      <div class="input-box">
        <input type="password" name="confirm_password" class="input-field" placeholder="Confirm Password" required />
        <i class="fa fa-lock icon"></i>
      </div>

      <button type="submit" class="btn">Sign Up</button>

      <div class="register-here">
        <p>Already have an account?
          <a href="login.html">Login here</a>
        </p>
      </div>
    </form>r
  </div>
</body>
</html>
