<?php
/**
 * API Kiểm tra và áp dụng voucher
 */

require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../../models/Voucher.php';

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

$code = trim($_POST['voucher_code'] ?? '');
$orderTotal = floatval($_POST['order_total'] ?? 0);

if (empty($code)) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng nhập mã giảm giá']);
    exit;
}

if ($orderTotal <= 0) {
    echo json_encode(['success' => false, 'message' => 'Tổng đơn hàng không hợp lệ']);
    exit;
}

try {
    $db = new Database();
    $voucher = new Voucher();
    
    // Get user ID
    $userSql = "SELECT id FROM taikhoan WHERE tendangnhap = :user";
    $userData = $db->fetchOne($userSql, ['user' => Session::getUser()]);
    
    if (!$userData) {
        echo json_encode(['success' => false, 'message' => 'Không tìm thấy thông tin người dùng']);
        exit;
    }
    
    $result = $voucher->applyVoucher($code, $orderTotal, $userData['id']);
    echo json_encode($result);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()]);
}
