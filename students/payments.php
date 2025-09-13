<?php
session_start();
require_once __DIR__ . '/../db.php';

if (!isset($_SESSION['student_logged_in'])) {
    header("Location: login.php");
    exit();
}

$student = $_SESSION['student'];
$student_id = $student['id'];

$success = '';
$error = '';

// Handle new payment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['amount']) && is_numeric($_POST['amount'])) {
    $amount = floatval($_POST['amount']);
    $payment_date = date('Y-m-d');
    $status = 'Paid'; // or 'Pending' if admin needs to verify

    $stmt = $conn->prepare("INSERT INTO payments (student_id, amount, payment_date, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("idss", $student_id, $amount, $payment_date, $status);

    if ($stmt->execute()) {
        $success = "Payment of ₹$amount submitted successfully.";
    } else {
        $error = "Failed to process payment.";
    }
}


// Get total fees paid
$totalFees = 0;
$result = $conn->prepare("SELECT SUM(amount) AS total FROM payments WHERE student_id = ?");
$result->bind_param("i", $student_id);
$result->execute();
$totalFees = $result->get_result()->fetch_assoc()['total'] ?? 0;

// Get all payment records
$payments = $conn->prepare("SELECT * FROM payments WHERE student_id = ? ORDER BY payment_date DESC");

$payments->bind_param("i", $student_id);
$payments->execute();
$paymentData = $payments->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payments - Hostel System</title>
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
            Hello <strong><?= htmlspecialchars($student['name']) ?></strong>!
            <br><br>
            Room no: <?= htmlspecialchars($student['room_id'] ?? 'N/A') ?> | Year: 1st | Branch: MCA
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php elseif ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <!-- Payment Summary -->
        <div class="card mb-4">
            <h3>Total Paid</h3>
            <p>₹ <?= number_format($totalFees, 2) ?></p>
        </div>

        <!-- Payment Form -->
        <div class="form-style">
            <h4>Make a Payment</h4>
            <form method="POST">
                <div class="form-group">
                    <label for="amount">Amount (₹):</label>
                    <input type="number" name="amount" id="amount" required min="1" step="0.01">
                </div>
                <button type="submit" class="edit-button">Submit Payment</button>
            </form>
        </div>

        <!-- Payment History -->
        <h4 style="margin-top: 40px;">Your Payment History</h4>
        <table class="fee-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Amount (₹)</th>
                    <th>Paid On</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($paymentData->num_rows > 0): $count = 1; ?>
                    <?php while ($row = $paymentData->fetch_assoc()): ?>
                        <tr>
                            <td><?= $count++ ?></td>
                            <td><?= number_format($row['amount'], 2) ?></td>
                            <td><?= htmlspecialchars($row['paid_on']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="3">No payments found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
