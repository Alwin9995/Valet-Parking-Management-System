<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$conn = new mysqli("localhost", "root", "", "valet_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch vehicle check-ins
$sql_checkins = "SELECT * FROM vehicle_checkins ORDER BY checkin_time DESC";
$result_checkins = $conn->query($sql_checkins);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Vehicle Check-In Report</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 30px;
      background-color: #f0f2f5;
    }

    .table-section {
      background-color: #f0f2f5;
    }

    .table-container {
      background: #ffffff;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
      overflow-x: auto;
      padding: 20px;
    }

    h2 {
      text-align: left;
      margin-bottom: 25px;
      color: #2c3e50;
      font-size: 1.8em;
      font-weight: 600;
      padding-left: 10px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
      min-width: 700px;
    }

    table thead th {
      background-color: #3498db;
      color: white;
      padding: 15px 15px;
      text-align: left;
      font-weight: 600;
      font-size: 0.95em;
      border-bottom: 2px solid #2980b9;
    }

    table tbody td {
      padding: 12px 15px;
      text-align: left;
      border-bottom: 1px solid #e0e6ee;
      color: #6a7b8e;
      font-size: 0.9em;
    }

    table tbody tr:nth-child(even) {
      background-color: #f9fbfd;
    }

    table tbody tr:hover {
      background-color: #eef2f7;
    }

    p {
      text-align: center;
      padding: 20px;
      color: #6a7b8e;
    }

    @media (max-width: 768px) {
      body {
        padding: 15px;
      }

      .table-container {
        padding: 15px;
      }

      table {
        min-width: unset;
        width: 100%;
      }

      h2 {
        font-size: 1.5em;
      }

      table thead th, table tbody td {
        padding: 10px 12px;
        font-size: 0.85em;
      }
    }
  </style>
</head>
<body>

<div class="table-section">
  <h2>Vehicle Check-In Records</h2>
  <div class="table-container">
    <?php if ($result_checkins && $result_checkins->num_rows > 0): ?>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Owner Name</th>
          <th>Vehicle Number</th>
          <th>Vehicle Type</th>
          <th>Contact</th>
          <th>Check-In Time</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result_checkins->fetch_assoc()): ?>
        <tr>
          <td><?php echo htmlspecialchars($row["id"]); ?></td>
          <td><?php echo htmlspecialchars($row["owner_name"]); ?></td>
          <td><?php echo htmlspecialchars($row["vehicle_number"]); ?></td>
          <td><?php echo htmlspecialchars($row["vehicle_type"]); ?></td>
          <td><?php echo htmlspecialchars($row["contact"]); ?></td>
          <td><?php echo htmlspecialchars($row["checkin_time"]); ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    <?php else: ?>
    <p>No check-in records found.</p>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
