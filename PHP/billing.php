<?php
session_start();
if (!isset($_SESSION["email"]) || $_SESSION["role"] !== "customer") {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Receipts</title>
  <style>
    body { font-family: Arial; padding: 30px; background: #f0f4f8; }
    .receipt {
      background: white;
      padding: 20px;
      margin: auto;
      width: 90%;
      border-radius: 10px;
      max-width: 600px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .receipt h2 { margin-bottom: 10px; }
    .receipt p { margin: 6px 0; }
    .amount { font-size: 20px; color: green; }

    .pay-btn {
      display: inline-block;
      margin-top: 20px;
      padding: 12px 25px;
      background-color: #3498db;
      color: white;
      text-decoration: none;
      border-radius: 8px;
      font-weight: bold;
      transition: background-color 0.3s;
    }

    .pay-btn:hover {
      background-color: #2980b9;
    }
  </style>
</head>
<body>
  <div class="receipt">
    <h2>Digital Receipt</h2>
    <p>Customer: John Doe</p>
    <p>Vehicle: KL-07-AB-1234</p>
    <p>Check-In: 10:00 AM</p>
    <p>Check-Out: 1:00 PM</p>
    <p>Total Hours: 3 hrs</p>
    <p class="amount"><strong>Total Amount: ₹150</strong></p>
    <p>Payment Method: UPI</p>
    <a href="payment.php" class="pay-btn">Make Payment</a>
  </div>
</body>
</html>
