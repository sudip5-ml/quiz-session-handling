<?php
session_start();  // ← MUST BE AT TOP
header('Content-Type: application/json');
require_once __DIR__ . '/config.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['username']) || !isset($data['password'])) {
    echo json_encode(["status" => "error", "message" => "Username and password required"]);
    exit;
}

$username = trim($data['username']);
$password = $data['password'];

$query = "SELECT user_id, username, password FROM user_info WHERE username = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "User not found"]);
    exit;
}

$user = $result->fetch_assoc();

// Check password (plain text since yours is "test123")
if ($password === $user['password']) {
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['username'] = $user['username'];
    
    echo json_encode([
        "status" => "success", 
        "message" => "Login successful",
        "user" => $user['username']
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "Invalid password"]);
}

$stmt->close();
$conn->close();
?>