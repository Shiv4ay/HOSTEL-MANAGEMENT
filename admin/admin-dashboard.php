<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php'; // This defines $conn (MySQLi)

try {
    // Total Rooms
    $roomResult = $conn->query("SELECT COUNT(*) AS total FROM rooms");
    $roomCount = $roomResult->fetch_assoc()['total'];

    // Registered Students
    $studentResult = $conn->query("SELECT COUNT(*) AS total FROM students");
    $studentCount = $studentResult->fetch_assoc()['total'];

    // Pending Complaints
    $complaintResult = $conn->query("SELECT COUNT(*) AS pending FROM complaints WHERE status = 'Pending'");
    $pendingComplaints = $complaintResult->fetch_assoc()['pending'];

    // Fees Collected
    $feeResult = $conn->query("SELECT SUM(amount) AS total FROM payments");
    $feeRow = $feeResult->fetch_assoc();
    $totalFees = $feeRow['total'] ?? 0;

} catch (Exception $e) {
    $roomCount = $studentCount = $pendingComplaints = 0;
    $totalFees = 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="admin-style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>

<body>
  <div class="dashboard-container">
    <!-- Sidebar -->
   <!-- Sidebar -->
<div class="sidebar">
  <img src="/Hostel-Management/uploads/logoPesu.png" style="height:60px">
  <a href="/Hostel-Management/admin/admin-dashboard.php"><i class="fa fa-home"></i> Home</a>
  <a href="/Hostel-Management/admin/manage-rooms.php"><i class="fa fa-door-open"></i> Manage Rooms</a>
  <a href="/Hostel-Management/admin/manage-student.php"><i class="fa fa-users"></i> Manage Students</a>
  <a href="/Hostel-Management/admin/manage-payments.php"><i class="fa fa-money-bill"></i> Manage Fees</a>
  <a href="/Hostel-Management/admin/manage-complaints.php"><i class="fa fa-envelope-open-text"></i> Complaints</a>
  <a href="/Hostel-Management/admin/manage-notices.php"><i class="fa fa-bullhorn"></i> Notices</a>
  <a href="/Hostel-Management/admin/manage-reports.php"><i class="fa fa-chart-bar"></i> Reports</a>
  <a href="/Hostel-Management/admin/admin-logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
</div>

    <!-- Main Content -->
    <div class="main-content" style="font-family:sans-serif;">
      <div class="header">
        Welcome <strong>Admin</strong>!<br><br>
        PES University - Hostel Management Control Panel
      </div>

      <!-- System Summary Cards -->
      <div class="cards">
        <div class="card">
          <h3>Total Rooms</h3>
          <p><?= $roomCount ?></p>
          <a href="manage-rooms.php" class="card-btn">Manage</a>
        </div>
        <div class="card">
          <h3>Registered Students</h3>
          <p><?= $studentCount ?></p>
          <a href="manage-student.php" class="card-btn">View Students</a>
        </div>
        <div class="card">
          <h3>Complaints</h3>
          <p><?= $pendingComplaints ?> Pending</p>
          <a href="manage-complaints.php" class="card-btn">Handle</a>
        </div>
        <div class="card">
          <h3>Fees Collected</h3>
          <p>₹ <?= number_format($totalFees) ?></p>
          <a href="manage-payments.php" class="card-btn">Manage Fees</a>
        </div>
      </div>

      <br><br>

      <!-- Notices Section -->
      <?php
$noticeQuery = $conn->query("SELECT * FROM notices ORDER BY posted_on DESC LIMIT 5");
?>

<div class="notice-board">
  <h2> Admin Announcements</h2>

  <?php while ($notice = $noticeQuery->fetch_assoc()): ?>
    <div class="notice">
      <div class="notice-date"><?= htmlspecialchars($notice['posted_on']) ?></div>
      <strong><?= htmlspecialchars($notice['title']) ?></strong><br>
      <?= nl2br(htmlspecialchars($notice['content'])) ?>
    </div>
  <?php endwhile; ?>
</div>


  <script src="/js/redirect-admin.js"></script>
</body>
</html>
