<?php
require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../../controllers/CartController.php';
require_once __DIR__ . '/../../controllers/ProductController.php';

requireLogin();

$cartController = new CartController();
$productController = new ProductController();
$db = new Database();

// Get current user ID
$sql = "SELECT id FROM taikhoan WHERE tendangnhap = :user";
$result = $db->fetchOne($sql, ['user' => Session::getUser()]);
$userId = $result ? $result['id'] : null;

// Lấy đơn hàng của user từ database
$userOrders = [];
if ($userId) {
    $sql = "SELECT dh.iddh as id, dh.ngaydh as date, dh.tiendon as total, dh.trangthai as status, kh.tenkh as customer
            FROM don_hang dh
            JOIN khach_hang kh ON dh.idkh = kh.idkh
            WHERE kh.taikhoan_id = :user_id
            ORDER BY dh.ngaydh DESC";
    $userOrders = $db->fetchAll($sql, ['user_id' => $userId]) ?: [];

    // Attach order items
    foreach ($userOrders as &$order) {
        $itemsSql = "SELECT d.soluong as qty, d.dongia as price, p.tensp as name
                     FROM dathang d
                     JOIN sanpham1 p ON d.sanpham_id = p.masp
                     WHERE d.don_hang_id = :order_id";
        $items = $db->fetchAll($itemsSql, ['order_id' => $order['id']]) ?: [];
        $order['items'] = $items;
    }
    unset($order);
}

include __DIR__ . '/../layouts/header.php';
?>

<main class="container py-5">
    <h2 class="mb-4">
        <i class="fas fa-box"></i> Đơn Hàng Của Tôi
    </h2>

    <?php if (empty($userOrders)): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Bạn chưa có đơn hàng nào.
            <a href="<?php echo APP_URL; ?>/products.php">Mua sắm ngay</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Mã Đơn</th>
                        <th>Ngày Đặt</th>
                        <th>Tổng Tiền</th>
                        <th>Trạng Thái</th>
                        <th>Hành Động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($userOrders as $order): ?>
                        <tr>
                            <td><strong>#<?php echo $order['id']; ?></strong></td>
                            <td><?php echo formatDate($order['date']); ?></td>
                            <td><?php echo formatPrice($order['total']); ?></td>
                            <td>
                                <span class="badge bg-info">
                                    <?php echo $order['status']; ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?php echo APP_URL; ?>/views/pages/order-detail.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i> Chi Tiết
                                </a>
                                <?php if ($order['status'] === 'Chờ xác nhận'): ?>
                                    <button class="btn btn-sm btn-danger" onclick="cancelOrder(<?php echo $order['id']; ?>)">
                                        <i class="fas fa-times-circle"></i> Hủy Đơn
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>

<script>
function cancelOrder(orderId) {
    if (confirm('Bạn có chắc chắn muốn hủy đơn hàng #' + orderId + '?\n\nLưu ý: Chỉ có thể hủy đơn hàng đang ở trạng thái "Chờ duyệt"')) {
        // Gửi request hủy đơn hàng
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
                location.reload();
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
