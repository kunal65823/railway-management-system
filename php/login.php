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

$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

$email = $conn->real_escape_string($email);

if (!$email || !$password) {
    echo json_encode(['success' => false, 'message' => 'Email and password are required.']);
    exit;
}

$userResult = $conn->query("SELECT user_id, name, email, password_hash FROM users WHERE email = '$email'");
if (!$userResult || $userResult->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid login credentials.']);
    exit;
}

$user = $userResult->fetch_assoc();
if (!password_verify($password, $user['password_hash'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid login credentials.']);
    exit;
}

signInUser($user);

echo json_encode(['success' => true, 'message' => 'Login successful.', 'user' => getLoggedInUser()]);
$conn->close();
