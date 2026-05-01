<?php
// book_ticket.php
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

// Sanitize inputs
$full_name    = $conn->real_escape_string(trim($_POST['full_name']));
$age          = (int)$_POST['age'];
$gender       = $conn->real_escape_string($_POST['gender']);
$phone        = $conn->real_escape_string(trim($_POST['phone']));
$email        = $conn->real_escape_string(trim($_POST['email']));
$train_id     = (int)$_POST['train_id'];
$journey_date = $conn->real_escape_string($_POST['journey_date']);
$seat_class   = $conn->real_escape_string($_POST['seat_class']);

// Validate
if (!$full_name || !$age || !$gender || !$phone || !$email || !$train_id || !$journey_date) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit;
}

// Check train & available seats
$train_result = $conn->query("SELECT * FROM trains WHERE train_id = $train_id AND available_seats > 0");
if (!$train_result || $train_result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Train not found or no seats available.']);
    exit;
}
$train = $train_result->fetch_assoc();

// Calculate fare (multipliers by class)
$class_multiplier = ['General' => 1.0, 'Sleeper' => 1.3, '3AC' => 1.8, '2AC' => 2.5, '1AC' => 3.5];
$multiplier  = $class_multiplier[$seat_class] ?? 1.0;
$total_fare  = round($train['fare'] * $multiplier, 2);

// Generate PNR
$pnr = 'PNR' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 9));

// Assign seat number
$seat_number = strtoupper(substr($seat_class, 0, 1)) . rand(1, $train['total_seats']);

// Insert passenger
$conn->query("INSERT INTO passengers (full_name, age, gender, phone, email) 
              VALUES ('$full_name', $age, '$gender', '$phone', '$email')");
$passenger_id = $conn->insert_id;

// Insert reservation
$conn->query("INSERT INTO reservations (pnr_number, train_id, passenger_id, journey_date, seat_number, seat_class, total_fare)
              VALUES ('$pnr', $train_id, $passenger_id, '$journey_date', '$seat_number', '$seat_class', $total_fare)");

// Decrement seats
$conn->query("UPDATE trains SET available_seats = available_seats - 1 WHERE train_id = $train_id");

echo json_encode([
    'success'      => true,
    'message'      => 'Ticket booked successfully!',
    'pnr'          => $pnr,
    'seat_number'  => $seat_number,
    'total_fare'   => $total_fare,
    'train_name'   => $train['train_name'],
    'train_number' => $train['train_number'],
    'source'       => $train['source'],
    'destination'  => $train['destination'],
]);

$conn->close();
?>
