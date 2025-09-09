<?php
session_start();
if (!isset($_SESSION["email"]) || $_SESSION["role"] !== "staff") {
    header("Location: login.php");
    exit();
}

$host = "localhost";
$dbname = "valet_system";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$contact = $_SESSION["contact"];

$stmt = $conn->prepare("SELECT * FROM vehicle_checkins 
                        WHERE staff_id = ? 
                          AND status = 'requested' 
                        ORDER BY id DESC 
                        LIMIT 1");


$stmt->bind_param("i", $id);
$stmt->execute();
$vehicle = $stmt->get_result()->fetch_assoc();



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_retrieved'])) {
    $vehicle_number = $_POST['vehicle_number'];
    $contact = $_POST['contact'];

    $stmt = $conn->prepare("UPDATE vehicle_checkins SET status = 'retrieved' WHERE vehicle_number = ? AND contact = ?");
    $stmt->bind_param("ss", $vehicle_number, $contact);

    if ($stmt->execute()) {
        echo "<script>alert('Vehicle marked as retrieved.'); window.location.href=window.location.href;</script>";
    } else {
        echo "<script>alert('Failed to update status. Try again.');</script>";
    }

    $stmt->close();
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Staff Dashboard | Valet AI System</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      background: #f4f6f8;
    }

    .requested{
      background-color: white;
      margin: auto;
      padding: 20px;
      margin-bottom: 20px;
      border-radius: 10px;
    }

    header {
      background-color: #2c3e50;
      color: white;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    header h1 {
      font-size: 24px;
    }

    nav a {
      color: white;
      margin-left: 20px;
      text-decoration: none;
      font-weight: 500;
    }

    nav a:hover {
      text-decoration: underline;
    }

    .container {
      max-width: 1000px;
      margin: 50px auto;
      padding: 20px;
    }

    .welcome {
      text-align: center;
      margin-bottom: 40px;
    }

    .welcome h2 {
      color: #2c3e50;
    }

    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 30px;
    }

    .card {
      background-color: white;
      border-radius: 12px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
      padding: 25px;
      text-align: center;
      transition: transform 0.3s;
    }

    .card:hover {
      transform: translateY(-6px);
    }

    .card i {
      font-size: 2.5rem;
      color: #3498db;
      margin-bottom: 15px;
    }

    .card h3 {
      margin-bottom: 10px;
      color: #2c3e50;
    }

    .card p {
      font-size: 14px;
      color: #555;
    }

    .card a {
      display: inline-block;
      margin-top: 15px;
      padding: 10px 20px;
      background-color: #3498db;
      color: white;
      text-decoration: none;
      border-radius: 6px;
      font-weight: 500;
    }

    .card a:hover {
      background-color: #2980b9;
    }

    footer {
      text-align: center;
      padding: 20px;
      color: #888;
      font-size: 0.9em;
    }
  </style>
</head>
<body>

<header>
  <h1>Valet AI | Staff Dashboard</h1>
  <nav>
    <a href="logout.php">Logout</a>
  </nav>
</header>

<div class="container">
  <div class="welcome">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION["email"]); ?> 👷</h2>
    <p>Manage vehicle assignments and status updates efficiently.</p>
  </div>
  <?php if ($vehicle && $vehicle['status'] == "requested"): ?>
    <div class="requested">
    <div class="card-big">
          <h2>🔄 Retrieval Requested</h2>
          <p><strong>Vehicle:</strong> <?php echo htmlspecialchars($vehicle['vehicle_number']); ?></p>
          <p><strong>Status:</strong> <?php echo htmlspecialchars($vehicle['status']); ?></p>
          <p>A retrieval request has been received for this vehicle.</p>
          <p>Please proceed to retrieve and deliver the vehicle to the customer promptly.</p>

          <form action="" method="POST" style="margin-top: 20px;">
              <input type="hidden" name="vehicle_number" value="<?php echo htmlspecialchars($vehicle['vehicle_number']); ?>">
              <input type="hidden" name="contact" value="<?php echo htmlspecialchars($vehicle['contact']); ?>">
              <button type="submit" name="mark_retrieved" style="
                  padding: 10px 20px;
                  background-color: #27ae60;
                  color: white;
                  border: none;
                  border-radius: 6px;
                  font-weight: bold;
                  cursor: pointer;
              ">✅ Mark as Retrieved</button>
          </form>
      </div>
    </div>
  <?php else: ?>

        
    <?php endif; ?>
   

  <div class="cards">
    <div class="card">
      <i class="fa fa-car"></i>
      <h3>Vehicle Check-in</h3>
      <p>Check-in new vehicles to the parking lot.</p>
      <a href="checkin.php">Check-in Vehcle</a>
    </div>

    <div class="card">
      <i class="fas fa-car-side"></i>
      <h3>Assigned Vehicles</h3>
      <p>View the list of vehicles currently assigned to you.</p>
      <a href="assigned_vehicles.php">View Assigned</a>
    </div>

    <div class="card">
      <i class="fas fa-tools"></i>
      <h3>Update Vehicle Status</h3>
      <p>Change the current state of parked or retrieved vehicles.</p>
      <a href="update_vehicle.php">Update Status</a>
    </div>

    <div class="card">
      <i class="fas fa-bell"></i>
      <h3>Retrieval Requests</h3>
      <p>Process customer requests for retrieving parked vehicles.</p>
      <a href="staff_retrieval_requests.php">View Requests</a>
    </div>

    <div class="card">
      <i class="fas fa-sign-out-alt"></i>
      <h3>Logout</h3>
      <p>Exit the staff portal securely.</p>
      <a href="logout.php">Logout</a>
    </div>
  </div>
</div>

<footer>
  &copy; <?php echo date("Y"); ?> Valet AI System. All rights reserved.
</footer>

</body>
</html>
