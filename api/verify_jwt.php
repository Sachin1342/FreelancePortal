<?php
require_once __DIR__ . '/../vendor/jwt.php';
require_once __DIR__ . '/config.php';
$token = get_bearer_token();
if (!$token) { http_response_code(401); echo json_encode(['error'=>'Missing token']); exit; }
$decoded = jwt_decode_token($token, $jwt_secret);
if (!$decoded) { http_response_code(401); echo json_encode(['error'=>'Invalid or expired token']); exit; }
$currentUser = $decoded;
?>