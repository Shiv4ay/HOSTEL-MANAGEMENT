<?php
session_start();
require_once __DIR__ . '/../db.php';

if (!isset($_SESSION['student'])) {
    header('Location: index.html');
    exit;
}

$student = $_SESSION['student'];
$stuId   = $student['id'];
$stuName = $student['name'];


$feePlan = [];
$stmt = $conn->prepare("SELECT DISTINCT YEAR(payment_date) AS year FROM payments WHERE student_id = ?");
$stmt->bind_param('i', $stuId);
$stmt->execute();
$res = $stmt->get_result();
while ($r = $res->fetch_assoc()) {
    $y = (int)$r['year'];
    $feePlan["$y-" . ($y + 1)] = 200000; 
}



$data = [];
$stmt = $conn->prepare(
    "SELECT 
         amount,
         payment_date
     FROM payments
     WHERE student_id = ?"
);
$stmt->bind_param('i', $stuId);
$stmt->execute();
$res = $stmt->get_result();

while ($row = $res->fetch_assoc()) {
    $dt = new DateTime($row['payment_date']);
    $year = $dt->format('Y');
    $acad_year = "$year-" . ($year + 1);

    if (!isset($data[$acad_year])) {
        $data[$acad_year] = [
            'paid' => 0,
            'last_pay' => '',
            'payments' => [],
        ];
    }

    $data[$acad_year]['paid'] += $row['amount'];
    $data[$acad_year]['payments'][] = $row;

    // Update last payment date if newer
    if (!$data[$acad_year]['last_pay'] || $row['payment_date'] > $data[$acad_year]['last_pay']) {
        $data[$acad_year]['last_pay'] = $row['payment_date'];
    }
}

$stmt->close();



$rows = [];
foreach ($feePlan as $year => $totalFee) {
    $paid   = $data[$year]['paid']      ?? 0;
    $last   = $data[$year]['last_pay']  ?? '—';
    $bal    = max($totalFee - $paid, 0);
    $status = $bal == 0 ? 'Paid' : ($paid > 0 ? 'Partial' : 'Unpaid');
    $rows[] = [$year, $totalFee, $paid, $bal, $status, $last];
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Student Fees</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, black, rgb(95, 94, 94));
      color: #f0f4f8;
      display: flex;
    }
    .sidebar {
      width: 220px;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      background: linear-gradient(to right, #1a6fa0ff, rgba(9, 114, 155, 0.91));
      padding: 20px;
      display: flex;
      flex-direction: column;
      align-items: flex-start;
    }
    .sidebar img {
      height: 60px;
      margin: 0 auto 30px;
      display: block;
    }
    .sidebar a {
      color: #fff;
      text-decoration: none;
      margin: 10px 0;
      font-size: 16px;
      width: 100%;
      padding: 10px;
      border-radius: 5px;
      transition: background-color 0.3s ease;
    }
    .sidebar a:hover {
      background-color: #0ba1c0;
    }
    .sidebar a i {
      margin-right: 10px;
    }
    .main-content {
      margin-left: 240px;
      padding: 40px;
      width: calc(100% - 240px);
    }
    h1 {
      margin-bottom: 20px;
    }
    .fee-table {
      width: 100%;
      border-collapse: collapse;
      background-color: white;
      color: black;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }
    .fee-table th, .fee-table td {
      padding: 12px 16px;
      border-bottom: 1px solid #ccc;
      text-align: center;
    }
    .fee-table th {
      background-color: #0dc7f1;
      color: black;
    }
    .status-badge {
      padding: 5px 10px;
      border-radius: 12px;
      font-weight: bold;
      color: white;
    }
    .status-badge.paid { background-color: green; }
    .status-badge.partial { background-color: orange; }
    .download-btn {
      background-color: #0dc7f1;
      color: black;
      border: none;
      font-weight: bold;
      padding: 8px 12px;
      border-radius: 5px;
      cursor: pointer;
    }
    .download-btn:hover {
      background-color: #0aa3c2;
    }
  </style>
</head>
<body>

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
    <h1>Year-wise Fee Status</h1>

    <table class="fee-table">
      <thead>
        <tr>
          <th>Academic Year</th>
          <th>Total Fees</th>
          <th>Paid</th>
          <th>Balance</th>
          <th>Status</th>
          <th>Last Payment</th>
          <th>Receipt</th>
        </tr>
      </thead>
      <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= $r[0] ?></td>
      <td>₹<?= number_format($r[1]) ?></td>
      <td>₹<?= number_format($r[2]) ?></td>
      <td>₹<?= number_format($r[3]) ?></td>
      <td>
        <span class="status-badge <?= strtolower($r[4]) ?>">
          <?= $r[4] ?>
        </span>
      </td>
      <td><?= $r[5] !== '—' ? date('d M Y', strtotime($r[5])) : '—' ?></td>
      <td>
        <?php if ($r[2] > 0): ?>
          <button class="download-btn">
            <i class="fa fa-download"></i> Download
          </button>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
</tbody>

    </table>
  </div>

  <!-- Hidden student info -->
  <div id="student-info" style="display: none;">
    <span id="student-name"><?= htmlspecialchars($stuName) ?></span>
    <span id="student-id"><?= htmlspecialchars($stuId) ?></span>
  </div>

  <!-- Required JS Libraries -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js"></script>

  <!-- Your JS code -->
  <script>
    window.onload = function () {
      const { jsPDF } = window.jspdf;

      document.querySelectorAll('.download-btn').forEach(btn => {
        btn.addEventListener('click', function () {
          const doc = new jsPDF();

          const name = document.getElementById("student-name")?.textContent || 'N/A';
          const id = document.getElementById("student-id")?.textContent || 'N/A';

          const row = this.closest("tr");
          const year = row.children[0].textContent;
          const total = row.children[1].textContent;
          const paid = row.children[2].textContent;
          const balance = row.children[3].textContent;
          const status = row.children[4].textContent;
          const date = row.children[5].textContent;

          doc.setFontSize(16);
          doc.text("PES University", 80, 15);
          doc.setFontSize(12);
          doc.text("Hostel Fee Receipt", 85, 25);
          doc.line(10, 30, 200, 30);

          doc.setFontSize(11);
          doc.text(`Name: ${name}`, 20, 40);
          doc.text(`Student ID: ${id}`, 20, 48);
          doc.text(`Academic Year: ${year}`, 20, 56);

          doc.autoTable({
            startY: 65,
            head: [['Total Fee', 'Paid', 'Balance', 'Status', 'Last Payment']],
            body: [[total, paid, balance, status, date]],
          });

          doc.setFontSize(10);
          doc.text("This is a system-generated receipt.", 15, doc.internal.pageSize.height - 20);
          doc.text("For queries, contact hosteladmin@pes.edu", 15, doc.internal.pageSize.height - 14);

          doc.save(`FeeReceipt-${year}.pdf`);
        });
      });
    };
  </script>

</body>
</html>
