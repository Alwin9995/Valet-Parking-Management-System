<?php
session_start();
if (!isset($_SESSION["email"]) || !in_array($_SESSION["role"], ['staff', 'admin'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Check-In Status</title>
  <style>
    body { font-family: Arial; padding: 30px; background: #f0f0f0; }
    .box { background: white; padding: 20px; border-radius: 10px; max-width: 600px; margin: auto; }
  </style>
</head>
<body>
  <div class="box">
    <h2>Current Check-In Status</h2>
    <p>Status: <strong>Parked</strong></p>
    <p>Vehicle No: <strong>KL-07-AB-1234</strong></p>
    <p>Check-In Time: <strong>10:25 AM</strong></p>
    <p>Estimated Pickup Time: <strong>1:00 PM</strong></p>
  </div>
</body>
</html>
