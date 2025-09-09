<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "valet_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$search_result = null;
$search_query = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['vehicle_number'])) {
    $search_query = trim($_POST['vehicle_number']);
    $stmt = $conn->prepare("SELECT * FROM vehicle_checkins WHERE vehicle_number = ? ORDER BY checkin_time DESC");
    $stmt->bind_param("s", $search_query);
    $stmt->execute();
    $search_result = $stmt->get_result();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Search Vehicle</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 40px;
      background-color: #f0f2f5;
    }

    h2 {
      color: #2c3e50;
      margin-bottom: 20px;
    }

    form {
      margin-bottom: 30px;
    }

    input[type="text"] {
      padding: 10px;
      width: 250px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 16px;
    }

    button {
      padding: 10px 20px;
      background-color: #3498db;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
    }

    .table-container {
      background: white;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    table th, table td {
      padding: 12px;
      border-bottom: 1px solid #ddd;
      text-align: left;
    }

    table th {
      background-color: #3498db;
      color: white;
    }

    .no-result {
      color: #888;
      margin-top: 20px;
    }
  </style>
</head>
<body>

<h2>Search Vehicle by Number</h2>
<form method="POST">
  <input type="text" name="vehicle_number" placeholder="Enter vehicle number" required value="<?php echo htmlspecialchars($search_query); ?>">
  <button type="submit">Search</button>
</form>

<?php if ($search_result): ?>
  <?php if ($search_result->num_rows > 0): ?>
    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Owner Name</th>
            <th>Vehicle Number</th>
            <th>Vehicle Type</th>
            <th>Contact</th>
            <th>Status</th>
            <th>Check-In Time</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $search_result->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($row['id']); ?></td>
            <td><?php echo htmlspecialchars($row['owner_name']); ?></td>
            <td><?php echo htmlspecialchars($row['vehicle_number']); ?></td>
            <td><?php echo htmlspecialchars($row['vehicle_type']); ?></td>
            <td><?php echo htmlspecialchars($row['contact']); ?></td>
            <td><?php echo htmlspecialchars($row['status']); ?></td>
            <td><?php echo htmlspecialchars($row['checkin_time']); ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <p class="no-result">No records found for vehicle number: <strong><?php echo htmlspecialchars($search_query); ?></strong></p>
  <?php endif; ?>
<?php endif; ?>

</body>
</html>
