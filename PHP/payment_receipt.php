<?php
session_start();
if (!isset($_SESSION["email"]) || $_SESSION["role"] !== "customer") {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "valet_system");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$contact = $_SESSION["contact"];

// Get latest payment for the logged-in customer
$stmt = $conn->prepare("
    SELECT p.*, vc.checkin_time 
    FROM payments p 
    JOIN vehicle_checkins vc ON p.vehicle_number = vc.vehicle_number AND p.contact = vc.contact 
    WHERE vc.contact = ? 
    ORDER BY p.id DESC LIMIT 1
");
$stmt->bind_param("s", $contact);
$stmt->execute();
$result = $stmt->get_result();
$payment = $result->fetch_assoc();
$stmt->close();

if (!$payment) {
    echo "<script>alert('No payment found.'); window.location.href='customer_home.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment Receipt</title>
  <style>
    body {
      font-family: 'Arial', sans-serif;
      background-color: #f4f4f4;
      padding: 40px;
    }
    .receipt {
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      max-width: 600px;
      margin: auto;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #2c3e50;
    }
    table {
      width: 100%;
      margin-top: 20px;
      border-collapse: collapse;
    }
    th, td {
      padding: 12px 10px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }
    .print-btn {
      margin-top: 25px;
      text-align: center;
    }
    .print-btn button {
      background: #3498db;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
    }
    .print-btn button:hover {
      background: #2980b9;
    }
    @media print {
      .print-btn {
        display: none;
      }
    }
  </style>
</head>
<body>

<div class="receipt">
  <h2>Payment Receipt</h2>
  <table>
    <tr><th>Receipt ID</th><td>#<?php echo $payment["id"]; ?></td></tr>
    <tr><th>Customer Contact</th><td><?php echo htmlspecialchars($payment["contact"]); ?></td></tr>
    <tr><th>Vehicle Number</th><td><?php echo htmlspecialchars($payment["vehicle_number"]); ?></td></tr>
    <tr><th>Check-in Time</th><td><?php echo $payment["checkin_time"]; ?></td></tr>
    <tr><th>Payment Method</th><td><?php echo $payment["method"]; ?></td></tr>
    <?php if ($payment["method"] !== "Cash"): ?>
      <tr><th>Payment Details</th><td><?php echo htmlspecialchars($payment["details"]); ?></td></tr>
    <?php endif; ?>
    <tr><th>Amount Paid</th><td>₹<?php echo number_format($payment["amount"], 2); ?></td></tr>
    <tr><th>Payment Date</th><td><?php echo $payment["payment_date"] ?? date("Y-m-d H:i:s"); ?></td></tr>
  </table>

  <div class="print-btn">
    <button onclick="window.print()">🖨️ Print Receipt</button>
  </div>
</div>

</body>
</html>
