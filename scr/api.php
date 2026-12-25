<?php
header('Content-Type: application/json; charset=utf-8');

// Kết nối trực tiếp MySQL Laragon tới database db_ocop
$conn = new mysqli('localhost', 'root', '', 'db_ocop');
if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Lỗi kết nối DB: ' . $conn->connect_error]);
    exit;
}
$conn->set_charset('utf8mb4');

$action = $_GET['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true);

function getProvinceId($conn, $provinceName) {
    $stmt = $conn->prepare("SELECT id FROM provinces WHERE name LIKE ? LIMIT 1");
    $like = '%' . trim($provinceName) . '%';
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        return (int)$row['id'];
    }
    return 1;
}

function normalizeRank($rank) {
    $r = mb_strtolower(trim($rank), 'UTF-8');
    if (strpos($r, '5') !== false) return '5 sao';
    if (strpos($r, '4') !== false) return '4 sao';
    return '3 sao';
}

// 1. Lấy danh sách sản phẩm
if ($action === 'list') {
 $sql = "SELECT p.*, prov.name AS province,
        (SELECT b.phone FROM business_registrations b WHERE b.account = p.owner COLLATE utf8mb4_unicode_ci AND b.status = 'APPROVED' LIMIT 1) AS owner_phone,
        (SELECT b.representative FROM business_registrations b WHERE b.account = p.owner COLLATE utf8mb4_unicode_ci AND b.status = 'APPROVED' LIMIT 1) AS owner_rep
        FROM products p
        LEFT JOIN provinces prov ON p.province_id = prov.id
        ORDER BY p.id ASC";
    $result = $conn->query($sql);
    $items = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $imgList = !empty($row['image_url']) ? explode(',', $row['image_url']) : ["https://placehold.co/600x400/10b981/ffffff?text=OCOP+VN"];
            $items[] = [
                'id'       => (int)$row['id'],
                'title'    => $row['title'],
                'province' => $row['province'] ?? 'Vĩnh Long',
                'rank'     => $row['rank_stars'],
                'producer' => $row['producer'],
                'location' => $row['location'],
                'img'      => $imgList,
                'desc'     => $row['description'],
                'price'    => $row['price'],
                'spec'     => $row['spec'],
                'status'   => $row['status'],
                'owner'    => $row['owner'] ?? '',
                'phone'    => $row['owner_phone'] ?? '',
                'representative' => $row['owner_rep'] ?? ''
            ];
        }
    }
    echo json_encode(['status' => 'success', 'data' => $items], JSON_UNESCAPED_UNICODE);
    exit;
}

// 2. Thêm sản phẩm mới
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $provinceId = getProvinceId($conn, $input['province'] ?? 'Vĩnh Long');
    $title      = $input['title'] ?? '';
    $rankStars  = normalizeRank($input['rank'] ?? '3 sao');
    $producer   = $input['producer'] ?? '';
    $location   = $input['location'] ?? '';
    $imgUrl     = is_array($input['img'] ?? null) ? implode(',', $input['img']) : ($input['img'] ?? '');
    $desc       = $input['desc'] ?? '';
    $price      = $input['price'] ?? 'Liên hệ';
    $spec       = $input['spec'] ?? 'Theo tiêu chuẩn OCOP';
      $status     = strtoupper($input['status'] ?? 'PENDING');
    $owner      = trim($input['owner'] ?? '');
                          /* lấy thông tin */
    $stmt = $conn->prepare("INSERT INTO products (province_id, title, rank_stars, producer, location, image_url, description, price, spec, status, owner) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssssssss", $provinceId, $title, $rankStars, $producer, $location, $imgUrl, $desc, $price, $spec, $status, $owner);
 /* nhận nhiệm vụ ghi thêm 1 sp mới trong bảng products */
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'id' => $conn->insert_id]);
    } else {
        echo json_encode(['status' => 'error', 'message' => $stmt->error]);
    }
    exit;
}

// 3. Duyệt hoặc từ chối sản phẩm
if ($action === 'status' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id     = (int)($input['id'] ?? 0);
    $status = strtoupper($input['status'] ?? 'APPROVED');
    $stmt   = $conn->prepare("UPDATE products SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    echo json_encode(['status' => 'success']);
    exit;
}

// 4. Nạp 45 sản phẩm mẫu ban đầu từ defaultOcopData
if ($action === 'seed' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $check = $conn->query("SELECT COUNT(*) AS total FROM products");
    $count = $check->fetch_assoc()['total'] ?? 0;

    if ($count == 0 && !empty($input['items'])) {
                $stmt = $conn->prepare("INSERT INTO products (province_id, title, rank_stars, producer, location, image_url, description, price, spec, status, owner) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'nsx')");
        foreach ($input['items'] as $item) {
            $provinceId = getProvinceId($conn, $item['province'] ?? 'Vĩnh Long');
            $title      = $item['title'] ?? '';
            $rankStars  = normalizeRank($item['rank'] ?? '3 sao');
            $producer   = $item['producer'] ?? '';
            $location   = $item['location'] ?? '';
            $imgUrl     = is_array($item['img'] ?? null) ? implode(',', $item['img']) : ($item['img'] ?? '');
            $desc       = $item['desc'] ?? '';
            $price      = $item['price'] ?? 'Liên hệ';
            $spec       = $item['spec'] ?? 'Theo tiêu chuẩn OCOP';
            $status     = 'APPROVED';

            $stmt->bind_param("isssssssss", $provinceId, $title, $rankStars, $producer, $location, $imgUrl, $desc, $price, $spec, $status);
            $stmt->execute();
        }
    }
    echo json_encode(['status' => 'success']);
    exit;
}