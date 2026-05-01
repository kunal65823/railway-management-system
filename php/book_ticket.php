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

// Validate all fields are present
if (!$full_name || !$age || !$gender || !$phone || !$email || !$train_id || !$journey_date) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit;
}

// Validate phone: exactly 10 digits
if (!preg_match('/^\d{10}$/', $phone)) {
    echo json_encode(['success' => false, 'message' => 'Mobile number must be exactly 10 digits.']);
    exit;
}

// Validate journey date: must be current or future date
$today = date('Y-m-d');
if ($journey_date < $today) {
    echo json_encode(['success' => false, 'message' => 'Journey date must be today or in the future.']);
    exit;
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
    exit;
}

// Validate age
if ($age < 1 || $age > 120) {
    echo json_encode(['success' => false, 'message' => 'Age must be between 1 and 120 years.']);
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

// Insert reservation in PENDING status (not yet confirmed)
// Seats are NOT decremented until payment is successful
$conn->query("INSERT INTO reservations (pnr_number, train_id, passenger_id, journey_date, seat_number, seat_class, total_fare, status, payment_status)
              VALUES ('$pnr', $train_id, $passenger_id, '$journey_date', '$seat_number', '$seat_class', $total_fare, 'Pending', 'Pending')");

echo json_encode([
    'success'      => true,
    'message'      => 'Booking initiated. Proceed to payment to confirm.',
    'pnr'          => $pnr,
    'reservation_id' => $conn->insert_id,
    'seat_number'  => $seat_number,
    'total_fare'   => $total_fare,
    'train_name'   => $train['train_name'],
    'train_number' => $train['train_number'],
    'source'       => $train['source'],
    'destination'  => $train['destination'],
    'full_name'    => $full_name,
    'journey_date' => $journey_date,
    'seat_class'   => $seat_class,
]);

$conn->close();
?>
