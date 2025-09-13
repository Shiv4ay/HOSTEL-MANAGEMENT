<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
?>
<?php

require_once __DIR__ . '/../db.php'; 



$flash = ['type' => '', 'msg' => '']; 

if (isset($_POST['addPayment'])) {
    $student_id   = intval($_POST['student_id']);
    $amount       = floatval($_POST['amount']);
    $payment_date = $_POST['payment_date'];
    $status       = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO payments (student_id, amount, payment_date, status) VALUES (?,?,?,?)");
    $stmt->bind_param('idss', $student_id, $amount, $payment_date, $status);

    if ($stmt->execute()) {
        $flash = ['type' => 'success', 'msg' => 'Payment added successfully'];
    } else {
        $flash = ['type' => 'danger', 'msg' => 'Error adding payment'];
    }
    $stmt->close();
}


if (isset($_POST['editPayment'])) {
    $id           = intval($_POST['payment_id']);
    $student_id   = intval($_POST['student_id']);
    $amount       = floatval($_POST['amount']);
    $payment_date = $_POST['payment_date'];
    $status       = $_POST['status'];

    $stmt = $conn->prepare("UPDATE payments SET student_id=?, amount=?, payment_date=?, status=? WHERE id=?");
    $stmt->bind_param('idssi', $student_id, $amount, $payment_date, $status, $id);

    if ($stmt->execute()) {
        $flash = ['type' => 'success', 'msg' => 'Payment updated successfully'];
    } else {
        $flash = ['type' => 'danger', 'msg' => 'Error updating payment'];
    }
    $stmt->close();
}


