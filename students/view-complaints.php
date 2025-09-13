<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['student'])) {
    header("Location: ../index.html");
    exit;
}

$student_id = $_SESSION['student']['id'];

// Fetch complaints for logged-in student
$stmt = $conn->prepare("SELECT message, status, submitted_at FROM complaints WHERE student_id = ? ORDER BY submitted_at DESC");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$complaints = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>View Complaints</title>
  <link rel="stylesheet" href="student-style.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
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


  <!-- Main Content -->
  <div class="main-content">
    <h1>My Complaints</h1>

    <table class="fee-table">
      <thead>
        <tr>
          <th>Date</th>
          <th>Description</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($complaints) > 0): ?>
          <?php foreach ($complaints as $row): ?>
            <tr>
              <td><?= htmlspecialchars($row['submitted_at']) ?></td>
              <td><?= htmlspecialchars($row['message']) ?></td>
              <td><?= htmlspecialchars($row['status']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="3" style="color:white;">No complaints submitted yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

</div>
</body>
</html>
