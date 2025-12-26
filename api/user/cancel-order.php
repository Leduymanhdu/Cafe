<?php
/**
 * API Hủy Đơn Hàng - User
 * Chỉ cho phép hủy đơn hàng ở trạng thái "Chờ duyệt"
 */

require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../core/Database.php';

header('Content-Type: application/json');

// Kiểm tra đăng nhập
if (!Session::isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
    exit();
}

// Kiểm tra method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

// Lấy order ID
$orderId = intval($_POST['order_id'] ?? 0);

if (!$orderId) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Mã đơn hàng không hợp lệ']);
    exit();
}

try {
    $db = new Database();
    
    // Lấy thông tin user hiện tại
    $userSql = "SELECT id FROM taikhoan WHERE tendangnhap = :user";
    $user = $db->fetchOne($userSql, ['user' => Session::getUser()]);
    
    if (!$user) {
        throw new Exception('Không tìm thấy thông tin người dùng');
    }
    
    $userId = $user['id'];
    
    // Kiểm tra đơn hàng có thuộc về user này không và trạng thái
    $checkSql = "SELECT dh.iddh, dh.trangthai 
                 FROM don_hang dh
                 JOIN khach_hang kh ON dh.idkh = kh.idkh
                 WHERE dh.iddh = :order_id AND kh.taikhoan_id = :user_id";
    
    $order = $db->fetchOne($checkSql, [
        'order_id' => $orderId,
        'user_id' => $userId
    ]);
    
    if (!$order) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Không tìm thấy đơn hàng hoặc bạn không có quyền hủy']);
        exit();
    }
    
    // Chỉ cho phép hủy đơn hàng ở trạng thái "Chờ xác nhận"
    if ($order['trangthai'] !== 'Chờ xác nhận') {
        http_response_code(400);
        echo json_encode([
            'success' => false, 
            'message' => 'Chỉ có thể hủy đơn hàng đang ở trạng thái "Chờ xác nhận". Đơn hàng này đang ở trạng thái: ' . $order['trangthai']
        ]);
        exit();
    }
    
    // Cập nhật trạng thái đơn hàng thành "Đã hủy"
    $updateSql = "UPDATE don_hang SET trangthai = 'Đã hủy', updated_at = NOW() WHERE iddh = :order_id";
    $result = $db->query($updateSql, ['order_id' => $orderId]);
    
    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'Đã hủy đơn hàng #' . $orderId . ' thành công'
        ]);
    } else {
        throw new Exception('Không thể hủy đơn hàng. Vui lòng thử lại');
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi: ' . $e->getMessage()
    ]);
}
?>
