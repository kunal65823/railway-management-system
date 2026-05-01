<?php
// confirm_payment.php - Confirms payment and updates reservation to Confirmed status
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
require_once 'auth.php';
require_once 'db_connect.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Only POST allowed.']);
    exit;
}

$conn = getConnection();

$pnr = $conn->real_escape_string(trim($_POST['pnr']));

if (!$pnr) {
    echo json_encode(['success' => false, 'message' => 'PNR number is required.']);
    exit;
}

// Find the pending reservation
$result = $conn->query("SELECT r.*, t.available_seats FROM reservations r 
                        JOIN trains t ON r.train_id = t.train_id 
                        WHERE r.pnr_number = '$pnr' AND r.payment_status = 'Pending'");

if (!$result || $result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Reservation not found or already confirmed.']);
    exit;
}

$reservation = $result->fetch_assoc();

// Check if seats are still available
if ($reservation['available_seats'] <= 0) {
    // Payment failed - seats no longer available
    $conn->query("UPDATE reservations SET payment_status = 'Failed', status = 'Cancelled' 
                  WHERE pnr_number = '$pnr'");
    echo json_encode(['success' => false, 'message' => 'Seats no longer available. Reservation cancelled.']);
    exit;
}

// Update reservation to Confirmed with payment completed
$conn->query("UPDATE reservations SET status = 'Confirmed', payment_status = 'Completed' 
              WHERE pnr_number = '$pnr'");

// Decrement available seats now that payment is confirmed
$conn->query("UPDATE trains SET available_seats = available_seats - 1 
              WHERE train_id = " . $reservation['train_id']);

echo json_encode([
    'success' => true,
    'message' => 'Payment confirmed. Ticket is now booked.',
    'pnr' => $pnr,
    'status' => 'Confirmed'
]);

$conn->close();
?>
