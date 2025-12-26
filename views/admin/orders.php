<?php
/**
 * Admin Order Management - Duyệt & quản lý đơn hàng
 */

require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../controllers/AdminController.php';

$pageTitle = 'Duyệt Đơn Hàng';
include __DIR__ . '/layout-header.php';

$adminController = new AdminController();
$status = $_GET['status'] ?? null;
$page = intval($_GET['page'] ?? 1);

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_status') {
    $orderId = intval($_POST['orderId'] ?? 0);
    $newStatus = $_POST['status'] ?? '';
    $result = $adminController->updateOrderStatus($orderId, $newStatus);
    $_SESSION[$result['success'] ? 'success' : 'error'] = $result['message'];
    header('Location: ' . $_SERVER['REQUEST_URI']);
    exit;
}

$data = $adminController->getOrders($status, $page, 20);
$statuses = $adminController->getOrderStatuses();
?>

<!-- Filter & Status Tabs -->
<div style="background: white; padding: 20px; border-radius: 10px; margin-bottom: 25px; display: flex; gap: 10px; overflow-x: auto;">
    <a href="?page=1" class="btn <?php echo empty($status) ? 'btn-primary' : 'btn-outline-primary'; ?> btn-sm">
        <i class="fas fa-list"></i> Tất cả
    </a>
    <?php foreach ($statuses as $st): ?>
        <a href="?status=<?php echo urlencode($st); ?>&page=1" 
           class="btn <?php echo ($status === $st) ? 'btn-primary' : 'btn-outline-primary'; ?> btn-sm">
            <?php echo htmlspecialchars($st); ?>
        </a>
    <?php endforeach; ?>
</div>

<!-- Orders Table -->
<div class="admin-table">
    <table id="ordersTable">
        <thead>
            <tr>
                <th style="width: 80px;">#Đơn Hàng</th>
                <th>Khách Hàng</th>
                <th>Email</th>
                <th style="width: 120px;">Ngày Đặt</th>
                <th style="width: 140px;">Tổng Tiền</th>
                <th style="width: 120px;">Trạng Thái</th>
                <th style="width: 180px;">Hành Động</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($data['orders'])): ?>
                <?php foreach ($data['orders'] as $order): ?>
                    <tr>
                        <td>
                            <strong>#<?php echo $order['iddh']; ?></strong>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($order['tenkh'] ?? 'N/A'); ?>
                            <br>
                            <small style="color: #7f8c8d;"><?php echo htmlspecialchars($order['email'] ?? ''); ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($order['email'] ?? '-'); ?></td>
                        <td>
                            <small><?php echo date('d/m/Y H:i', strtotime($order['ngaydh'])); ?></small>
                        </td>
                        <td>
                            <strong style="color: #e74c3c; font-size: 1.1em;">
                                <?php echo number_format($order['tiendon'], 0); ?>đ
                            </strong>
                        </td>
                        <td>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="action" value="update_status">
                                <input type="hidden" name="orderId" value="<?php echo $order['iddh']; ?>">
                                <select name="status" style="padding: 5px; border: 1px solid #ddd; border-radius: 5px; font-size: 12px;">
                                    <option value="Chờ duyệt" <?php echo ($order['trangthai'] === 'Chờ duyệt') ? 'selected' : ''; ?>>Chờ duyệt</option>
                                    <option value="Đã duyệt" <?php echo ($order['trangthai'] === 'Đã duyệt') ? 'selected' : ''; ?>>Đã duyệt</option>
                                    <option value="Đang giao" <?php echo ($order['trangthai'] === 'Đang giao') ? 'selected' : ''; ?>>Đang giao</option>
                                    <option value="Đã giao" <?php echo ($order['trangthai'] === 'Đã giao') ? 'selected' : ''; ?>>Đã giao</option>
                                    <option value="Đã hủy" <?php echo ($order['trangthai'] === 'Đã hủy') ? 'selected' : ''; ?>>Đã hủy</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-primary" style="padding: 5px 10px; margin-left: 5px;">
                                    <i class="fas fa-save"></i> Lưu
                                </button>
                            </form>
                        </td>
                        <td>
                            <button onclick="viewOrderDetails(<?php echo $order['iddh']; ?>)" 
                                    class="btn btn-sm btn-info" style="padding: 5px 10px;">
                                <i class="fas fa-eye"></i> Chi Tiết
                            </button>
                            <button onclick="deleteOrder(<?php echo $order['iddh']; ?>)" 
                                    class="btn btn-sm btn-danger" style="padding: 5px 10px;">
                                <i class="fas fa-trash"></i> Xóa
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align: center; padding: 40px; color: #7f8c8d;">
                        <i class="fas fa-shopping-cart" style="font-size: 48px; opacity: 0.3;"></i><br>
                        <strong>Không có đơn hàng nào</strong>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Pagination -->
