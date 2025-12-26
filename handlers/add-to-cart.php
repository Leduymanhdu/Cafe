<?php
/**
 * Add to Cart Handler
 * POST request để thêm sản phẩm vào giỏ hàng
 * Sau khi thêm xong, redirect về trang đó
 */

require_once __DIR__ . '/../core/Config.php';
require_once __DIR__ . '/../core/Session.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../includes/helpers.php';

// Chỉ accept POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

$db = new Database();

// Chặn tài khoản admin mua hàng
if (Session::isLoggedIn() && isset($_SESSION['user']) && is_array($_SESSION['user']) && ($_SESSION['user']['loaithanhvien'] ?? 0) == 1) {
    $_SESSION['error'] = 'Tài khoản admin không thể mua hàng. Vui lòng sử dụng tài khoản khách để mua.';
    header('Location: ' . (APP_URL . '/views/admin/dashboard.php'));
    exit;
}

// Lấy dữ liệu từ POST
$productId = intval($_POST['product_id'] ?? 0);
$quantity = intval($_POST['quantity'] ?? 1);

// Build referer URL properly
$referer = $_POST['referer'] ?? '';
if (!empty($referer)) {
    // Extract product-detail.php from /views/pages/product-detail.php
    $referer = str_replace('/views/pages/', '/', $referer);
} else {
    $referer = $_SERVER['HTTP_REFERER'] ?? APP_URL . '/products.php';
}

// Validate
if ($productId <= 0 || $quantity <= 0) {
    $_SESSION['error'] = 'Sản phẩm không hợp lệ';
    header('Location: ' . $referer);
    exit;
}

// Check xem sản phẩm có tồn tại không
$sql = "SELECT masp, tensp, dongiamoi, soluong FROM sanpham1 WHERE masp = :id AND enable = 1";
$product = $db->fetchOne($sql, ['id' => $productId]);

if (!$product) {
    $_SESSION['error'] = 'Sản phẩm không tồn tại hoặc không khả dụng';
    header('Location: ' . $referer);
    exit;
}

// Check số lượng tồn kho
if ($quantity > $product['soluong']) {
    $_SESSION['error'] = 'Số lượng không đủ. Chỉ có ' . $product['soluong'] . ' sản phẩm trong kho.';
    header('Location: ' . $referer);
    exit;
}

// Khởi tạo cart nếu chưa có
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Kiểm tra sản phẩm đã có trong giỏ chưa
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['masp'] == $productId) {
        // Sản phẩm đã có, tăng số lượng
        $newQty = $item['soluong'] + $quantity;
        if ($newQty > $product['soluong']) {
            $_SESSION['error'] = 'Số lượng vượt quá tồn kho';
            header('Location: ' . $referer);
            exit;
        }
        $item['soluong'] = $newQty;
        $found = true;
        break;
    }
}

// Nếu chưa có, thêm sản phẩm mới
if (!$found) {
    $_SESSION['cart'][] = [
        'masp' => $productId,
        'tensp' => $product['tensp'],
        'dongiamoi' => $product['dongiamoi'],
        'soluong' => $quantity,
        'img' => null // Sẽ lấy khi hiển thị
    ];
}

$_SESSION['success'] = 'Thêm sản phẩm vào giỏ hàng thành công!';

// Redirect về trang cũ
header('Location: ' . $referer);
exit;
?>
