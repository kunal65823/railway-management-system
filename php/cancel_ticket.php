<?php
// cancel_ticket.php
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
$action = isset($_POST['action']) ? $conn->real_escape_string($_POST['action']) : 'validate';

if (empty($pnr)) {
    echo json_encode(['success' => false, 'message' => 'PNR is required.']);
    exit;
}

// STEP 1: VALIDATE - Fetch ticket details for user confirmation
if ($action === 'validate') {
    // Check reservation exists and is not already cancelled
    $res = $conn->query("SELECT r.*, t.train_name, t.train_number, t.source, t.destination, p.full_name, p.phone, p.email 
                         FROM reservations r
                         JOIN trains t ON r.train_id = t.train_id
                         JOIN passengers p ON r.passenger_id = p.passenger_id
                         WHERE r.pnr_number = '$pnr'");
    
    if (!$res || $res->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Reservation not found.']);
        exit;
    }
    
    $reservation = $res->fetch_assoc();
    
    // Check if already cancelled
    if ($reservation['status'] === 'Cancelled') {
        echo json_encode(['success' => false, 'message' => 'Ticket is already cancelled.']);
        exit;
    }
    
    // Check if booking is still pending (not confirmed yet)
    if ($reservation['status'] === 'Pending' || $reservation['payment_status'] === 'Pending') {
        echo json_encode(['success' => false, 'message' => 'Cannot cancel pending bookings. Please complete payment first.']);
        exit;
    }
    
    // Return ticket details for confirmation
    echo json_encode([
        'success' => true,
        'action' => 'validate',
        'message' => 'Ticket details retrieved. Please confirm cancellation.',
        'ticket' => [
            'pnr' => $reservation['pnr_number'],
            'train_name' => $reservation['train_name'],
            'train_number' => $reservation['train_number'],
            'source' => $reservation['source'],
            'destination' => $reservation['destination'],
            'journey_date' => $reservation['journey_date'],
            'seat_number' => $reservation['seat_number'],
            'seat_class' => $reservation['seat_class'],
            'total_fare' => $reservation['total_fare'],
            'passenger_name' => $reservation['full_name'],
            'status' => $reservation['status'],
            'booking_date' => $reservation['booking_date']
        ]
    ]);
    exit;
}

// STEP 2: CONFIRM - Process actual cancellation
if ($action === 'confirm') {
    // Verify ticket still exists and is cancellable
    $res = $conn->query("SELECT * FROM reservations WHERE pnr_number = '$pnr' AND status != 'Cancelled'");
    
    if (!$res || $res->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Reservation cannot be cancelled or already cancelled.']);
        exit;
    }
    
    $reservation = $res->fetch_assoc();
    $train_id = $reservation['train_id'];
    
    // Check if payment was completed before cancelling
    if ($reservation['status'] === 'Pending' || $reservation['payment_status'] === 'Pending') {
        echo json_encode(['success' => false, 'message' => 'Cannot cancel pending bookings.']);
        exit;
    }
    
    // Update status to Cancelled
    $conn->query("UPDATE reservations SET status = 'Cancelled' WHERE pnr_number = '$pnr'");
    
    // Restore seat count only if payment was completed
    if ($reservation['payment_status'] === 'Completed') {
        $conn->query("UPDATE trains SET available_seats = available_seats + 1 WHERE train_id = $train_id");
    }
    
    echo json_encode([
        'success' => true,
        'action' => 'confirm',
        'message' => "Ticket with PNR $pnr has been cancelled successfully. Your seat has been released and can now be booked by other passengers.",
        'pnr' => $pnr,
        'refund_eligible' => true
    ]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid action.']);
$conn->close();
?>

