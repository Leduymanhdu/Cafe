<?php
/**
 * API - Lấy chi tiết đơn hàng
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../controllers/AdminController.php';

// Check admin role
if (!isset($_SESSION['user']) || $_SESSION['user']['loaithanhvien'] != 1) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$adminController = new AdminController();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $orderId = intval($_GET['id'] ?? 0);
    if ($orderId <= 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid order ID']);
        exit;
    }

    $detail = $adminController->getOrderDetail($orderId);
    if ($detail) {
        echo json_encode(['success' => true, 'data' => $detail]);
    } else {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Order not found']);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>