if (isset($_POST['deletePayment'])) {
    $id = intval($_POST['payment_id']);
    $stmt = $conn->prepare("DELETE FROM payments WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $flash = ['type' => 'success', 'msg' => 'Payment deleted'];
    $stmt->close();
}


$search    = isset($_GET['search']) ? trim($_GET['search']) : '';
$page      = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit     = 10;
$offset    = ($page - 1) * $limit;

// Count total rows for pagination
$countSql  = "SELECT COUNT(*) FROM payments p JOIN students s ON p.student_id = s.id
             WHERE s.name LIKE ? OR p.status LIKE ?";
$stmtCount = $conn->prepare($countSql);
$like      = '%' . $search . '%';
$stmtCount->bind_param('ss', $like, $like);
$stmtCount->execute();
$stmtCount->bind_result($totalRows);
$stmtCount->fetch();
$stmtCount->close();

$totalPages = ceil($totalRows / $limit);


// Fetch paginated rows
$sql = "SELECT p.*, s.name AS student_name FROM payments p
        JOIN students s ON p.student_id = s.id
        WHERE s.name LIKE ? OR p.status LIKE ?
        ORDER BY p.payment_date DESC LIMIT ? OFFSET ?";


$stmt = $conn->prepare($sql);
$stmt->bind_param('ssii', $like, $like, $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();


$studentsRes = $conn->query("SELECT id, name FROM students ORDER BY name");
$students    = $studentsRes->fetch_all(MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manage Payments</title>
    <!-- Bootstrap & Admin CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="admin-style.css" />
</head>
<body>
    <!-- <?php include 'sidebar.php'; ?> -->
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


    <main class="main-content p-4">
        <div class="container-fluid">
            <h1 class="mb-4">Payments</h1>

            <!-- Flash message -->
            <?php if ($flash['msg']): ?>
                <div class="alert alert-<?= $flash['type']; ?> alert-dismissible fade show" role="alert">
                    <?= $flash['msg']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Top controls -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <form class="d-flex" method="GET" action="">
                    <input class="form-control me-2" type="search" name="search" placeholder="Search by student or status" value="<?= htmlspecialchars($search); ?>" />
                    <button class="btn btn-outline-primary" type="submit">Search</button><br><br>
                </form>
                <button style="background-color: rgba(61, 117, 9, 0.808);" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPaymentModal" id="addPaymentBtn">+ Add Payment</button>
            </div>

            <!-- Payments table -->
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle" id="paymentsTable">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Student</th>
                            <th>Amount (₹)</th>
                            <th>Payment Date</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['id']; ?></td>
                                    <td><?= htmlspecialchars($row['student_name']); ?></td>
                                    <td><?= number_format($row['amount'], 2); ?></td>
                                    <td><?= date('d M Y', strtotime($row['payment_date'])); ?></td>
                                    <td>
                                        <span class="badge bg-<?= $row['status'] === 'Paid' ? 'success' : 'warning'; ?>"><?= $row['status']; ?></span>
                                    </td>
                                    <td class="text-center">
                                        <button style="background-color: yellow;"
                                            class="btn btn-sm btn-outline-secondary me-1 editBtn"
                                            data-id="<?= $row['id']; ?>"
                                            data-student="<?= $row['student_id']; ?>"
                                            data-amount="<?= $row['amount']; ?>"
                                            data-date="<?= $row['payment_date']; ?>"
                                            data-status="<?= $row['status']; ?>"
                                            data-bs-toggle="modal" data-bs-target="#editPaymentModal"
                                        >Edit</button><br><br>
                                        <button style="background-color: red;"
                                            class="btn btn-sm btn-outline-danger deleteBtn"
                                            data-id="<?= $row['id']; ?>"
                                            data-bs-toggle="modal" data-bs-target="#deletePaymentModal"
                                        >Delete</button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center">No records found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <nav>
                    <ul class="pagination justify-content-center">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= $i === $page ? 'active' : ''; ?>">
                                <a class="page-link" href="?search=<?= urlencode($search); ?>&page=<?= $i; ?>"><?= $i; ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </main>

    

    <!-- Add Payment Modal -->
    <div class="modal fade" id="addPaymentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" id="addPaymentForm">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Payment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="studentSelect" class="form-label">Student</label>
                            <select class="form-select" name="student_id" id="studentSelect" required>
                                <option value="" disabled selected>Select student</option>
                                <?php foreach ($students as $stu): ?>
                                    <option value="<?= $stu['id']; ?>"><?= htmlspecialchars($stu['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Amount (₹)</label>
                            <input type="number" step="0.01" name="amount" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Payment Date</label>
                            <input type="date" name="payment_date" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" required>
                                <option value="Paid">Paid</option>
                                <option value="Pending" selected>Pending</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="addPayment" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Payment Modal -->
    <div class="modal fade" id="editPaymentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" id="editPaymentForm">
                    <input type="hidden" name="payment_id" id="editPaymentId" />
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Payment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Student</label>
                            <select class="form-select" name="student_id" id="editStudentSelect" required>
                                <?php foreach ($students as $stu): ?>
                                    <option value="<?= $stu['id']; ?>"><?= htmlspecialchars($stu['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Amount (₹)</label>
                            <input type="number" step="0.01" name="amount" id="editAmount" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Payment Date</label>
                            <input type="date" name="payment_date" id="editPaymentDate" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" id="editStatus" required>
                                <option value="Paid">Paid</option>
                                <option value="Pending">Pending</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="editPayment" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Payment Modal -->
    <div class="modal fade" id="deletePaymentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" id="deletePaymentForm">
                    <input type="hidden" name="payment_id" id="deletePaymentId" />
                    <div class="modal-header">
                        <h5 class="modal-title">Delete Payment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to delete this payment?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="deletePayment" class="btn btn-danger">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Populate Edit Modal with row data
        document.querySelectorAll('.editBtn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('editPaymentId').value  = btn.dataset.id;
                document.getElementById('editStudentSelect').value = btn.dataset.student;
                document.getElementById('editAmount').value = btn.dataset.amount;
                document.getElementById('editPaymentDate').value = btn.dataset.date;
                document.getElementById('editStatus').value = btn.dataset.status;
            });
        });

        // Set payment id on Delete Modal
        document.querySelectorAll('.deleteBtn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('deletePaymentId').value = btn.dataset.id;
            });
        });
    </script>
</body>
</html>
