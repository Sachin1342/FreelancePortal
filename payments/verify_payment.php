<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../api/config.php';
$body = json_decode(file_get_contents('php://input'), true);
if (!$body) { http_response_code(400); echo json_encode(['error'=>'invalid']); exit; }
$order_id = $body['razorpay_order_id'] ?? '';
$payment_id = $body['razorpay_payment_id'] ?? '';
$sig = $body['razorpay_signature'] ?? '';
$job_id = isset($body['job_id']) ? (int)$body['job_id'] : null;
$client_id = isset($body['client_id']) ? (int)$body['client_id'] : null;
$freelancer_id = isset($body['freelancer_id']) ? (int)$body['freelancer_id'] : null;
$amount = isset($body['amount']) ? (float)$body['amount'] : 0.0;
if (!$order_id || !$payment_id || !$sig) { http_response_code(400); echo json_encode(['error'=>'missing']); exit; }
$generated = hash_hmac('sha256', $order_id . '|' . $payment_id, $razorpay_key_secret);
if (!hash_equals($generated, $sig)) { http_response_code(400); echo json_encode(['error'=>'Invalid signature']); exit; }
$stmt = $conn->prepare("INSERT INTO payments (job_id, client_id, freelancer_id, gateway_order_id, gateway_payment_id, amount, status) VALUES (?, ?, ?, ?, ?, ?, 'captured')");
$stmt->bind_param('iiissd', $job_id, $client_id, $freelancer_id, $order_id, $payment_id, $amount);
$stmt->execute();
echo json_encode(array('success'=>true, 'payment_id'=>$conn->insert_id));
?>