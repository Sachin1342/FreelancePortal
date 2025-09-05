<?php
header('Content-Type: application/json');
require_once __DIR__ . '/config.php';
$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'GET') {
    $mine = isset($_GET['mine']) ? (int)$_GET['mine'] : 0;
    if ($mine) {
        require_once __DIR__ . '/verify_jwt.php';
        if ($currentUser['role'] !== 'client') { http_response_code(403); echo json_encode(['error'=>'Only clients']); exit; }
        $uid = (int)$currentUser['sub'];
        $stmt = $conn->prepare("SELECT j.*, u.name as client_name FROM jobs j JOIN users u ON j.client_id = u.id WHERE client_id = ? ORDER BY j.created_at DESC");
        $stmt->bind_param('i', $uid);
    } else {
        $stmt = $conn->prepare("SELECT j.*, u.name as client_name FROM jobs j JOIN users u ON j.client_id = u.id ORDER BY j.created_at DESC");
    }
    $stmt->execute();
    $res = $stmt->get_result();
    $arr = array();
    while ($r = $res->fetch_assoc()) $arr[] = $r;
    echo json_encode(array('jobs'=>$arr));
    exit;
}
if ($method === 'POST') {
    require_once __DIR__ . '/verify_jwt.php';
    if ($currentUser['role'] !== 'client') { http_response_code(403); echo json_encode(['error'=>'Only clients can post']); exit; }
    $data = json_decode(file_get_contents('php://input'), true);
    $title = trim($data['title'] ?? '');
    $description = trim($data['description'] ?? '');
    if (!$title) { http_response_code(400); echo json_encode(['error'=>'Title required']); exit; }
    $client_id = (int)$currentUser['sub'];
    $stmt = $conn->prepare("INSERT INTO jobs (client_id, title, description) VALUES (?, ?, ?)");
    $stmt->bind_param('iss', $client_id, $title, $description);
    if ($stmt->execute()) echo json_encode(array('success'=>true, 'job_id'=>$conn->insert_id));
    else { http_response_code(500); echo json_encode(['error'=>'DB insert failed']); }
    exit;
}
http_response_code(405);
echo json_encode(['error'=>'Method not allowed']);
?>