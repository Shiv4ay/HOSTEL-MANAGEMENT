<?php
require_once __DIR__ . '/../auth.php'; // 
?>
<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
  header('Location: admin-login.php');
  exit;
}
require_once __DIR__ . '/../db.php';

// Handle add
if (isset($_POST['add_notice'])) {
  $title = $_POST['title'];
  $content = $_POST['content'];
  $stmt = $conn->prepare("INSERT INTO notices (title, content) VALUES (?, ?)");
  $stmt->bind_param("ss", $title, $content);
  $stmt->execute();
  $stmt->close();
}

// Handle delete
if (isset($_POST['delete_notice'])) {
  $id = $_POST['notice_id'];
  $stmt = $conn->prepare("DELETE FROM notices WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $stmt->close();
}

// Fetch all notices
$result = $conn->query("SELECT * FROM notices ORDER BY posted_on DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Notices</title>
  <link rel="stylesheet" href="admin-style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>
<div class="dashboard-container">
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


  <div class="main-content">
    <div class="header">Manage Notices</div>

    <form method="POST" style="margin-bottom: 30px;">
      <h3>Add Notice</h3>
      <input type="text" name="title" placeholder="Notice Title" required class="input-field" style="width: 100%; margin-bottom:10px;">
      <textarea name="content" placeholder="Notice Content" required class="input-field" style="width: 100%; height: 100px;"></textarea>
      <button type="submit" name="add_notice" class="btn" style="margin-top:10px;">Add Notice</button>
    </form>

    <h3>All Notices</h3>
    <table class="table table-striped">
      <thead>
        <tr>
          <th>Title</th>
          <th>Content</th>
          <th>Posted On</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['title']) ?></td>
          <td><?= nl2br(htmlspecialchars($row['content'])) ?></td>
          <td><?= htmlspecialchars($row['posted_on']) ?></td>
          <td>
            <form method="POST" onsubmit="return confirm('Delete this notice?')">
              <input type="hidden" name="notice_id" value="<?= $row['id'] ?>">
              <button style="background-color:crimson"type="submit" name="delete_notice" class="btn btn-danger">Delete</button>
            </form>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
