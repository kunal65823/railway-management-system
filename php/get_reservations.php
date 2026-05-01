<?php
// get_reservations.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once 'auth.php';
requireLogin();

$conn = getConnection();

$sql = "SELECT * FROM reservation_details ORDER BY booking_date DESC LIMIT 50";
$result = $conn->query($sql);

$reservations = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $reservations[] = $row;
    }
}

echo json_encode(['success' => true, 'reservations' => $reservations, 'count' => count($reservations)]);
$conn->close();
?>
