<?php
session_start();
require_once '../db.php'; // adjust path as needed

if (!isset($_SESSION['student'])) {
    header('Location: ../index.html');
    exit;
}

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = trim($_POST['description'] ?? '');
    $student_id = $_SESSION['student']['id'];

   if ($message) {
    $stmt = $conn->prepare("INSERT INTO complaints (student_id, message) VALUES (?, ?)");
    if ($stmt && $stmt->bind_param("is", $student_id, $message) && $stmt->execute()) {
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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="student-style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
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


    <!-- Complaint Form -->
    <div class="main-content">
        <h1>Submit a Complaint</h1>
        <form method="POST" id="complaintForm" class="form-style" action="">
            <div class="form-group">
                <label for="type">Complaint Type:</label>
                <select name="type" id="type" required>
                    <option value="">-- Select Type --</option>
                    <option value="Room">Room</option>
                    <option value="Mess">Mess</option>
                    <option value="Water">Water Supply</option>
                    <option value="Internet">Internet</option>
                    <option value="Others">Others</option>
                </select>
            </div>

            <div class="form-group">
                <label for="subject">Subject:</label>
                <input type="text" name="subject" id="subject" required placeholder="Short title of your complaint" />
            </div>

            <div class="form-group">
                <label for="description">Description:</label>
                <textarea name="description" id="description" rows="5" placeholder="Describe your complaint in detail" required></textarea>
            </div>

            <button type="submit" class="edit-button">Submit Complaint</button>

           <?php if (isset($_GET['success'])): ?>
              <p style="color: lightgreen;">Complaint submitted successfully.</p>
           <?php elseif (isset($_GET['error']) && $_GET['error'] == 1): ?>
              <p style="color: red;">Error saving complaint. Try again.</p>
           <?php elseif (isset($_GET['error']) && $_GET['error'] == 2): ?>
              <p style="color: red;">Complaint message is empty.</p>
            <?php endif; ?>

            <p id="statusMessage" style="color: lightgreen; margin-top: 10px;"></p>
        </form>
    </div>

</div>

</body>
</html>
