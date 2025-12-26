<?php
require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../controllers/ContactController.php';

// Check admin role
if (!isset($_SESSION['user']) || $_SESSION['user']['loaithanhvien'] !== 1) {
    redirect(APP_URL);
}

$contactController = new ContactController();
$contacts = $contactController->getAll();

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_contact'])) {
    $contactId = $_POST['contact_id'];
    $contactController->delete($contactId);
    $_SESSION['success'] = 'Xóa liên hệ thành công';
}

include __DIR__ . '/../layouts/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-2 d-md-block bg-light sidebar" style="min-height: 100vh; padding-top: 20px;">
            <div class="list-group list-group-flush">
                <a href="<?php echo APP_URL; ?>/views/admin/dashboard.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="<?php echo APP_URL; ?>/views/admin/users.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-users"></i> Quản Lý Người Dùng
                </a>
                <a href="<?php echo APP_URL; ?>/views/admin/products.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-box"></i> Quản Lý Sản Phẩm
                </a>
                <a href="<?php echo APP_URL; ?>/views/admin/orders.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-shopping-cart"></i> Quản Lý Đơn Hàng
                </a>
                <a href="<?php echo APP_URL; ?>/views/admin/contacts.php" class="list-group-item list-group-item-action active">
                    <i class="fas fa-envelope"></i> Quản Lý Liên Hệ
                </a>
                <hr>
                <a href="<?php echo APP_URL; ?>/logout.php" class="list-group-item list-group-item-action text-danger">
                    <i class="fas fa-sign-out-alt"></i> Đăng Xuất
                </a>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="col-md-10 ms-sm-auto px-md-4 py-4">
            <h1 class="h2 mb-4">
                <i class="fas fa-envelope text-warning"></i> Quản Lý Liên Hệ
            </h1>

            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Họ Tên</th>
                                    <th>Email</th>
                                    <th>Tiêu Đề</th>
                                    <th>Ngày Gửi</th>
                                    <th>Hành Động</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($contacts)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            Không có liên hệ nào
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($contacts as $contact): ?>
                                        <tr>
                                            <td><?php echo $contact['id']; ?></td>
                                            <td><?php echo escape($contact['hoten']); ?></td>
                                            <td><?php echo escape($contact['email']); ?></td>
                                            <td><?php echo escape(substr($contact['tieude'], 0, 30)); ?>...</td>
                                            <td><?php echo formatDate($contact['created_at']); ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#contactModal<?php echo $contact['id']; ?>">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="contact_id" value="<?php echo $contact['id']; ?>">
                                                    <button type="submit" name="delete_contact" class="btn btn-sm btn-danger" onclick="return confirm('Xóa liên hệ này?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>

                                        <!-- Modal Chi Tiết -->
                                        <div class="modal fade" id="contactModal<?php echo $contact['id']; ?>">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Chi Tiết Liên Hệ</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p><strong>Họ Tên:</strong> <?php echo escape($contact['hoten']); ?></p>
                                                        <p><strong>Email:</strong> <?php echo escape($contact['email']); ?></p>
                                                        <p><strong>Điện Thoại:</strong> <?php echo escape($contact['dienthoai'] ?? '-'); ?></p>
                                                        <p><strong>Tiêu Đề:</strong> <?php echo escape($contact['tieude']); ?></p>
                                                        <hr>
                                                        <p><strong>Nội Dung:</strong></p>
                                                        <p><?php echo nl2br(escape($contact['noidung'])); ?></p>
                                                        <hr>
                                                        <small class="text-muted">Gửi lúc: <?php echo formatDate($contact['created_at']); ?></small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<style>
    .sidebar {
        position: sticky;
        top: 0;
    }
</style>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
