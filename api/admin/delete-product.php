<?php
/**
 * API - Xóa sản phẩm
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = intval($_POST['id'] ?? 0);
    
    if ($productId <= 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
        exit;
    }
    
    $result = $adminController->deleteProduct($productId);
    
    if ($result['success']) {
        echo json_encode($result);
    } else {
        http_response_code(400);
        echo json_encode($result);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>
