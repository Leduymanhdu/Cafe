<?php
/**
 * API Cập nhật đánh giá sản phẩm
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

$reviewId = intval($_POST['review_id'] ?? 0);
$soSao = intval($_POST['so_sao'] ?? 0);
$tieuDe = trim($_POST['tieu_de'] ?? '');
$noiDung = trim($_POST['noi_dung'] ?? '');

// Validate
if ($reviewId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Đánh giá không hợp lệ']);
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
        echo json_encode(['success' => false, 'message' => 'Bạn không có quyền sửa đánh giá này']);
        exit;
    }
    
    // Update review
    $updateSql = "UPDATE danh_gia_san_pham 
                  SET so_sao = :star, tieu_de = :title, noi_dung = :content,
                      trang_thai = 'pending'
                  WHERE id = :rid";
    
    $result = $db->query($updateSql, [
        'star' => $soSao,
        'title' => $tieuDe,
        'content' => $noiDung,
        'rid' => $reviewId
    ]);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Cập nhật đánh giá thành công']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra, vui lòng thử lại']);
    }
    
} catch (Exception $e) {
    error_log('Update review error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()]);
}
