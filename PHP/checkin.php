<?php
session_start();
if (!isset($_SESSION["email"]) || !in_array($_SESSION["role"], ['staff', 'admin'])) {
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Vehicle Check-In | Valet AI System</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f3f5f7;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    form {
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.1);
      width: 350px;
    }
    h2 {
      margin-bottom: 20px;
      text-align: center;
      color: #2c3e50;
    }
    input, select {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 14px;
    }
    button {
      width: 100%;
      padding: 12px;
      background-color: #3498db;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      margin-top: 10px;
    }
    button:hover {
      background-color: #2980b9;
    }
  </style>
</head>
<body>

<form action="checkin_process.php" method="post">
 
  <h2>Vehicle Check-In</h2>
  <input type="text" name="owner_name" placeholder="Owner Name" required>
  <input type="text" name="vehicle_number" placeholder="Vehicle Number" required>
  <select name="vehicle_type" required>
    <option value="">Select Vehicle Type</option>
    <option value="Car">Car</option>
    <option value="SUV">SUV</option>
    <option value="Bike">Bike</option>
    <option value="Other">Other</option>
  </select>
  <input type="tel" name="contact" placeholder="Contact Number" required>
  <button type="submit">Submit Check-In</button>
</form>

</body>
</html>
