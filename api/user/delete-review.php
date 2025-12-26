<?php
/**
 * API Xóa đánh giá sản phẩm
 */

require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../core/Database.php';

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

$input = json_decode(file_get_contents('php://input'), true);
$reviewId = intval($input['review_id'] ?? 0);

// Validate
if ($reviewId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Đánh giá không hợp lệ']);
    exit;
}

try {
    $db = new Database();
    
    // Get user ID
    $userSql = "SELECT id FROM taikhoan WHERE tendangnhap = :user";
    $userData = $db->fetchOne($userSql, ['user' => Session::getUser()]);
    
    if (!$userData || !isset($userData['id'])) {
        echo json_encode(['success' => false, 'message' => 'Không tìm thấy thông tin người dùng']);
        exit;
    }
    
    // Kiểm tra review có thuộc về user không
    $checkSql = "SELECT id FROM danh_gia_san_pham WHERE id = :rid AND user_id = :uid";
    $review = $db->fetchOne($checkSql, ['rid' => $reviewId, 'uid' => $userData['id']]);
    
    if (!$review) {
        echo json_encode(['success' => false, 'message' => 'Bạn không có quyền xóa đánh giá này']);
        exit;
    }
    
    // Delete review
    $deleteSql = "DELETE FROM danh_gia_san_pham WHERE id = :rid";
    $result = $db->query($deleteSql, ['rid' => $reviewId]);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Xóa đánh giá thành công']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra, vui lòng thử lại']);
    }
    
} catch (Exception $e) {
    error_log('Delete review error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()]);
}
