<?php
header('Content-Type: application/json');
require_once __DIR__ . '/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error'=>'Method not allowed']); exit; }
require_once __DIR__ . '/verify_jwt.php';
if ($currentUser['role'] !== 'freelancer') { http_response_code(403); echo json_encode(['error'=>'Only freelancers can apply']); exit; }
$data = json_decode(file_get_contents('php://input'), true);
$job_id = (int)($data['job_id'] ?? 0);
if (!$job_id) { http_response_code(400); echo json_encode(['error'=>'job_id required']); exit; }
$stmt = $conn->prepare("SELECT id FROM applications WHERE job_id = ? AND freelancer_id = ? LIMIT 1");
$uid = (int)$currentUser['sub'];
$stmt->bind_param('ii', $job_id, $uid);
$stmt->execute();
if ($stmt->get_result()->fetch_assoc()) { http_response_code(400); echo json_encode(['error'=>'Already applied']); exit; }
$stmt = $conn->prepare("INSERT INTO applications (job_id, freelancer_id) VALUES (?, ?)");
$stmt->bind_param('ii', $job_id, $uid);
if ($stmt->execute()) echo json_encode(['success'=>true, 'application_id'=>$conn->insert_id]);
else { http_response_code(500); echo json_encode(['error'=>'DB failed']); }
?>