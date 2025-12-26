<?php
/**
 * API Thêm đánh giá sản phẩm
 */

require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../../models/Review.php';

header('Content-Type: application/json');

if (!Session::isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$sanphamId = intval($_POST['sanpham_id'] ?? 0);
$soSao = intval($_POST['so_sao'] ?? 0);
$tieuDe = trim($_POST['tieu_de'] ?? '');
$noiDung = trim($_POST['noi_dung'] ?? '');

// Validate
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
    $db = new Database();
    $review = new Review();
    
    // Get user ID
    $userSql = "SELECT id FROM taikhoan WHERE tendangnhap = :user";
    $userData = $db->fetchOne($userSql, ['user' => Session::getUser()]);
    
    if (!$userData) {
        echo json_encode(['success' => false, 'message' => 'Không tìm thấy thông tin người dùng']);
        exit;
    }
    
    $userId = $userData['id'];
    
    // TESTING MODE: Tạm thời tắt kiểm tra đã mua hàng
    // Sau khi test xong có thể bật lại bằng cách uncomment các dòng dưới
    /*
    $canReview = $review->canUserReview($sanphamId, $userId);
    
    if (!$canReview) {
        // Kiểm tra xem đã đánh giá chưa
        $checkSql = "SELECT id FROM danh_gia_san_pham WHERE sanpham_id = :pid AND user_id = :uid";
        $existing = $db->fetchOne($checkSql, ['pid' => $sanphamId, 'uid' => $userId]);
        
        if ($existing) {
            echo json_encode(['success' => false, 'message' => 'Bạn đã đánh giá sản phẩm này rồi']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Bạn cần mua sản phẩm này để có thể đánh giá']);
        }
        exit;
    }
    */
    
    // Chỉ kiểm tra xem đã đánh giá chưa
    $checkSql = "SELECT id FROM danh_gia_san_pham WHERE sanpham_id = :pid AND user_id = :uid";
    $existing = $db->fetchOne($checkSql, ['pid' => $sanphamId, 'uid' => $userId]);
    
    if ($existing) {
        echo json_encode(['success' => false, 'message' => 'Bạn đã đánh giá sản phẩm này rồi']);
        exit;
    }
    
    $result = $review->addReview($sanphamId, $userId, $soSao, $tieuDe, $noiDung);
    echo json_encode($result);
    
} catch (Exception $e) {
    error_log('Review error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()]);
}
