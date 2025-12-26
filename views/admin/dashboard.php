<?php
/**
 * Admin Dashboard - Trang chính
 */

require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../controllers/AdminController.php';

$pageTitle = 'Dashboard';
include __DIR__ . '/layout-header.php';

$adminController = new AdminController();
$stats = $adminController->dashboard();
?>

<!-- Statistics Cards -->
<div class="row">
    <div class="col">
        <div class="stat-card primary">
            <div class="icon"><i class="fas fa-users"></i></div>
            <div class="label">Tổng Người Dùng</div>
            <div class="value"><?php echo number_format($stats['totalUsers']); ?></div>
            <small style="color: #7f8c8d;">
                <span style="color: #3498db;">↑</span> <?php echo $stats['totalAdmins']; ?> Admin, 
                <?php echo $stats['totalCustomers']; ?> Khách
            </small>
        </div>
    </div>

    <div class="col">
        <div class="stat-card success">
            <div class="icon"><i class="fas fa-box"></i></div>
            <div class="label">Tổng Sản Phẩm</div>
            <div class="value"><?php echo number_format($stats['totalProducts']); ?></div>
        </div>
    </div>

    <div class="col">
        <div class="stat-card warning">
            <div class="icon"><i class="fas fa-shopping-cart"></i></div>
            <div class="label">Tổng Đơn Hàng</div>
            <div class="value"><?php echo number_format($stats['totalOrders']); ?></div>
            <small style="color: #f39c12;">
                <i class="fas fa-exclamation-circle"></i> <?php echo $stats['pendingOrders']; ?> chờ duyệt
            </small>
        </div>
    </div>

    <div class="col">
        <div class="stat-card danger">
            <div class="icon"><i class="fas fa-chart-bar"></i></div>
            <div class="label">Doanh Thu (7 Ngày)</div>
            <div class="value"><?php echo number_format($stats['totalRevenue7'], 0); ?>đ</div>
        </div>
    </div>
</div>

<!-- Revenue Chart & Orders Table -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
    <!-- Revenue Stats -->
    <div class="admin-table">
        <div style="padding: 25px; border-bottom: 1px solid #ecf0f1;">
            <h3 style="margin: 0; color: #2c3e50;">Doanh Thu Hôm Nay</h3>
        </div>
        <table>
            <tbody>
                <tr>
                    <td style="font-weight: 500;">7 Ngày Gần Đây</td>
                    <td style="text-align: right; font-weight: bold; color: #3498db;">
                        <?php echo number_format($stats['totalRevenue7'], 0); ?> đ
                    </td>
                </tr>
                <tr>
                    <td style="font-weight: 500;">30 Ngày Gần Đây</td>
                    <td style="text-align: right; font-weight: bold; color: #27ae60;">
                        <?php echo number_format($stats['totalRevenue30'], 0); ?> đ
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Quick Actions -->
    <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
        <h3 style="margin-bottom: 20px; color: #2c3e50;">Hành Động Nhanh</h3>
        <div style="display: flex; flex-direction: column; gap: 10px;">
            <a href="<?php echo APP_URL; ?>/views/admin/add-product.php" class="btn btn-primary w-100">
                <i class="fas fa-plus"></i> Thêm Sản Phẩm
            </a>
            <a href="<?php echo APP_URL; ?>/views/admin/users.php" class="btn btn-secondary w-100">
                <i class="fas fa-user-plus"></i> Quản Lý Người Dùng
            </a>
            <a href="<?php echo APP_URL; ?>/views/admin/orders.php" class="btn btn-warning w-100">
                <i class="fas fa-check-circle"></i> Duyệt Đơn Hàng
            </a>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="admin-table">
    <div style="padding: 20px; border-bottom: 1px solid #ecf0f1; display: flex; justify-content: space-between; align-items: center;">
        <h3 style="margin: 0; color: #2c3e50;">Đơn Hàng Gần Đây</h3>
        <a href="<?php echo APP_URL; ?>/views/admin/orders.php" class="btn btn-sm btn-primary">Xem Tất Cả</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>#ID</th>
                <th>Khách Hàng</th>
                <th>Email</th>
                <th>Trạng Thái</th>
                <th>Ngày Tạo</th>
                <th>Hành Động</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="6" style="text-align: center; padding: 40px; color: #7f8c8d;">
                    <i class="fas fa-inbox" style="font-size: 32px; margin-bottom: 10px; opacity: 0.3;"></i><br>
                    Đang tải dữ liệu...
                </td>
            </tr>
        </tbody>
    </table>
</div>

<style>
    .w-100 {
        width: 100%;
    }
</style>


<?php include __DIR__ . '/layout-footer.php'; ?>
                                <table class="table table-sm table-hover">
                                    <thead>
                                        <tr>

<?php include __DIR__ . '/layout-footer.php'; ?>
