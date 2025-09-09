<?php
session_start();

if (!isset($_SESSION["email"]) || $_SESSION["role"] !== "customer") {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["contact"])) {
    $vehicle_number = $_POST["vehicle_number"];
    $customer_email = $_SESSION["email"];
    $request_time = date("Y-m-d H:i:s");
    $status = "Pending"; 
    $contact = $_POST['contact']; 

    // DB connection
    $conn = new mysqli("localhost", "root", "", "valet_system");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Save request
    $stmt = $conn->prepare("INSERT INTO retrieval_requests (vehicle_number, customer_email, request_time, status,contact) VALUES (?, ?, ?, ?,?)");
    $stmt->bind_param("sssss", $vehicle_number, $customer_email, $request_time, $status,$contact);

    if ($stmt->execute()) {
        $stmt->close();
        $update = $conn->prepare("UPDATE vehicle_checkins SET status = 'requested' WHERE vehicle_number = ? AND contact = ?");
        $update->bind_param("si", $vehicle_number, $_POST["contact"]);
        $update->execute();
        $update->close();

        echo "<script>alert('Retrieval request sent successfully! Staff will be notified.'); window.location.href='customer_home.php';</script>";
    } else {
        echo "<script>alert('Failed to send request. Try again.'); window.location.href='customer_home.php';</script>";
    }

    
    $conn->close();
} else {
    header("Location: customer_home.php");
    exit();
}
?>
