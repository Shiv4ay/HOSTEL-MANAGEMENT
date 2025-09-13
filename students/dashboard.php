<?php
session_start();
require_once __DIR__ . '/../db.php';

if (!isset($_SESSION['student_logged_in'])) {
    header("Location: login.php");
    exit();
}

$student = $_SESSION['student'];
$student_id = $student['id'];

// Get number of complaints submitted
$complaintCount = 0;
$complaintResult = $conn->prepare("SELECT COUNT(*) AS total FROM complaints WHERE student_id = ?");
$complaintResult->bind_param("i", $student_id);
$complaintResult->execute();
$complaintCount = $complaintResult->get_result()->fetch_assoc()['total'] ?? 0;

// Get total fees paid
$totalFees = 0;
$feeResult = $conn->prepare("SELECT SUM(amount) AS total FROM payments WHERE student_id = ?");
$feeResult->bind_param("i", $student_id);
$feeResult->execute();
$totalFees = $feeResult->get_result()->fetch_assoc()['total'] ?? 0;

// Latest 5 notices
$notices = $conn->query("SELECT * FROM notices ORDER BY posted_on DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students Dashboard</title>
    <link rel="stylesheet" href="student-style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="dashboard-container">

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


  <!-- Main Content -->
  <div class="main-content" style="font-family:sans-serif;">
    <div class="header">
      Welcome <strong><?= htmlspecialchars($student['name']) ?></strong>!
      <br><br>
      Room no: <?= htmlspecialchars($student['room_id'] ?? 'N/A') ?> | Year: 1st | Branch: MCA
    </div>

    <!-- Notice Board -->
    <div class="notice-board">
      <h2>📌 Hostel Notice Board</h2>
      <?php while ($notice = $notices->fetch_assoc()): ?>
        <div class="notice">
          <div class="notice-date"><?= htmlspecialchars($notice['posted_on']) ?></div>
          <strong><?= htmlspecialchars($notice['title']) ?></strong><br>
          <?= nl2br(htmlspecialchars($notice['content'])) ?>
        </div>
      <?php endwhile; ?>
    </div>

    <br><br>

    <!-- Cards Section -->
    <div class="cards">
      <div class="card">
        <h3>Your Room</h3>
        <p>Block A - Room <?= htmlspecialchars($student['room_id'] ?? '---') ?></p>
        <a href="profile.php" class="card-btn">View Profile</a>
      </div>
      <div class="card">
        <h3>Fee Status</h3>
        <p>₹ <?= number_format($totalFees) ?> Paid</p>
        <a href="fees.php" class="card-btn">View Fees</a>
      </div>
      <div class="card">
        <h3>Complaints</h3>
        <p><?= $complaintCount ?> Active</p>
        <a href="view-complaints.php" class="card-btn">View Complaints</a>
      </div>
      <div class="card">
        <h3>Notices</h3>
        <p>Latest 5</p>
        <a href="dashboard.php#notices" class="card-btn">View Notices</a>
      </div>
    </div>
  </div>
</div>

<script src="/js/redirect.js"></script>
</body>
</html>
