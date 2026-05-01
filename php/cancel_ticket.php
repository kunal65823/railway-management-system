<?php
// cancel_ticket.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
require_once 'auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Only POST allowed.']);
    exit;
}

$conn = getConnection();
$pnr = $conn->real_escape_string(trim($_POST['pnr']));

if (empty($pnr)) {
    echo json_encode(['success' => false, 'message' => 'PNR is required.']);
    exit;
}

// Check reservation exists and is not already cancelled
$res = $conn->query("SELECT * FROM reservations WHERE pnr_number = '$pnr' AND status != 'Cancelled'");
if (!$res || $res->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Reservation not found or already cancelled.']);
    exit;
}

$reservation = $res->fetch_assoc();
$train_id = $reservation['train_id'];

// Update status
$conn->query("UPDATE reservations SET status = 'Cancelled' WHERE pnr_number = '$pnr'");

// Restore seat count
$conn->query("UPDATE trains SET available_seats = available_seats + 1 WHERE train_id = $train_id");

echo json_encode(['success' => true, 'message' => "Ticket with PNR $pnr has been cancelled successfully."]);

$conn->close();
?>
