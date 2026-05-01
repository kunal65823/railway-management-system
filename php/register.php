<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
require_once 'auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Only POST allowed.']);
    exit;
}

$conn = getConnection();
ensureUsersTableExists($conn);

$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

$name = $conn->real_escape_string($name);
$email = $conn->real_escape_string($email);

if (!$name || !$email || !$password) {
    echo json_encode(['success' => false, 'message' => 'Name, email, and password are required.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}

$existing = $conn->query("SELECT user_id FROM users WHERE email = '$email'");
if ($existing && $existing->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Email is already registered.']);
    exit;
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);
$insert = $conn->query("INSERT INTO users (name, email, password_hash) VALUES ('$name', '$email', '$password_hash')");
if (!$insert) {
    echo json_encode(['success' => false, 'message' => 'Registration failed. Please try again.']);
    exit;
}

$user_id = $conn->insert_id;
signInUser(['user_id' => $user_id, 'name' => $name, 'email' => $email]);

echo json_encode(['success' => true, 'message' => 'Registration successful. You are now logged in.', 'user' => getLoggedInUser()]);
$conn->close();
