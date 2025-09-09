<?php
session_start();
if (!isset($_SESSION["email"]) || $_SESSION["role"] !== "staff") {
    header("Location: login.php");
    exit();
}

// DB connection
$conn = new mysqli("localhost", "root", "", "valet_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch only requested vehicles
$stmt = $conn->prepare("SELECT vehicle_number, owner_name, checkin_time, status FROM vehicle_checkins WHERE status = 'requested'");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Retrieval Requests</title>
  <style>
    body {
      font-family: Poppins, sans-serif;
      background: #f4f6f9;
      padding: 30px;
    }
    h2 {
      text-align: center;
      color: #2c3e50;
    }
    table {
      width: 90%;
      margin: 30px auto;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 14px 18px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }
    th {
      background: #e67e22;
      color: white;
    }
    tr:hover {
      background-color: #fdf3e7;
    }
    .no-data {
      text-align: center;
      font-size: 1.2em;
      color: #999;
      margin-top: 50px;
    }
  </style>
</head>
<body>

<h2>Pending Retrieval Requests</h2>

<?php if ($result->num_rows > 0): ?>
<table>
  <tr>
    <th>Vehicle No</th>
    <th>Owner Name</th>
    <th>Check-In Time</th>
    <th>Status</th>
  </tr>
  <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?php echo htmlspecialchars($row['vehicle_number']); ?></td>
      <td><?php echo htmlspecialchars($row['owner_name']); ?></td>
      <td><?php echo date("Y-m-d g:i A", strtotime($row['checkin_time'])); ?></td>
      <td><?php echo htmlspecialchars($row['status']); ?></td>
    </tr>
  <?php endwhile; ?>
</table>
<?php else: ?>
  <div class="no-data">There are no current retrieval requests.</div>
<?php endif; ?>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
