<?php
session_start();

// Session check
if (!isset($_SESSION['student_logged_in'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/../db.php';

// Refresh student data from DB every time profile loads
$id = $_SESSION['student']['id'];
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$_SESSION['student'] = $result->fetch_assoc(); // update session data
$student = $_SESSION['student']; // updated student info
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Profile</title>
  <link rel="stylesheet" href="student-style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <div class="profile-container">
    <!-- Sidebar -->
    <div class="sidebar">
  <img src="/Hostel-Management/uploads/logoPesu.png" style="height: 60px;">

  <a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>">
    <i class="fa fa-home"></i> Home
  </a>

  <a href="profile.php" class="<?= basename($_SERVER['PHP_SELF']) === 'profile.php' ? 'active' : '' ?>">
    <i class="fa fa-user"></i> Profile
  </a>

  <a href="payments.php" class="<?= basename($_SERVER['PHP_SELF']) === 'payments.php' ? 'active' : '' ?>">
    <i class="fa fa-money-bill"></i> Payments
  </a>

  <a href="fees.php" class="<?= basename($_SERVER['PHP_SELF']) === 'fees.php' ? 'active' : '' ?>">
    <i class="fa fa-money-bill"></i> Fee Status
  </a>

  <a href="complaint.php" class="<?= basename($_SERVER['PHP_SELF']) === 'complaint.php' ? 'active' : '' ?>">
    <i class="fa fa-edit"></i> Submit Complaint
  </a>

  <a href="view-complaints.php" class="<?= basename($_SERVER['PHP_SELF']) === 'view-complaints.php' ? 'active' : '' ?>">
    <i class="fa fa-eye"></i> View Complaints
  </a>

  <a href="logout.php">
    <i class="fa fa-sign-out-alt"></i> Logout
  </a>
</div>


    <!-- Main Profile Section -->
    <div class="profile-box">
      <?php if (isset($_GET['updated'])): ?>
  <div class="alert-success" style="margin-bottom: 10px; color: green;">Profile updated successfully!</div>
<?php elseif (isset($_GET['error'])): ?>
  <div class="alert-danger" style="margin-bottom: 10px; color: red;">All fields are required.</div>
<?php endif; ?>

      <h3>Personal Details</h3>

      <form method="POST" action="save-profile.php">
        <div class="profile-info">
          <strong>Name:</strong>
          <span id="name-text"><?= htmlspecialchars($student['name']) ?></span>
          <input type="text" name="name" id="name-input" value="<?= htmlspecialchars($student['name']) ?>" style="display:none;">
        </div>

        <div class="profile-info">
          <strong>Email:</strong>
          <span id="email-text"><?= htmlspecialchars($student['email']) ?></span>
          <input type="email" name="email" id="email-input" value="<?= htmlspecialchars($student['email']) ?>" style="display:none;">
        </div>

        <div class="profile-info">
          <strong>Phone:</strong>
          <span id="phone-text"><?= htmlspecialchars($student['phone']) ?></span>
          <input type="text" name="phone" id="phone-input" value="<?= htmlspecialchars($student['phone']) ?>" style="display:none;">
        </div>

        <div class="profile-info">
          <strong>Room ID:</strong>
          <span id="room-text"><?= htmlspecialchars($student['room_id']) ?></span>
        </div>

        <div class="profile-info">
          <strong>Status:</strong>
          <span id="status-text"><?= htmlspecialchars($student['status']) ?></span>
        </div>

        <button type="button" class="edit-button" id="edit-btn">Edit Profile</button>
        <button type="submit" class="edit-button" id="save-btn" style="display:none;">Save</button>
        <button type="button" class="edit-button" id="cancel-btn" style="display:none;">Cancel</button>
      </form>
    </div>
  </div>

  <script>
  document.addEventListener("DOMContentLoaded", function () {
    const editBtn = document.getElementById("edit-btn");
    const saveBtn = document.getElementById("save-btn");
    const cancelBtn = document.getElementById("cancel-btn");

    const fields = ["name", "email", "phone"];

    editBtn.addEventListener("click", () => {
      fields.forEach(f => {
        document.getElementById(f + "-text").style.display = "none";
        document.getElementById(f + "-input").style.display = "inline-block";
      });
      editBtn.style.display = "none";
      saveBtn.style.display = "inline-block";
      cancelBtn.style.display = "inline-block";
    });

    cancelBtn.addEventListener("click", () => {
      fields.forEach(f => {
        document.getElementById(f + "-input").style.display = "none";
        document.getElementById(f + "-text").style.display = "inline-block";
      });
      editBtn.style.display = "inline-block";
      saveBtn.style.display = "none";
      cancelBtn.style.display = "none";
    });
  });
  </script>
</body>
</html>
