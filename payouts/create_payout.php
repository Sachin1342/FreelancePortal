<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../api/config.php';
require_once __DIR__ . '/../vendor/jwt.php';
$token = null;
if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
    if (preg_match('/Bearer\s(\S+)/', $_SERVER['HTTP_AUTHORIZATION'], $m)) $token = $m[1];
}
if (!$token) { http_response_code(401); echo json_encode(['error'=>'Missing token']); exit; }
$decoded = jwt_decode_token($token, $jwt_secret);
if (!$decoded) { http_response_code(401); echo json_encode(['error'=>'Invalid token']); exit; }
if ($decoded['role'] !== 'freelancer') { http_response_code(403); echo json_encode(['error'=>'Only freelancers can request payouts']); exit; }
$body = json_decode(file_get_contents('php://input'), true);
$amount = isset($body['amount']) ? (float)$body['amount'] : 0;
if ($amount <= 0) { http_response_code(400); echo json_encode(['error'=>'Invalid amount']); exit; }
$freelancer_id = (int)$decoded['sub'];
$stmt = $conn->prepare("INSERT INTO payouts (freelancer_id, amount, status) VALUES (?, ?, 'pending')");
$stmt->bind_param('id', $freelancer_id, $amount);
if ($stmt->execute()) echo json_encode(['success'=>true, 'payout_id' => $conn->insert_id]);
else { http_response_code(500); echo json_encode(['error'=>'DB error']); }
?>