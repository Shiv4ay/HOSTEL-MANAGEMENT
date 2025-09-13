<?php
require_once '../auth.php';
require_once '../db.php';

$success = $error = '';
// Set default date range: current month
$from = $_GET['from'] ?? date('Y-m-01');
$to = $_GET['to'] ?? date('Y-m-t');

// Get total payments and complaint stats in the range
$success = $error = '';
$from = $_GET['from'] ?? date('Y-m-01');
$to = $_GET['to'] ?? date('Y-m-t');


$paymentStmt = $conn->prepare("SELECT SUM(amount) as total FROM payments WHERE payment_date BETWEEN ? AND ?");
$paymentStmt->bind_param("ss", $from, $to);
$paymentStmt->execute();
$totalPayment = $paymentStmt->get_result()->fetch_assoc()['total'] ?? 0;

// Complaints
$complaintStmt = $conn->prepare("SELECT status, COUNT(*) as count FROM complaints WHERE submitted_at BETWEEN ? AND ? GROUP BY status");
$complaintStmt->bind_param("ss", $from, $to);
$complaintStmt->execute();
$complaintData = [];
$result = $complaintStmt->get_result();
while ($row = $result->fetch_assoc()) {
    $complaintData[$row['status']] = $row['count'];
}


$chartData = [];
$labels = [];
$amounts = [];
$chartStmt = $conn->prepare("SELECT DATE(payment_date) as day, SUM(amount) as total FROM payments WHERE payment_date BETWEEN ? AND ? GROUP BY day");
$chartStmt->bind_param("ss", $from, $to);
$chartStmt->execute();
$res = $chartStmt->get_result();
while ($row = $res->fetch_assoc()) {
    $labels[] = $row['day'];
    $amounts[] = $row['total'];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Reports</title>
    <link rel="stylesheet" href="admin-style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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

    <!-- Main Content -->
    <div class="main-content" id="report-section">
        <h2 class="mb-4">Reports Dashboard</h2>

        <!-- Filter Form -->
        <form class="row g-2 mb-3" method="GET">
            <div class="col-md-3">
                <input type="date" name="from" value="<?= $from ?>" class="form-control" required>
            </div>
            <div class="col-md-3">
                <input type="date" name="to" value="<?= $to ?>" class="form-control" required>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">Filter</button>
            </div>
        </form>

        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-white bg-success shadow rounded-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Payments</h5>
                        <p class="fs-4">₹<?= number_format($totalPayment, 2) ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-info shadow rounded-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Complaints</h5>
                        <p class="fs-4"><?= array_sum($complaintData) ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-warning shadow rounded-3">
                    <div class="card-body">
                        <h5 class="card-title">Resolved Complaints</h5>
                        <p class="fs-4"><?= $complaintData['Resolved'] ?? 0 ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row mb-4">
            <div class="col-md-6">
                <canvas id="paymentChart"></canvas>
            </div>
            <div class="col-md-6">
                <canvas id="complaintChart"></canvas>
            </div>
        </div>

        <!-- Export Buttons -->
        <div class="mb-3">
            <button onclick="window.print()" class="btn btn-secondary"><i class="fa fa-print"></i> Print</button>
            <button onclick="downloadPDF()" class="btn btn-danger"><i class="fa fa-file-pdf"></i> Download PDF</button>
        </div>
    </div><!-- /.main-content -->
</div><!-- /.dashboard-container -->

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
    // Payment Chart
    new Chart(document.getElementById('paymentChart'), {
        type: 'line',
        data: {
            labels: <?= json_encode($labels) ?>,
            datasets: [{
                label: 'Payments per Day',
                data: <?= json_encode($amounts) ?>,
                fill: false,
                borderColor: '#4CAF50',
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
        }
    });

    // Complaint Chart
    new Chart(document.getElementById('complaintChart'), {
        type: 'pie',
        data: {
            labels: <?= json_encode(array_keys($complaintData)) ?>,
            datasets: [{
                label: 'Complaints',
                data: <?= json_encode(array_values($complaintData)) ?>,
                backgroundColor: ['#f44336', '#ffc107', '#4caf50', '#2196f3']
            }]
        },
        options: {
            responsive: true,
        }
    });

    // PDF Download
    function downloadPDF() {
        const element = document.getElementById("report-section");
        html2pdf().from(element).save("report.pdf");
    }
</script>
</body>
</html>
