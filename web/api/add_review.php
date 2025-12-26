<?php
session_start();
require_once('../libs/config.php');

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập để đánh giá']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$sanphamId = intval($_POST['sanpham_id'] ?? 0);
$soSao = intval($_POST['so_sao'] ?? 0);
$tieuDe = trim($_POST['tieu_de'] ?? '');
$noiDung = trim($_POST['noi_dung'] ?? '');

// Validation
if ($sanphamId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Sản phẩm không hợp lệ']);
    exit;
}

if ($soSao < 1 || $soSao > 5) {
    echo json_encode(['success' => false, 'message' => 'Đánh giá phải từ 1-5 sao']);
    exit;
}

if (empty($noiDung)) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng nhập nội dung đánh giá']);
    exit;
}

try {
    // Get user ID from session
    $userSql = "SELECT id FROM taikhoan WHERE tendangnhap = :username";
    $userStmt = $conn->prepare($userSql);
    if (!$userStmt) {
        echo json_encode(['success' => false, 'message' => 'Lỗi khi chuẩn bị truy vấn']);
        exit;
    }
    if ($userStmt->execute([':username' => $_SESSION['username']])) {
        $user = $userStmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $user = null;
    }
    
    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'Không tìm thấy thông tin người dùng']);
        exit;
    }
    
    $userId = $user['id'];
    
    // Check if review table exists, if not create it
    $checkTable = $conn->query("SHOW TABLES LIKE 'danh_gia_san_pham'");
    if ($checkTable !== false && $checkTable && $checkTable->rowCount() == 0) {
        // Create the review table
        $createTableSql = "CREATE TABLE `danh_gia_san_pham` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `sanpham_id` int(11) NOT NULL,
            `taikhoan_id` int(11) NOT NULL,
            `don_hang_id` int(11) DEFAULT NULL,
            `so_sao` int(11) NOT NULL,
            `tieu_de` varchar(255) DEFAULT NULL,
            `noi_dung` text,
            `trang_thai` enum('pending','approved','rejected') DEFAULT 'pending',
            `ngay_tao` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `sanpham_id` (`sanpham_id`),
            KEY `taikhoan_id` (`taikhoan_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        if ($conn) {
            $conn->exec($createTableSql);
        }
    }
    
    // Check if user already reviewed this product
    $checkSql = "SELECT id FROM danh_gia_san_pham WHERE sanpham_id = :sanpham_id AND taikhoan_id = :taikhoan_id";
    $checkStmt = $conn->prepare($checkSql);
    if (!$checkStmt) {
        echo json_encode(['success' => false, 'message' => 'Lỗi khi chuẩn bị truy vấn']);
        exit;
    }
    if ($checkStmt->execute([
        ':sanpham_id' => $sanphamId,
        ':taikhoan_id' => $userId
    ])) {
        if ($checkStmt->rowCount() > 0) {
            echo json_encode(['success' => false, 'message' => 'Bạn đã đánh giá sản phẩm này rồi']);
            exit;
        }
    }
    
    // Insert review
    $insertSql = "INSERT INTO danh_gia_san_pham (sanpham_id, taikhoan_id, so_sao, tieu_de, noi_dung, trang_thai, ngay_tao) 
                  VALUES (:sanpham_id, :taikhoan_id, :so_sao, :tieu_de, :noi_dung, 'approved', NOW())";
    $insertStmt = $conn->prepare($insertSql);
    if (!$insertStmt) {
        echo json_encode(['success' => false, 'message' => 'Lỗi khi chuẩn bị truy vấn']);
        exit;
    }
    $result = false;
    if ($insertStmt) {
        $result = $insertStmt->execute([
            ':sanpham_id' => $sanphamId,
            ':taikhoan_id' => $userId,
            ':so_sao' => $soSao,
            ':tieu_de' => $tieuDe,
            ':noi_dung' => $noiDung
        ]);
    }
    
    if ($result) {
        echo json_encode([
            'success' => true, 
            'message' => 'Cảm ơn bạn đã đánh giá! Đánh giá của bạn đã được ghi nhận.'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Lỗi khi lưu đánh giá']);
    }
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Lỗi database: ' . $e->getMessage()]);
}

if ($conn) {
    $conn = null;
}
?>
