<?php
require_once '../auth.php';
require_once '../db.php';

$success = $error = '';
$page    = max(1, intval($_GET['page'] ?? 1));
$limit   = 10;
$offset  = ($page - 1) * $limit;

/* ---------- UPDATE STATUS ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $complaintId = intval($_POST['complaint_id']);
    $newStatus   = trim($_POST['status']);

    if ($newStatus !== '') {
        $stmt = $conn->prepare("UPDATE complaints SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $newStatus, $complaintId);
        $stmt->execute();
        $success = "Complaint status updated successfully.";
    } else {
        $error = "Status cannot be empty.";
    }
}

/* ---------- DELETE COMPLAINT ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $id = intval($_POST['delete_id']);
    $conn->query("DELETE FROM complaints WHERE id = $id");
    $success = "Complaint deleted.";
}

/* ---------- FETCH COMPLAINTS ---------- */
$totalRows  = $conn->query("SELECT COUNT(*) FROM complaints")->fetch_row()[0];
$totalPages = ceil($totalRows / $limit);

$stmt = $conn->prepare("
    SELECT * FROM complaints 
    ORDER BY submitted_at DESC 
    LIMIT ? OFFSET ?
");
$stmt->bind_param("ii", $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

/* Store rows so we can loop twice (table & modals) */
$complaints = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Complaints</title>
    <link rel="stylesheet" href="admin-style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
    <div class="main-content">
        <h2 class="mb-4">Manage Complaints</h2>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php elseif ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">Complaints List</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Student&nbsp;ID</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Submitted&nbsp;At</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($complaints as $row): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['student_id']) ?></td>
                            <td><?= htmlspecialchars($row['message']) ?></td>
                            <td><?= htmlspecialchars($row['status']) ?></td>
                            <td><?= $row['submitted_at'] ?></td>
                            <td class="text-nowrap">
                                <div class="d-flex flex-column gap-2">
                                    <!-- Update Status Button -->
                                    <button class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#statusModal<?= $row['id'] ?>">
                                        Update Status
                                    </button>

                                    <!-- Delete Button -->
                                    <form method="POST" onsubmit="return confirm('Delete this complaint?');">
                                        <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                                        <button class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- Pagination -->
                <nav>
                    <ul class="pagination mb-0">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            </div>
        </div>

        <!-- Status‑update modals (outside table) -->
        <?php foreach ($complaints as $row): ?>
        <div class="modal fade" id="statusModal<?= $row['id'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form method="POST" class="modal-content">
                    <input type="hidden" name="update_status" value="1">
                    <input type="hidden" name="complaint_id" value="<?= $row['id'] ?>">
                    <div class="modal-header">
                        <h5 class="modal-title">Update Status</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <select name="status" class="form-select mb-2" required>
                            <?php foreach (['Pending', 'In Progress', 'Resolved', 'Rejected'] as $st): ?>
                                <option value="<?= $st ?>" <?= $row['status'] === $st ? 'selected' : '' ?>>
                                    <?= $st ?>
                                </option>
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
        <?php endforeach; ?>

    </div><!-- /.main-content -->
</div><!-- /.dashboard-container -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
