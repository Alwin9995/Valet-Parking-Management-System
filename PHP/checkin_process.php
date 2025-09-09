<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $owner_name = htmlspecialchars($_POST["owner_name"]);
    $vehicle_number = htmlspecialchars($_POST["vehicle_number"]);
    $vehicle_type = htmlspecialchars($_POST["vehicle_type"]);
    $contact = htmlspecialchars($_POST["contact"]);

    // Database connection settings
    $servername = "localhost";
    $username = "root";       // Change if needed
    $password = "";           // Change if needed
    $dbname = "valet_system";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $id = $_SESSION["contact"];

    // Prepare & execute insert query
    $stmt = $conn->prepare("INSERT INTO vehicle_checkins (owner_name, vehicle_number, vehicle_type, contact ,staff_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $owner_name, $vehicle_number, $vehicle_type, $contact, $id);

    if ($stmt->execute()) {
        $insert_success = true;
    } else {
        $insert_success = false;
    }

    $stmt->close();
    $conn->close();
}
else {
    header("Location: checkin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Check-In Confirmation | Valet AI System</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to right, #eef1f6, #ffffff);
      color: #333;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      text-align: center;
    }

    .card {
      background: white;
      padding: 40px;
      border-radius: 16px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.1);
      max-width: 500px;
      width: 90%;
    }

    h2 {
      color: #2c3e50;
      margin-bottom: 20px;
    }

    p {
      font-size: 18px;
      color: #555;
    }

    .btn {
      margin-top: 30px;
      display: inline-block;
      background-color: #3498db;
      color: white;
      padding: 12px 30px;
      text-decoration: none;
      border-radius: 8px;
      transition: background-color 0.3s;
    }

    .btn:hover {
      background-color: #2980b9;
    }
  </style>
</head>
<body>

<div class="card">
  <?php if (isset($insert_success) && $insert_success): ?>
    <h2>✅ Vehicle Successfully Checked-In!</h2>
    <p>Thank you, <strong><?php echo $owner_name; ?></strong>.</p>
    <p>Your <strong><?php echo $vehicle_type; ?></strong> with number <strong><?php echo $vehicle_number; ?></strong> has been registered.</p>
    <p>We will notify you when your vehicle is ready for retrieval.</p>
  <?php else: ?>
    <h2>❌ Check-In Failed</h2>
    <p>Sorry, there was an error processing your request. Please try again.</p>
  <?php endif; ?>

  <a href="staff_dashboard.php" class="btn">Back to Home</a>
</div>

</body>
</html>
