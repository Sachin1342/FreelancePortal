<?php
header('Content-Type: application/json');
require_once __DIR__ . '/config.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) { echo json_encode(['error'=>'Invalid request']); exit; }
$name = trim($input['name'] ?? '');
$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';
$role = $input['role'] ?? 'freelancer';
if (!$name || !$email || !$password) { http_response_code(400); echo json_encode(['error'=>'Missing fields']); exit; }

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
if (!$stmt) { http_response_code(500); echo json_encode(['error'=>'DB prepare failed']); exit; }
$stmt->bind_param('ssss', $name, $email, $hash, $role);
if ($stmt->execute()) {
    echo json_encode(['success'=>true, 'message'=>'Registered']);
} else {
    http_response_code(400);
    echo json_encode(['error'=>'Could not register. Email might exist.']);
}
?>