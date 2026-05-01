<?php
// check_pnr.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once 'auth.php';
requireLogin();

$conn = getConnection();
$pnr = isset($_GET['pnr']) ? $conn->real_escape_string(trim($_GET['pnr'])) : '';

if (empty($pnr)) {
    echo json_encode(['success' => false, 'message' => 'PNR number is required.']);
    exit;
}

$sql = "SELECT * FROM reservation_details WHERE pnr_number = '$pnr'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $data = $result->fetch_assoc();
    echo json_encode(['success' => true, 'reservation' => $data]);
} else {
    echo json_encode(['success' => false, 'message' => 'No reservation found for this PNR.']);
}

$conn->close();
?>
