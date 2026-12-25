<?php
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', 0);
set_exception_handler(function($e){
    echo json_encode(['status'=>'error','message'=>$e->getMessage()], JSON_UNESCAPED_UNICODE);
    exit;
});

$pdo = new PDO(
    'mysql:host=127.0.0.1;dbname=db_ocop;charset=utf8mb4',
    'root', '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);

$body = json_decode(file_get_contents('php://input'), true) ?: [];
$u = trim($body['username'] ?? '');
$p = (string)($body['password'] ?? '');

if ($u === '' || $p === '') {
    echo json_encode(['status'=>'error','message'=>'Vui lòng nhập tài khoản và mật khẩu'], JSON_UNESCAPED_UNICODE);
    exit;
}

$st = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
$st->execute([$u]);
$row = $st->fetch();

if (!$row || !hash_equals($row['password'], hash('sha256', $row['username'] . ':' . $p))) {
    echo json_encode(['status'=>'error','message'=>'Sai tên tài khoản hoặc mật khẩu!'], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode([
    'status' => 'success',
    'user'   => [
        'username' => $row['username'],
       'name'     => $row['fullname'] ?? $row['username'],
        'role'     => $row['role']
    ]
], JSON_UNESCAPED_UNICODE);