<?php
session_start();
if (!isset($_SESSION["email"]) || !in_array($_SESSION["role"], ['staff', 'admin'])) {
    header("Location: login.php");
    exit();
}

$staff_id = $_SESSION["id"];

// DB Connection
$conn = new mysqli("localhost", "root", "", "valet_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch assigned vehicles
$stmt = $conn->prepare("SELECT v.vehicle_number, owner_name, v.status, v.checkin_time
                        FROM vehicle_checkins v
                        ");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Assigned Vehicles</title>
  <style>
    body { font-family: Poppins, sans-serif; background: #f2f2f2; padding: 30px; }
    h2 { text-align: center; color: #2c3e50; }
    table {
      width: 90%; margin: 30px auto; border-collapse: collapse;
      background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 14px 18px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }
    th { background: #3498db; color: white; }
    tr:hover { background-color: #f5f5f5; }
  </style>
</head>
<body>

<h2>Assigned Vehicles</h2>

<table>
  <tr>
    <th>Vehicle No</th>
    <th>Owner</th>
    <th>Status</th>
    <th>Check-In Time</th>
    <th>Check-In Date</th>
  </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?php echo htmlspecialchars($row['vehicle_number']); ?></td>
      <td><?php echo htmlspecialchars($row['owner_name']); ?></td>
      <td><?php echo htmlspecialchars($row['status']); ?></td>
      <td><?php echo date("g:i A", strtotime($row['checkin_time'])); ?></td>
      <td><?php echo date("Y-m-d", strtotime($row['checkin_time'])); ?></td>
    </tr>
  <?php endwhile; ?>


</table>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
