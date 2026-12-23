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

$pdo->exec("CREATE TABLE IF NOT EXISTS business_registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    account VARCHAR(50) NOT NULL,
    business_name VARCHAR(255) NOT NULL,
    business_type VARCHAR(50) NOT NULL,
    license_number VARCHAR(100) NOT NULL,
    representative VARCHAR(150) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(150) NULL,
    address VARCHAR(255) NOT NULL,
    province VARCHAR(50) NOT NULL,
    ocop_product VARCHAR(255) NOT NULL,
    ocop_rank VARCHAR(20) NOT NULL,
    ocop_cert_number VARCHAR(100) NOT NULL,
    license_image VARCHAR(255) NOT NULL,
    ocop_image VARCHAR(255) NOT NULL,
    id_image VARCHAR(255) NULL,
    place_images TEXT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'PENDING',
    reject_reason TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_account (account)
) CHARACTER SET utf8mb4");

function out($a){ echo json_encode($a, JSON_UNESCAPED_UNICODE); exit; }

function saveFiles($field){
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
        if ($err === UPLOAD_ERR_NO_FILE) continue;
        if ($err !== UPLOAD_ERR_OK) out(['status'=>'error','message'=>'Lỗi tải ảnh lên (ảnh quá lớn hoặc bị lỗi)']);
        if ($size > 3 * 1024 * 1024) out(['status'=>'error','message'=>'Mỗi ảnh tối đa 3MB']);
        $mime = $finfo->file($tmp);
        if (!isset($allowed[$mime])) out(['status'=>'error','message'=>'Chỉ chấp nhận ảnh JPG, PNG, WEBP']);
        $name = bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
        if (move_uploaded_file($tmp, $dir . $name)) $paths[] = 'uploads/' . $name;
    }
    return $paths;
}

$action = $_GET['action'] ?? '';
$body = json_decode(file_get_contents('php://input'), true) ?: [];

switch ($action) {

    /* Kiểm tra trạng thái đăng ký của 1 tài khoản NSX */
    case 'status':
        $acc = trim($_GET['account'] ?? '');
        if ($acc === '') out(['status'=>'error','message'=>'Thiếu tài khoản']);
        $st = $pdo->prepare("SELECT * FROM business_registrations WHERE account=? LIMIT 1");
        $st->execute([$acc]);
        $r = $st->fetch();
        out([
            'status'     => 'success',
            'reg_status' => $r ? $r['status'] : 'NONE',
            'reason'     => $r['reject_reason'] ?? '',
            'data'       => $r ?: null
        ]);

    /* NSX gửi hồ sơ đăng ký doanh nghiệp */
    case 'submit':
        $acc = trim($_POST['account'] ?? '');
        $chk = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username=? AND role='producer'");
        $chk->execute([$acc]);
        if ($acc === '' || !$chk->fetchColumn()) out(['status'=>'error','message'=>'Tài khoản không hợp lệ, vui lòng đăng nhập lại']);

        $old = $pdo->prepare("SELECT id, status FROM business_registrations WHERE account=?");
        $old->execute([$acc]);
        $oldRow = $old->fetch();
        if ($oldRow && $oldRow['status'] === 'PENDING')  out(['status'=>'error','message'=>'Hồ sơ của bạn đang chờ duyệt']);
        if ($oldRow && $oldRow['status'] === 'APPROVED') out(['status'=>'error','message'=>'Tài khoản đã được duyệt đăng ký doanh nghiệp']);

        $f = [];
        foreach (['business_name','business_type','license_number','representative','phone','email','address','province','ocop_product','ocop_rank','ocop_cert_number'] as $k) {
            $f[$k] = trim($_POST[$k] ?? '');
        }
        foreach (['business_name','business_type','license_number','representative','phone','address','province','ocop_product','ocop_rank','ocop_cert_number'] as $k) {
            if ($f[$k] === '') out(['status'=>'error','message'=>'Vui lòng điền đầy đủ các trường bắt buộc']);
        }
        if (!preg_match('/^[0-9+\s.\-]{9,15}$/', $f['phone'])) out(['status'=>'error','message'=>'Số điện thoại không hợp lệ']);
        if ($f['email'] !== '' && !filter_var($f['email'], FILTER_VALIDATE_EMAIL)) out(['status'=>'error','message'=>'Email không hợp lệ']);

        $lic = saveFiles('license_image');
        $ocp = saveFiles('ocop_image');
        $idc = saveFiles('id_image');
        $plc = saveFiles('place_images');
        if (!$lic) out(['status'=>'error','message'=>'Vui lòng tải ảnh giấy phép kinh doanh / giấy chứng nhận HTX']);
        if (!$ocp) out(['status'=>'error','message'=>'Vui lòng tải ảnh giấy chứng nhận sản phẩm OCOP']);
        if (count($plc) > 3) $plc = array_slice($plc, 0, 3);

        if ($oldRow) { // đã bị từ chối trước đó -> gửi lại
            $pdo->prepare("UPDATE business_registrations SET business_name=?, business_type=?, license_number=?, representative=?, phone=?, email=?, address=?, province=?, ocop_product=?, ocop_rank=?, ocop_cert_number=?, license_image=?, ocop_image=?, id_image=?, place_images=?, status='PENDING', reject_reason=NULL WHERE id=?")
                ->execute([$f['business_name'],$f['business_type'],$f['license_number'],$f['representative'],$f['phone'],$f['email'],$f['address'],$f['province'],$f['ocop_product'],$f['ocop_rank'],$f['ocop_cert_number'],$lic[0],$ocp[0],$idc[0] ?? null,implode(',', $plc),$oldRow['id']]);
        } else {
            $pdo->prepare("INSERT INTO business_registrations (account,business_name,business_type,license_number,representative,phone,email,address,province,ocop_product,ocop_rank,ocop_cert_number,license_image,ocop_image,id_image,place_images) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)")
                ->execute([$acc,$f['business_name'],$f['business_type'],$f['license_number'],$f['representative'],$f['phone'],$f['email'],$f['address'],$f['province'],$f['ocop_product'],$f['ocop_rank'],$f['ocop_cert_number'],$lic[0],$ocp[0],$idc[0] ?? null,implode(',', $plc)]);
        }
        out(['status'=>'success']);

    /* Admin: danh sách hồ sơ chờ duyệt */
    case 'list_pending':
        $rows = $pdo->query("SELECT * FROM business_registrations WHERE status='PENDING' ORDER BY created_at ASC")->fetchAll();
        out(['status'=>'success','data'=>$rows]);

    /* Admin: duyệt / từ chối */
    case 'decide':
        $id = (int)($body['id'] ?? 0);
        $decision = $body['decision'] ?? '';
        $reason = trim($body['reason'] ?? '');
        if (!$id || !in_array($decision, ['APPROVED','REJECTED'])) out(['status'=>'error','message'=>'Dữ liệu không hợp lệ']);
        if ($decision === 'REJECTED' && $reason === '') out(['status'=>'error','message'=>'Vui lòng nhập lý do từ chối']);
        $pdo->prepare("UPDATE business_registrations SET status=?, reject_reason=? WHERE id=?")
            ->execute([$decision, $decision === 'REJECTED' ? $reason : null, $id]);
        out(['status'=>'success']);

    default:
        out(['status'=>'error','message'=>'Action không hợp lệ']);
}
