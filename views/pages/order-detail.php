<?php
require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../core/Database.php';

// Require login
requireLogin();

// Validate order id
$orderId = intval($_GET['id'] ?? 0);
if ($orderId <= 0) {
    $_SESSION['error'] = 'Đơn hàng không hợp lệ';
    header('Location: ' . APP_URL . '/orders.php');
    exit;
}

$db = new Database();

// Get current user id
$userRow = $db->fetchOne('SELECT id FROM taikhoan WHERE tendangnhap = :user', ['user' => Session::getUser()]);
$userId = $userRow ? (int)$userRow['id'] : 0;
if ($userId <= 0) {
    $_SESSION['error'] = 'Vui lòng đăng nhập lại';
    header('Location: ' . APP_URL . '/login.php');
    exit;
}

// Verify order belongs to user via khach_hang.taikhoan_id
$orderSql = "SELECT dh.iddh, dh.ngaydh, dh.tiendon, dh.trangthai, kh.tenkh
             FROM don_hang dh
             JOIN khach_hang kh ON kh.idkh = dh.idkh
             WHERE dh.iddh = :iddh AND kh.taikhoan_id = :uid";
$order = $db->fetchOne($orderSql, ['iddh' => $orderId, 'uid' => $userId]);
if (!$order) {
    $_SESSION['error'] = 'Không tìm thấy đơn hàng hoặc bạn không có quyền xem';
    header('Location: ' . APP_URL . '/orders.php');
    exit;
}

// Fetch items
$itemsSql = "SELECT d.soluong as qty, d.dongia as price, p.tensp as name
             FROM dathang d
             JOIN sanpham1 p ON d.sanpham_id = p.masp
             WHERE d.don_hang_id = :iddh";
$items = $db->fetchAll($itemsSql, ['iddh' => $orderId]);

include __DIR__ . '/../layouts/header.php';
?>

<main class="container py-5">
    <h2 class="mb-3">
        <i class="fas fa-file-invoice"></i> Đơn Hàng #<?php echo $order['iddh']; ?>
    </h2>

    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header bg-light">
                    <strong>Thông tin đơn hàng</strong>
                </div>
                <div class="card-body">
                    <p><strong>Khách hàng:</strong> <?php echo escape($order['tenkh']); ?></p>
                    <p><strong>Ngày đặt:</strong> <?php echo formatDate($order['ngaydh']); ?></p>
                    <p><strong>Trạng thái:</strong> <span class="badge bg-info"><?php echo escape($order['trangthai']); ?></span></p>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header bg-light">
                    <strong>Sản phẩm</strong>
                </div>
                <div class="card-body">
                    <?php if (empty($items)): ?>
                        <div class="alert alert-info">Không có sản phẩm trong đơn hàng này.</div>
                    <?php else: ?>
                        <ul class="list-unstyled">
                            <?php foreach ($items as $item): ?>
                                <li class="mb-2 d-flex justify-content-between">
                                    <div>
                                        <strong><?php echo escape($item['name']); ?></strong>
                                        <small class="text-muted"> x <?php echo $item['qty']; ?></small>
                                    </div>
                                    <div>
                                        <strong><?php echo formatPrice($item['price'] * $item['qty']); ?></strong>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-header bg-light">
                    <strong>Tổng cộng</strong>
                </div>
                <div class="card-body">
                    <p class="mb-0" style="font-size: 1.2rem;">
                        <strong class="text-danger"><?php echo formatPrice($order['tiendon']); ?></strong>
                    </p>
                </div>
            </div>
            <div class="mt-3">
                <a href="<?php echo APP_URL; ?>/views/pages/orders.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Quay lại danh sách đơn hàng
                </a>
                <?php if ($order['trangthai'] === 'Chờ xác nhận'): ?>
                    <button class="btn btn-danger" onclick="cancelOrder(<?php echo $order['iddh']; ?>)">
                        <i class="fas fa-times-circle"></i> Hủy Đơn Hàng
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<script>
function cancelOrder(orderId) {
    if (confirm('Bạn có chắc chắn muốn hủy đơn hàng #' + orderId + '?\n\nLưu ý: Hành động này không thể hoàn tác!')) {
        fetch('<?php echo APP_URL; ?>/api/user/cancel-order.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'order_id=' + orderId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('✓ ' + data.message);
                window.location.href = '<?php echo APP_URL; ?>/views/pages/orders.php';
            } else {
                alert('✗ ' + data.message);
            }
        })
        .catch(error => {
            alert('Lỗi khi hủy đơn hàng: ' + error);
        });
    }
}
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
