<?php
session_start();
$host = "localhost";
$db = "valet_system";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION["email"]) || $_SESSION["role"] !== "customer") {
    header("Location: login.php");
    exit();
}

$contact = $_SESSION["contact"];
$stmt = $conn->prepare("SELECT * FROM vehicle_checkins WHERE contact = ? ORDER BY checkin_time DESC");
$stmt->bind_param("i", $contact);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Booking History</title>
  <style>
    body { font-family: Arial; padding: 30px; background: #f0f0f0; }
    table { border-collapse: collapse; width: 90%; margin: auto; background: white; }
    th, td { padding: 12px; border: 1px solid #ccc; text-align: center; }
    th { background-color: #3498db; color: white; }
    tr:nth-child(even) { background-color: #f9f9f9; }
  </style>
</head>
<body>
  <h2 style="text-align:center;">Booking History</h2>
  <table>
    <tr>
      <th>Date</th>
      <th>Vehicle No</th>
      <th>Check-In Time</th>
      <th>Check-Out Time</th>
      <th>Status</th>
    </tr>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo date('Y-m-d', strtotime($row['checkin_time'])); ?></td>
                <td><?php echo htmlspecialchars($row['vehicle_number']); ?></td>
                <td><?php echo date('h:i A', strtotime($row['checkin_time'])); ?></td>
                <td>
                    <?php 
                        echo $row['checkout_time'] 
                            ? date('h:i A', strtotime($row['checkout_time'])) 
                            : 'N/A'; 
                    ?>
                </td>
                <td><?php echo htmlspecialchars($row['status']); ?></td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="5">No booking history found.</td>
        </tr>
    <?php endif; ?>

  </table>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
