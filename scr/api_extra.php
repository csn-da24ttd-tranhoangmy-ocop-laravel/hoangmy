<?php
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', 0);
set_exception_handler(function($e){
    echo json_encode(['status'=>'error','message'=>$e->getMessage()], JSON_UNESCAPED_UNICODE);
    exit;
});
$pdo = new PDO(
    'mysql:host=127.0.0.1;dbname=db_ocop;charset=utf8mb4',
    'root',
    '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);
  /* lấy chữ upload từ địa chỉ gửi lên hàng dưới */  
$action = $_GET['action'] ?? '';
  /* hàng trên để nhận lệnh*/
function out($a){ echo json_encode($a, JSON_UNESCAPED_UNICODE); exit; }

function saveImages($field){
    $dir = __DIR__ . '/uploads/';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    $paths = [];
    if (empty($_FILES[$field])) return $paths;
    $f = $_FILES[$field];
    $names = is_array($f['name']) ? $f['name'] : [$f['name']];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    for ($i = 0; $i < count($names); $i++) {
        $tmp  = is_array($f['tmp_name']) ? $f['tmp_name'][$i] : $f['tmp_name'];
        $err  = is_array($f['error'])    ? $f['error'][$i]    : $f['error'];
        $size = is_array($f['size'])     ? $f['size'][$i]     : $f['size'];
        if ($err !== UPLOAD_ERR_OK) continue;
        if ($size > 3 * 1024 * 1024) out(['status'=>'error','message'=>'Mỗi ảnh tối đa 3MB']);
        $mime = $finfo->file($tmp);
        if (!isset($allowed[$mime])) out(['status'=>'error','message'=>'Chỉ chấp nhận ảnh JPG, PNG, WEBP']);
        $name = bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
          /* lưu ảnh vào upload */
        if (move_uploaded_file($tmp, $dir . $name)) $paths[] = 'uploads/' . $name;
    }
    return $paths;
}

$body = json_decode(file_get_contents('php://input'), true) ?: [];

switch ($action) {
      /* khớp vs lệnh sẽ chạy phần xly ảnh */
    case 'upload':
          /* là hàm lưu ảnh */
        $files = saveImages('images');
        if (!$files) out(['status'=>'error','message'=>'Không có ảnh hợp lệ']);
        out(['status'=>'success','files'=>$files]);

    case 'reject':
        $id = $body['id'] ?? null;
        $reason = trim($body['reason'] ?? '');
        if (!$id || $reason === '') out(['status'=>'error','message'=>'Thiếu lý do từ chối']);
        $st = $pdo->prepare("UPDATE products SET status='REJECTED', reject_reason=? WHERE id=?");
        $st->execute([$reason, $id]);
          /* trả đường dẫn về */
        out(['status'=>'success']);

        case 'info':
        $reasons = [];
        foreach ($pdo->query("SELECT id, reject_reason FROM products WHERE reject_reason IS NOT NULL AND reject_reason<>''") as $r) {
            $reasons[$r['id']] = $r['reject_reason'];
        }
        $pending = $pdo->query("SELECT product_id FROM delete_requests WHERE status='PENDING'")->fetchAll(PDO::FETCH_COLUMN);
        $delRejected = [];
        foreach ($pdo->query("SELECT product_id, reject_reason FROM delete_requests WHERE status='REJECTED' ORDER BY id ASC") as $r) {
            $delRejected[$r['product_id']] = $r['reject_reason'] ?: 'Quản trị viên chưa ghi rõ lý do.';
        }
        out(['status'=>'success','reasons'=>$reasons,'pending_delete'=>$pending,'delete_rejected'=>$delRejected]);
 /* nhận lệnh xóa và lưu yêu cầu vào bảng */
  /* form yêu cầu xóa */
    case 'delete_request_add':
        $pid   = $_POST['product_id'] ?? '';
        $name  = trim($_POST['requester_name'] ?? '');
        $phone = trim($_POST['requester_phone'] ?? '');
        $email = trim($_POST['requester_email'] ?? '');
        $proof = trim($_POST['proof_info'] ?? '');
        $reason= trim($_POST['reason'] ?? '');
        if (!$pid || !$name || !$phone || !$proof || !$reason) out(['status'=>'error','message'=>'Vui lòng điền đủ thông tin bắt buộc']);
                                           /* tra id sản phẩm ròi xóa */
        $dup = $pdo->prepare("SELECT COUNT(*) FROM delete_requests WHERE product_id=? AND status='PENDING'");
        $dup->execute([$pid]); /* điền số id của yêu cầu xóa, k phải id sp */
        if ($dup->fetchColumn() > 0) out(['status'=>'error','message'=>'Sản phẩm này đã có yêu cầu xóa đang chờ xử lý']); /* lấy ra giá trị tìm được*/
               $imgs = saveImages('proof_image');
        if (count($imgs) > 5) out(['status'=>'error','message'=>'Tối đa 5 ảnh minh chứng']);
        $imgStr = $imgs ? implode(',', $imgs) : null;
        /* ghi thêm dòng vào delete_requests khi có yêu cầu xóa */
        $st = $pdo->prepare("INSERT INTO delete_requests (product_id, requester_name, requester_phone, requester_email, proof_info, reason, proof_image) VALUES (?,?,?,?,?,?,?)");
        $st->execute([$pid, $name, $phone, $email, $proof, $reason, $imgStr]);
        out(['status'=>'success']);
    case 'delete_request_list':
        $rows = $pdo->query("SELECT d.*, p.title AS product_title, p.producer AS product_producer
                           /* sau khi nhận lệnh và lưu vào bảng */
                             FROM delete_requests d LEFT JOIN products p ON p.id = d.product_id
                             WHERE d.status='PENDING' ORDER BY d.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
        out(['status'=>'success','data'=>$rows]);

        case 'delete_request_decide':
        $id = $body['id'] ?? null;
        $decision = $body['decision'] ?? '';
        $reason = trim($body['reason'] ?? '');
        if (!$id || !in_array($decision, ['APPROVED','REJECTED'])) out(['status'=>'error','message'=>'Dữ liệu không hợp lệ']);
        if ($decision === 'REJECTED' && $reason === '') out(['status'=>'error','message'=>'Vui lòng nhập lý do từ chối']);
        $pdo->beginTransaction();
        $st = $pdo->prepare("SELECT product_id FROM delete_requests WHERE id=?");
        $st->execute([$id]);
        $pid = $st->fetchColumn();
        $pdo->prepare("UPDATE delete_requests SET status=?, reject_reason=? WHERE id=?")
            ->execute([$decision, $decision === 'REJECTED' ? $reason : null, $id]);
        if ($decision === 'APPROVED' && $pid) {
                                                                   /* xóa cái id đó */
            $pdo->prepare("DELETE FROM products WHERE id=?")->execute([$pid]);
        }
        $pdo->commit();
        out(['status'=>'success']);

    default:
        out(['status'=>'error','message'=>'Action không hợp lệ']);
}
