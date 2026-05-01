<?php
// search_trains.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once 'db_connect.php';

$conn = getConnection();

$source      = isset($_GET['source']) ? $conn->real_escape_string(trim($_GET['source'])) : '';
$destination = isset($_GET['destination']) ? $conn->real_escape_string(trim($_GET['destination'])) : '';

if (empty($source) || empty($destination)) {
    echo json_encode(['success' => false, 'message' => 'Source and destination are required.']);
    exit;
}

$sql = "SELECT * FROM trains 
        WHERE LOWER(source) = LOWER('$source') 
        AND LOWER(destination) = LOWER('$destination')
        AND available_seats > 0";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $trains = [];
    while ($row = $result->fetch_assoc()) {
        $trains[] = $row;
    }
    echo json_encode(['success' => true, 'trains' => $trains]);
} else {
    echo json_encode(['success' => false, 'message' => 'No trains found for this route.']);
}

$conn->close();
?>
