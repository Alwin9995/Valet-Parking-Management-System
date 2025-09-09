<?php
session_start();

$host = "localhost";
$dbname = "valet_system";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION["email"]) || $_SESSION["role"] !== "customer") {
    header("Location: login.php");
    exit();
}

$contact = $_SESSION["contact"];

$stmt = $conn->prepare("SELECT * FROM vehicle_checkins 
                        WHERE contact = ? 
                          AND status != 'completed' 
                        ORDER BY id DESC 
                        LIMIT 1");


$stmt->bind_param("i", $contact);
$stmt->execute();
$vehicle = $stmt->get_result()->fetch_assoc();

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Status Notifications</title>
  <style>
    body { font-family: Arial; background: #eef1f6; }
    .notif { background: white; padding: 15px; border-left: 6px solid #3498db; width: 90%; border-radius: 8px; }
    .card-big{
      background-color: white;
      margin:70px;
      padding: 20px;
      margin-bottom: 20px;
      border-radius: 10px;
    }
  </style>
</head>
<body>
  <?php include('navbar.php') ?>
  <h2 style="text-align:center;">Notifications</h2>

  <?php if ($vehicle && in_array($vehicle['status'], ["entered", "Parked"])): ?>
    <div class="requested">
        <div class="card-big">
            <h2>🚗 Vehicle Status</h2>
            <p><strong>Vehicle:</strong> <?php echo htmlspecialchars($vehicle['vehicle_number']); ?></p>
            <p><strong>Status:</strong> <?php echo htmlspecialchars($vehicle['status']); ?></p>
            <p><strong>Check-In Date and Time:</strong> <?php echo htmlspecialchars($vehicle['checkin_time']); ?></p>
            <p><strong>Slot No:</strong> <?php echo htmlspecialchars($vehicle['vehicle_type']); ?></p>

            <form method="POST" action="payment.php">
                <input type="hidden" name="contact" value="<?php echo htmlspecialchars($vehicle['contact']); ?>">
                <input type="hidden" name="vehicle_number" value="<?php echo htmlspecialchars($vehicle['vehicle_number']); ?>">
                <button class="btn-retrieve" type="submit">Request Retrieval</button>
            </form>
        </div>

    <?php elseif ($vehicle && $vehicle['status'] == "requested"): ?>
        <div class="card-big">
            <h2>🔄 Retrieval Requested</h2>
            <p><strong>Vehicle:</strong> <?php echo htmlspecialchars($vehicle['vehicle_number']); ?></p>
            <p><strong>Status:</strong> <?php echo htmlspecialchars($vehicle['status']); ?></p>
            <p>Your retrieval request has been submitted. Our staff will retrieve your vehicle shortly.</p>
            <p>If you have any urgent request, please contact the front desk.</p>
        </div>
    <?php elseif ($vehicle && $vehicle['status'] == "retrieved"): ?>
        <div class="card-big">
            <h2>🔄 Retrieval Requested</h2>
            <p><strong>Vehicle:</strong> <?php echo htmlspecialchars($vehicle['vehicle_number']); ?></p>
            <p><strong>Status:</strong> <?php echo htmlspecialchars($vehicle['status']); ?></p>
            <p>Your vehicle has been requested to be retrieved.</p>
            <p>Please come to the retrieval area fastly.</p>
        </div>
        <?php elseif ($vehicle && $vehicle['status'] == "reached"): ?>
        <div class="card-big">
            <h2>🔄 Retrieval Requested</h2>
            <p><strong>Vehicle:</strong> <?php echo htmlspecialchars($vehicle['vehicle_number']); ?></p>
            <p><strong>Status:</strong> <?php echo htmlspecialchars($vehicle['status']); ?></p>
            <p>Your vehicle has been reached the retrievel area.</p>
            <p>Please come to the retrieval area fastly.</p>
        </div>
    <?php else: ?>
        <!-- <div class="card-big">
            <h2>🚘 No Vehicle Found</h2>
            <p>You haven’t checked in any vehicle yet.</p>
            <p>Click below to add your vehicle to the valet system.</p>
            <a href="checkin.php" class="btn-retrieve" style="background-color:#3498db;">Add Vehicle</a>
        </div> -->
    <?php endif; ?>
    </div>
</body>
</html>
