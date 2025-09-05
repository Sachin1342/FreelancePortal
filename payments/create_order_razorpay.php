<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../api/config.php';
$body = json_decode(file_get_contents('php://input'), true);
$amount = isset($body['amount']) ? (int)$body['amount'] : 0;
if (!$amount) { http_response_code(400); echo json_encode(['error'=>'amount required']); exit; }
$amount_paisa = $amount * 100;
$payload = json_encode(array('amount'=>$amount_paisa, 'currency'=>'INR', 'payment_capture'=>1));
$ch = curl_init('https://api.razorpay.com/v1/orders');
curl_setopt($ch, CURLOPT_USERPWD, $razorpay_key_id . ':' . $razorpay_key_secret);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
$res = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);
if ($err) { http_response_code(500); echo json_encode(array('error'=>'curl error','msg'=>$err)); exit; }
$data = json_decode($res, true);
if (!$data) { http_response_code(500); echo json_encode(['error'=>'Invalid response']); exit; }
// include key id so client can open checkout
$data['key_id'] = $razorpay_key_id;
echo json_encode($data);
?>