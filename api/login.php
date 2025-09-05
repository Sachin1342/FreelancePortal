<?php
header('Content-Type: application/json');
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../vendor/jwt.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) { echo json_encode(['error'=>'Invalid request']); exit; }
$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';
if (!$email || !$password) { http_response_code(400); echo json_encode(['error'=>'Missing email or password']); exit; }

$stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param('s', $email);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();
if (!$user) { http_response_code(401); echo json_encode(['error'=>'Invalid credentials']); exit; }

$stored = $user['password'];
$ok = false;
if (substr($stored,0,4) === '$2y$' || substr($stored,0,4) === '$2a$') {
    if (password_verify($password, $stored)) $ok = true;
} else {
    if (hash('sha256',$password) === $stored) $ok = true;
}

if (!$ok) { http_response_code(401); echo json_encode(['error'=>'Invalid credentials']); exit; }

$payload = array(
    'iss' => 'localhost',
    'iat' => time(),
    'nbf' => time(),
    'exp' => time() + 60*60*24,
    'sub' => (int)$user['id'],
    'name' => $user['name'],
    'role' => $user['role']
);
$token = jwt_encode($payload, $jwt_secret);
echo json_encode(array('token'=>$token, 'user'=>array('id'=>$user['id'],'name'=>$user['name'],'role'=>$user['role'])));
?>