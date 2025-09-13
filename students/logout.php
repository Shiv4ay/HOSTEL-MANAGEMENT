<?php
session_start();
session_unset();
session_destroy();

// Prevent browser from caching this page
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Student Logout</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      background: linear-gradient(to right, black, rgb(95, 94, 94));
    }

    .wrapper {
      width: 450px;
      background-color: rgba(127, 255, 212, 0.9);
      border-radius: 15px;
      padding: 30px 40px;
      border: 2px inset #aaa;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
      background: linear-gradient(to right, rgb(104, 103, 103), white);
    }

    .wrapper h1 {
      text-align: center;
      font-size: 32px;
      margin-bottom: 30px;
    }

    .input-box {
      display: flex;
      align-items: center;
      width: 100%;
      margin: 15px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
      padding: 10px;
      background-color: #f9f9f9;
    }

    .btn {
      width: 120px;
      height: 40px;
      background: #f44336;
      border: none;
      border-radius: 20px;
      box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1);
      font-size: 16px;
      color: #fff;
      font-weight: 600;
      cursor: pointer;
      margin-top: 10px;
      transition: background-color 0.2s ease-in-out;
    }

    .btn:hover {
      background-color: #e53935;
    }

    .btn:active {
      background-color: #c62828;
    }

    .register-here {
      text-align: center;
      font-size: 14px;
      color: #444;
      margin-top: 20px;
    }
  </style>
</head>

<body>
  <div class="wrapper">
    <form id="logoutForm">
      <h1>Student Logout</h1>
      <div class="input-box">
        <p style="color: rgb(0, 0, 0);">Click below to log out securely:</p>
      </div>
      <button type="button" class="btn" onclick="logout()">Logout</button>
    </form>
  </div>

  <script>
    function logout() {
      // Clear local storage values if set
      localStorage.removeItem("isLoggedIn");
      localStorage.removeItem("currentUser");

      // Prevent navigating back to protected pages
      history.pushState(null, "", location.href);
      window.onpopstate = function () {
        history.pushState(null, "", location.href);
      };

      // Redirect to login/home page
      window.location.href = "/Hostel-Management/index.html";
    }

    // Reload if restored from browser forward/back cache
    window.addEventListener("pageshow", function (event) {
      if (event.persisted) {
        window.location.reload();
      }
    });
  </script>
</body>
</html>
