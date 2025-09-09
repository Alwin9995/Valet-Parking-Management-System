<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$conn = new mysqli("localhost", "root", "", "valet_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch distinct categories
$category_query = "SELECT DISTINCT vehicle_type FROM vehicle_checkins ORDER BY vehicle_type";
$category_result = $conn->query($category_query);

// Prepare vehicle data grouped by category
$vehicles_by_category = [];

if ($category_result && $category_result->num_rows > 0) {
    while ($cat_row = $category_result->fetch_assoc()) {
        $category = $cat_row['vehicle_type'];
        $vehicle_query = $conn->prepare("SELECT * FROM vehicle_checkins WHERE vehicle_type = ? ORDER BY checkin_time DESC");
        $vehicle_query->bind_param("s", $category);
        $vehicle_query->execute();
        $result = $vehicle_query->get_result();

        $vehicles_by_category[$category] = $result->fetch_all(MYSQLI_ASSOC);
        $vehicle_query->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Vehicles by Category</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f0f2f5;
      margin: 0;
      padding: 30px;
    }
    h2 {
      color: #2c3e50;
      margin-top: 40px;
    }
    .table-container {
      background: white;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      margin-bottom: 40px;
      overflow-x: auto;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 700px;
    }
    th, td {
      padding: 12px 16px;
      border-bottom: 1px solid #e0e0e0;
      text-align: left;
    }
    th {
      background-color: #3498db;
      color: white;
    }
    tr:nth-child(even) {
      background-color: #f9f9f9;
    }
    p.no-data {
      color: #888;
      padding: 20px;
    }
    @media (max-width: 768px) {
      body {
        padding: 15px;
      }
      table {
        min-width: unset;
        width: 100%;
      }
    }
  </style>
</head>
<body>

  <h1>Vehicles by Category</h1>

  <?php if (!empty($vehicles_by_category)): ?>
    <?php foreach ($vehicles_by_category as $category => $vehicles): ?>
      <h2><?php echo htmlspecialchars($category); ?></h2>
      <div class="table-container">
        <?php if (count($vehicles) > 0): ?>
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Owner Name</th>
              <th>Vehicle Number</th>
              <th>Contact</th>
              <th>Check-In Time</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($vehicles as $row): ?>
            <tr>
              <td><?php echo htmlspecialchars($row["id"]); ?></td>
              <td><?php echo htmlspecialchars($row["owner_name"]); ?></td>
              <td><?php echo htmlspecialchars($row["vehicle_number"]); ?></td>
              <td><?php echo htmlspecialchars($row["contact"]); ?></td>
              <td><?php echo htmlspecialchars($row["checkin_time"]); ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <?php else: ?>
          <p class="no-data">No vehicles found under <?php echo htmlspecialchars($category); ?>.</p>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <p class="no-data">No vehicle categories found.</p>
  <?php endif; ?>

</body>
</html>
