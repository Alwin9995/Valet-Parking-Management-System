<?php
session_start();
if (!isset($_SESSION["email"]) || $_SESSION["role"] !== "staff") {
    header("Location: login.php");
    exit();
}

$staff_id = $_SESSION["id"];
$conn = new mysqli("localhost", "root", "", "valet_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Update status if form is submitted
// Update status if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $vehicle_no = $_POST['vehicle_no'];
    $status = $_POST['status'];

    $update = $conn->prepare("UPDATE vehicle_checkins SET status = ? WHERE vehicle_number = ?");
    $update->bind_param("ss", $status, $vehicle_no);

    if ($update->execute()) {
        $update->close();
        // Redirect to staff_dashboard after successful update
        header("Location: staff_dashboard.php?updated=true");
        exit();
    } else {
        $update->close();
        echo "<script>alert('Failed to update status.');</script>";
    }
}


// Get today's date in YYYY-MM-DD
$today = date("Y-m-d");

// Fetch today's check-ins - remove staff_id filter or make it optional
// Option 1: Show all today's check-ins (recommended)
$stmt = $conn->prepare("SELECT vehicle_number, owner_name, status, checkin_time FROM vehicle_checkins 
                        WHERE DATE(checkin_time) = ? ORDER BY checkin_time DESC");
$stmt->bind_param("s", $today);

// Option 2: If you want to keep staff assignment, use this instead:
// $stmt = $conn->prepare("SELECT vehicle_number, owner_name, status, checkin_time FROM vehicle_checkins 
//                         WHERE (staff_id = ? OR staff_id IS NULL) AND DATE(checkin_time) = ?");
// $stmt->bind_param("is", $staff_id, $today);

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Update Vehicle Status</title>
  <style>
    body {
      font-family: Poppins, sans-serif;
      background: #f6f8fa;
      padding: 40px;
    }
    h2 {
      text-align: center;
      color: #2c3e50;
    }
    table {
      width: 95%;
      margin: 30px auto;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 14px 18px;
      text-align: center;
      border-bottom: 1px solid #ddd;
    }
    th {
      background: #3498db;
      color: white;
    }
    tr:hover {
      background-color: #f5f5f5;
    }
    select, button {
      padding: 8px 12px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }
    button {
      background: #3498db;
      color: white;
      border: none;
      cursor: pointer;
    }
    button:hover {
      background: #2980b9;
    }
    form {
      display: flex;
      gap: 10px;
      justify-content: center;
      align-items: center;
    }
    .no-data {
      text-align: center;
      padding: 20px;
      color: #666;
    }
  </style>
</head>
<body>

<h2>Today's Assigned Vehicles (<?php echo date("d M Y"); ?>)</h2>

<table>
  <tr>
    <th>Vehicle No</th>
    <th>Owner</th>
    <th>Status</th>
    <th>Check-In Time</th>
    <th>Update Status</th>
  </tr>

  <?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?php echo htmlspecialchars($row['vehicle_number']); ?></td>
        <td><?php echo htmlspecialchars($row['owner_name']); ?></td>
        <td><?php echo htmlspecialchars($row['status']); ?></td>
        <td><?php echo date("g:i A", strtotime($row['checkin_time'])); ?></td>
        <td>
          <form method="POST">
            <input type="hidden" name="vehicle_no" value="<?php echo htmlspecialchars($row['vehicle_number']); ?>">
            <select name="status" required>
              <option value="">Select</option>
              <option value="Parked" <?php echo ($row['status'] == 'Parked') ? 'selected' : ''; ?>>Parked</option>
              <option value="reached" <?php echo ($row['status'] == 'reached') ? 'selected' : ''; ?>>Moved to Retrieval Area</option>
              <option value="Retrieved" <?php echo ($row['status'] == 'Retrieved') ? 'selected' : ''; ?>>Retrieved</option>
            </select>
            <button type="submit" name="update_status">Update</button>
          </form>
        </td>
      </tr>
    <?php endwhile; ?>
  <?php else: ?>
    <tr><td colspan="5" class="no-data">No check-ins assigned today.</td></tr>
  <?php endif; ?>
</table>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>