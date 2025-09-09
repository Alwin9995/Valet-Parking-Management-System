<?php
session_start();
if (!isset($_SESSION["email"]) || $_SESSION["role"] !== "customer") {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "valet_system");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Handle payment submission + retrieval request
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["method"])) {
    $contact = $_POST["contact"];
    $vehicle_number = $_POST["vehicle_number"];
    $method = $_POST["method"];
    $details = isset($_POST["details"]) ? $_POST["details"] : "";
    $amount = floatval(str_replace("₹", "", $_POST["amount"]));
    $customer_email = $_SESSION["email"];
    $request_time = date("Y-m-d H:i:s");
    $status = "Pending";

    // Insert payment
    $stmt = $conn->prepare("INSERT INTO payments (contact, vehicle_number, method, details, amount) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssd", $contact, $vehicle_number, $method, $details, $amount);
    $stmt->execute();
    $stmt->close();

    // Insert retrieval request
    $stmt = $conn->prepare("INSERT INTO retrieval_requests (vehicle_number, customer_email, request_time, status, contact) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $vehicle_number, $customer_email, $request_time, $status, $contact);
    $stmt->execute();
    $stmt->close();

    // Update vehicle_checkins status
    $update = $conn->prepare("UPDATE vehicle_checkins SET status = 'requested', amount = ? WHERE vehicle_number = ? AND contact = ?");
    $update->bind_param("dss", $amount, $vehicle_number, $contact);
    $update->execute();
    $update->close();

    echo "<script>alert('Payment successful and retrieval request sent!'); window.location.href='customer_home.php';</script>";
    exit();
}

// Initial page load to calculate total
if (isset($_POST["contact"], $_POST["vehicle_number"])) {
    $contact = $_POST["contact"];
    $vehicle_number = $_POST["vehicle_number"];

    $stmt = $conn->prepare("SELECT * FROM vehicle_checkins WHERE contact = ? AND vehicle_number = ? ORDER BY checkin_time DESC LIMIT 1");
    $stmt->bind_param("ss", $contact, $vehicle_number);
    $stmt->execute();
    $vehicle = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($vehicle) {
        $checkin_time = new DateTime($vehicle["checkin_time"]);
        $now = new DateTime();
        $seconds_diff = $now->getTimestamp() - $checkin_time->getTimestamp();
        $hours = max(1, ceil($seconds_diff / 3600));
        $rate_per_hour = 50;
        $total_amount = $hours * $rate_per_hour;
    } else {
        echo "<script>alert('Vehicle data not found.'); window.location.href='customer_home.php';</script>";
        exit();
    }
} else {
    header("Location: customer_home.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment | Valet AI System</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background-image: url('https://content.jdmagicbox.com/comp/def_content/valet-parking-services/4-valet-parking-services-4-0p6bk.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .payment-box {
      background: rgba(255, 255, 255, 0.95);
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
      width: 400px;
    }

    h2 {
      text-align: center;
      color: #2c3e50;
    }

    label {
      font-weight: 600;
      margin-top: 15px;
      display: block;
      color: #333;
    }

    input, select {
      width: 100%;
      padding: 12px;
      margin-top: 8px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
    }

    button {
      width: 100%;
      background: #3498db;
      color: white;
      border: none;
      padding: 14px;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      margin-top: 25px;
      cursor: pointer;
    }

    .back-link {
      display: block;
      text-align: center;
      margin-top: 15px;
      color: #777;
      text-decoration: none;
      font-size: 14px;
    }

    .back-link:hover {
      text-decoration: underline;
    }
  </style>
  <script>
    function toggleDetailsField() {
      const method = document.getElementById("method").value;
      const details = document.getElementById("details-field");
      details.style.display = (method === "Cash") ? "none" : "block";
    }
  </script>
</head>
<body>

<div class="payment-box">
  <h2>Make Payment</h2>
  <form method="POST">
    <label>Total Amount</label>
    <input type="text" name="amount" value="₹<?php echo $total_amount; ?>" readonly>

    <label>Payment Method</label>
    <select name="method" id="method" onchange="toggleDetailsField()" required>
      <option value="">Select</option>
      <option value="UPI">UPI</option>
      <option value="Credit Card">Credit Card</option>
      <option value="Debit Card">Debit Card</option>
      <option value="Cash">Cash</option>
    </select>

    <div id="details-field">
      <label>UPI ID / Card No.</label>
      <input type="text" name="details" placeholder="Enter UPI ID or card number">
    </div>

    <input type="hidden" name="contact" value="<?php echo htmlspecialchars($contact); ?>">
    <input type="hidden" name="vehicle_number" value="<?php echo htmlspecialchars($vehicle_number); ?>">

    <button type="submit">Pay Now</button>
    <a class="back-link" href="customer_home.php">← Back to Dashboard</a>
  </form>
</div>

<script>
  toggleDetailsField(); // Run on load
</script>

</body>
</html>