<?php if ($data['totalPages'] > 1): ?>
    <div class="pagination">
        <?php if ($data['page'] > 1): ?>
            <a href="?page=1"><i class="fas fa-chevron-left"></i> Đầu</a>
            <a href="?page=<?php echo $data['page'] - 1; ?>">Trước</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= min($data['totalPages'], 5); $i++): ?>
            <a href="?page=<?php echo $i; ?>" class="<?php echo $i == $data['page'] ? 'active' : ''; ?>">
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>

        <?php if ($data['page'] < $data['totalPages']): ?>
            <a href="?page=<?php echo $data['page'] + 1; ?>">Tiếp</a>
            <a href="?page=<?php echo $data['totalPages']; ?>">Cuối <i class="fas fa-chevron-right"></i></a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<script>
function deleteOrder(orderId) {
    if (confirm(`Xóa đơn hàng #${orderId}?`)) {
        fetch('<?php echo APP_URL; ?>/api/admin/delete-order.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'id=' + orderId
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) location.reload();
            else alert(data.message || 'Lỗi');
        })
        .catch(e => alert('Lỗi: ' + e));
    }
}

function viewOrderDetails(orderId) {
        // Fetch order detail and show in modal
        fetch('<?php echo APP_URL; ?>/api/admin/order-detail.php?id=' + encodeURIComponent(orderId))
            .then(r => r.json())
            .then(data => {
                if (!data.success) { alert(data.message || 'Không lấy được chi tiết đơn'); return; }
                const d = data.data;
                const html = `
                    <div style="padding: 10px;">
                        <h5 style="margin:0 0 10px 0;">Đơn hàng #${d.iddh}</h5>
                        <p><strong>Khách hàng:</strong> ${d.tenkh || 'N/A'}</p>
                        <p><strong>Email:</strong> ${d.email || ''}</p>
                        <p><strong>Ngày đặt:</strong> ${d.ngaydh}</p>
                        <p><strong>Trạng thái:</strong> ${d.trangthai || ''}</p>
                        <hr>
                        <p><strong>Tổng tiền dòng:</strong> ${new Intl.NumberFormat('vi-VN').format(parseInt(d.tiendon||0))}đ</p>
                        <p><strong>Số lượng:</strong> ${d.sl}</p>
                        <p><strong>Mã sản phẩm:</strong> ${d.idsp || 'N/A'}</p>
                    </div>
                `;
                showModal(html);
            })
            .catch(e => alert('Lỗi: ' + e));
}

function showModal(contentHtml){
    let modal = document.getElementById('orderDetailModal');
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'orderDetailModal';
        modal.style.position = 'fixed';
        modal.style.inset = '0';
        modal.style.background = 'rgba(0,0,0,0.3)';
        modal.style.display = 'flex';
        modal.style.alignItems = 'center';
        modal.style.justifyContent = 'center';
        modal.innerHTML = '<div id="orderDetailContent" style="background:#fff; border-radius:8px; width: 500px; max-width:95%;">\n<div style="display:flex;justify-content:space-between;align-items:center;padding:10px 15px;border-bottom:1px solid #eee;"><strong>Chi Tiết Đơn Hàng</strong><button id="orderDetailClose" class="btn btn-sm btn-secondary">Đóng</button></div>\n<div id="orderDetailBody"></div></div>';
        document.body.appendChild(modal);
        document.getElementById('orderDetailClose').onclick = () => { modal.remove(); };
        modal.addEventListener('click', (e)=>{ if(e.target===modal){ modal.remove(); }});
    }
    document.getElementById('orderDetailBody').innerHTML = contentHtml;
}
</script>

<?php include __DIR__ . '/layout-footer.php'; ?>
