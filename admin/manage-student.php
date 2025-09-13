<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
$success = $error = ''; 

$search = trim($_GET['search'] ?? '');
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 10;
$offset = ($page - 1) * $limit;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $room_id = trim($_POST['room_id']);
    $status = trim($_POST['status']);

    if ($name && $email && $phone && $room_id && $status) {
       $newPassword = $_POST['new_password'] ?? '';

if (!empty($newPassword)) {
    $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE students SET name=?, email=?, phone=?, room_id=?, status=?, password=? WHERE id=?");
    $stmt->bind_param('ssssssi', $name, $email, $phone, $room_id, $status, $hashed, $id);
} else {
    $stmt = $conn->prepare("UPDATE students SET name=?, email=?, phone=?, room_id=?, status=? WHERE id=?");
    $stmt->bind_param('sssssi', $name, $email, $phone, $room_id, $status, $id);
}

$stmt->execute();
$success = "Student updated.";

        $success = "Student added.";
    } else {
        $error = "All fields required.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $id = intval($_POST['delete_id']);
    $conn->query("DELETE FROM students WHERE id = $id");
    $success = "Student deleted.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $id = intval($_POST['edit_id']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $room_id = trim($_POST['room_id']);
    $status = trim($_POST['status']);

    if ($name && $email && $phone && $room_id && $status) {
        $stmt = $conn->prepare("UPDATE students SET name=?, email=?, phone=?, room_id=?, status=? WHERE id=?");
        $stmt->bind_param('sssssi', $name, $email, $phone, $room_id, $status, $id);
        $stmt->execute();
        $success = "Student updated.";
    } else {
        $error = "All fields required.";
    }
}

$whereSql = "";
$params = [];
$bind = "";
if ($search !== "") {
    $whereSql = "WHERE name LIKE ? OR email LIKE ?";
    $searchParam = "%" . $search . "%";
    $params = [$searchParam, $searchParam];
    $bind = "ss";
}

$countSql = "SELECT COUNT(*) FROM students " . $whereSql;
$countStmt = $conn->prepare($countSql);
if (!empty($params)) $countStmt->bind_param($bind, ...$params);
$countStmt->execute();
$totalRows = $countStmt->get_result()->fetch_row()[0];
$totalPages = ceil($totalRows / $limit);

$studentSql = "SELECT * FROM students " . $whereSql . " ORDER BY id DESC LIMIT ? OFFSET ?";
$studentStmt = $conn->prepare($studentSql);
if (!empty($params)) {
    $bind .= "ii";
    $params[] = $limit;
    $params[] = $offset;
    $studentStmt->bind_param($bind, ...$params);
} else {
    $studentStmt->bind_param("ii", $limit, $offset);
}
$studentStmt->execute();
$students = $studentStmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Students</title>
    <link rel="stylesheet" href="admin-style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="dashboard-container">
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
        <h2 class="mb-4">Manage Students</h2>
        <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php elseif ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <div class="card mb-4">
            <div class="card-header">Add Student</div>
            <div class="card-body">
                <form method="POST" class="row g-2">
                    <input type="hidden" name="add" value="1">
                    <div class="col-md-2"><input name="name"  class="form-control" placeholder="Name"  required></div>
                    <div class="col-md-2"><input name="email" class="form-control" placeholder="Email" required></div>
                    <div class="col-md-2"><input name="phone" class="form-control" placeholder="Phone" required></div>
                    <div class="col-md-2"><input name="room_id" class="form-control" placeholder="Room ID" required></div>
                    <div class="col-md-2">
                        <select name="status" class="form-select" required>
                            <option value="Active">Active</option>
                            <option value="Left">Left</option>
                            <option value="Pending">Pending</option>
                        </select>
                    </div>
                    <div class="col-md-2"><button class="btn btn-primary w-100">Add</button></div>
                </form>
            </div>
        </div>
        <form class="input-group mb-3" method="GET">
            <input type="text" name="search" class="form-control" placeholder="Search by name or email" value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-secondary">Search</button>
        </form>
        <div class="card">
            <div class="card-header">Student List</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                    <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Room</th><th>Status</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                    <?php while ($row = $students->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['phone']) ?></td>
                        <td><?= htmlspecialchars($row['room_id']) ?></td>
                        <td><?= htmlspecialchars($row['status']) ?></td>
                        <td>
                            <div class="d-flex flex-column gap-2">
                                <button class="btn btn-warning btn-md" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>">Edit</button>
                                <form method="POST" onsubmit="return confirm('Delete this student?');">
                                    <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                                    <button class="btn btn-danger btn-md">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <!-- ===== Edit Modal ===== -->
<div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
        <input type="hidden" name="edit" value="1">
        <input type="hidden" name="edit_id" value="<?= $row['id'] ?>">
        <div class="modal-header">
          <h5 class="modal-title">Edit Student</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input name="name" class="form-control mb-2" value="<?= htmlspecialchars($row['name']) ?>" required>
          <input name="email" class="form-control mb-2" value="<?= htmlspecialchars($row['email']) ?>" required>
          <input name="phone" class="form-control mb-2" value="<?= htmlspecialchars($row['phone']) ?>" required>
          <input name="room_id" class="form-control mb-2" value="<?= htmlspecialchars($row['room_id']) ?>" required>

          <!-- 🔐 Admin Reset Password Field -->
          <input name="new_password" type="password" class="form-control mb-2" placeholder="New Password (leave blank to keep current)">

          <select name="status" class="form-select mb-2" required>
            <option value="Active" <?= $row['status'] === 'Active' ? 'selected' : '' ?>>Active</option>
            <option value="Left" <?= $row['status'] === 'Left' ? 'selected' : '' ?>>Left</option>
            <option value="Pending" <?= $row['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
          </select>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>


          <!-- FIXED Dropdown -->
          <select name="status" class="form-select mb-2" required>
            <option value="Active" <?= $row['status'] === 'Active' ? 'selected' : '' ?>>Active</option>
            <option value="Left" <?= $row['status'] === 'Left' ? 'selected' : '' ?>>Left</option>
            <option value="Pending" <?= $row['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
          </select>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

                    <?php endwhile; ?>
                    </tbody>
                </table>
                <nav>
                    <ul class="pagination mb-0">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
                        </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
