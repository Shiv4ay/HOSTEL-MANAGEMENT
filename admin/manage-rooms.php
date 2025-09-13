<?php
require_once '../auth.php';   // one level up from /Admin
require_once '../db.php';     // DB connection

/* ───────────── Pagination & Search Params ───────────── */
$search  = trim($_GET['search'] ?? '');
$page    = max(1, intval($_GET['page'] ?? 1));
$limit   = 10;
$offset  = ($page - 1) * $limit;

/* ──────────────── ADD ROOM ─────────────── */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $room_no  = trim($_POST['room_no']);
    $capacity = intval($_POST['capacity']);
    $occupied = intval($_POST['occupied']);
    $status   = trim($_POST['status']);

    if ($room_no && $capacity > 0 && $occupied >= 0 && $status) {
        $stmt = $conn->prepare(
            "INSERT INTO rooms (room_no, capacity, occupied, status) VALUES (?,?,?,?)"
        );
        $stmt->bind_param('siis', $room_no, $capacity, $occupied, $status);
        $stmt->execute();
        $success = "Room added.";
    } else {
        $error = "All fields required (capacity ≥ 1).";
    }
}

/* ──────────────── DELETE ROOM ─────────────── */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $id = intval($_POST['delete_id']);
    $conn->query("DELETE FROM rooms WHERE id = $id");
    $success = "Room deleted.";
}

/* ──────────────── UPDATE ROOM ─────────────── */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $id       = intval($_POST['edit_id']);
    $room_no  = trim($_POST['room_no']);
    $capacity = intval($_POST['capacity']);
    $occupied = intval($_POST['occupied']);
    $status   = trim($_POST['status']);

    if ($room_no && $capacity > 0 && $occupied >= 0 && $status) {
        $stmt = $conn->prepare(
            "UPDATE rooms SET room_no=?, capacity=?, occupied=?, status=? WHERE id=?"
        );
        $stmt->bind_param('siisi', $room_no, $capacity, $occupied, $status, $id);
        $stmt->execute();
        $success = "Room updated.";
    } else {
        $error = "All fields required (capacity ≥ 1).";
    }
}

/* ───────────── Fetch Rooms (search + pagination) ───────────── */
$whereSql = "";
$params   = [];
$bind     = "";
if ($search !== "") {
    $whereSql = "WHERE room_no LIKE ?";
    $like     = "%{$search}%";
    $params   = [$like];
    $bind     = "s";
}

$countSql  = "SELECT COUNT(*) FROM rooms $whereSql";
$countStmt = $conn->prepare($countSql);
if ($params) $countStmt->bind_param($bind, ...$params);
$countStmt->execute();
$totalRows  = $countStmt->get_result()->fetch_row()[0];
$totalPages = ceil($totalRows / $limit);

$roomSql  = "SELECT * FROM rooms $whereSql ORDER BY id DESC LIMIT ? OFFSET ?";
$roomStmt = $conn->prepare($roomSql);

if ($params) {
    $bind .= "ii";
    $params[] = $limit;
    $params[] = $offset;
    $roomStmt->bind_param($bind, ...$params);
} else {
    $roomStmt->bind_param("ii", $limit, $offset);
}
$roomStmt->execute();
$rooms = $roomStmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Rooms</title>
    <link rel="stylesheet" href="admin-style.css"><!-- same admin CSS -->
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
        <h2 class="mb-4">Manage Rooms</h2>

      
        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php elseif (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        
        <div class="card mb-4">
            <div class="card-header">Add Room</div>
            <div class="card-body">
                <form method="POST" class="row g-2">
                    <input type="hidden" name="add" value="1">
                    <div class="col-md-2"><input name="room_no"  class="form-control" placeholder="Room No"  required></div>
                    <div class="col-md-2"><input name="capacity" class="form-control" placeholder="Capacity" type="number" min="1" required></div>
                    <div class="col-md-2"><input name="occupied" class="form-control" placeholder="Occupied" type="number" min="0" value="0" required></div>
                    <div class="col-md-2">
                        <select name="status" class="form-select" required>
                            <option value="Available">Available</option>
                            <option value="Full">Full</option>
                            <option value="Maintenance">Maintenance</option>
                        </select>
                    </div>
                    <div class="col-md-2"><button class="btn btn-primary w-100">Add</button></div>
                </form>
            </div>
        </div>

        
        <form class="input-group mb-3" method="GET">
            <input type="text" name="search" class="form-control" placeholder="Search by room number" value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-secondary">Search</button>
        </form>

      
        <div class="card">
            <div class="card-header">Room List</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                    <tr>
                        <th>ID</th><th>Room No</th><th>Capacity</th><th>Occupied</th><th>Status</th><th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php while ($row = $rooms->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['room_no']) ?></td>
                            <td><?= $row['capacity'] ?></td>
                            <td><?= $row['occupied'] ?></td>
                            <td><?= htmlspecialchars($row['status']) ?></td>
                            <td class="text-nowrap">
                                <!-- edit -->
                                <div class="d-flex flex-column gap-2">
  <!-- Edit Button -->
  <button class="btn btn-warning btn-md"
          data-bs-toggle="modal"
          data-bs-target="#editModal<?= $row['id'] ?>">
      Edit
  </button>

  <!-- Delete Button -->
  <form method="POST" onsubmit="return confirm('Delete this room?');">
    <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
    <button class="btn btn-danger btn-md">Delete</button>
  </form>
</div>

                                </form>
                            </td>
                        </tr>

                        <!-- ===== Edit Modal ===== -->
                        <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
                          <div class="modal-dialog">
                            <form method="POST" class="modal-content">
                              <input type="hidden" name="edit" value="1">
                              <input type="hidden" name="edit_id" value="<?= $row['id'] ?>">
                              <div class="modal-header">
                                  <h5 class="modal-title">Edit Room</h5>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                              </div>
                              <div class="modal-body">
                                  <input name="room_no"  class="form-control mb-2" value="<?= htmlspecialchars($row['room_no']) ?>" required>
                                  <input name="capacity" class="form-control mb-2" type="number" min="1" value="<?= $row['capacity'] ?>" required>
                                  <input name="occupied" class="form-control mb-2" type="number" min="0" value="<?= $row['occupied'] ?>" required>
                                  <select name="status" class="form-select mb-2" required>
                                      <?php foreach (['Available','Full','Maintenance'] as $st): ?>
                                          <option value="<?= $st ?>" <?= $row['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                      <?php endforeach; ?>
                                  </select>
                              </div>
                              <div class="modal-footer">
                                  <button class="btn btn-primary">Save</button>
                                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                              </div>
                            </form>
                          </div>
                        </div>
                    <?php endwhile; ?>
                    </tbody>
                </table>

                <!--  Pagination -->
                <nav>
                    <ul class="pagination mb-0">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>

            </div><!-- /.card-body -->
        </div><!-- /.card -->
    </div><!-- /.main-content -->
</div><!-- /.dashboard-container -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
