<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once 'auth.php';

$conn = getConnection();
ensureUsersTableExists($conn);

$user = getLoggedInUser();

echo json_encode([
    'success' => true,
    'logged_in' => isLoggedIn(),
    'user' => $user
]);
$conn->close();
