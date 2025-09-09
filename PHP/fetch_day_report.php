<?php
header('Content-Type: application/json');
$conn = new mysqli("localhost", "root", "", "valet_system");

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'error' => 'DB Connection failed']);
    exit();
}

if (!isset($_GET['date'])) {
    echo json_encode(['success' => false, 'error' => 'Date not provided']);
    exit();
}

$date = $_GET['date'];
$records = [];

$sql = "SELECT id, owner_name, vehicle_number, checkin_time, amount
        FROM vehicle_checkins 
        WHERE DATE(checkin_time) = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $date);
$stmt->execute();
$result = $stmt->get_result();

$total_income = 0;
$total_entries = 0;

while ($row = $result->fetch_assoc()) {
    $records[] = $row;
    $total_entries++;
    $total_income += (float)$row['amount'];
}

echo json_encode([
    'success' => true,
    'date' => $date,
    'total_entries' => $total_entries,
    'total_income' => $total_income,
    'records' => $records
]);

$conn->close();
?>
