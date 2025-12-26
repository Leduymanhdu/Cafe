<?php
require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../core/Database.php';

$db = new Database();

// Khởi tạo giỏ hàng
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'remove') {
        // Xóa sản phẩm
        $removeId = intval($_POST['product_id'] ?? 0);
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['masp'] == $removeId) {
                unset($_SESSION['cart'][$key]);
                $_SESSION['success'] = 'Xóa sản phẩm khỏi giỏ hàng thành công';
                break;
            }
        }
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex array
    } 
    else if ($action === 'update') {
        // Cập nhật số lượng
        $updateId = intval($_POST['product_id'] ?? 0);
        $newQty = intval($_POST['quantity'] ?? 1);
        
        if ($newQty <= 0) {
            // Xóa nếu số lượng <= 0
            foreach ($_SESSION['cart'] as $key => $item) {
                if ($item['masp'] == $updateId) {
                    unset($_SESSION['cart'][$key]);
                    break;
                }
            }
            $_SESSION['cart'] = array_values($_SESSION['cart']);
            $_SESSION['success'] = 'Xóa sản phẩm khỏi giỏ hàng thành công';
        } else {
            // Cập nhật số lượng
            $sql = "SELECT soluong FROM sanpham1 WHERE masp = :id";
            $product = $db->fetchOne($sql, ['id' => $updateId]);
            
            if ($product && $newQty <= $product['soluong']) {
                foreach ($_SESSION['cart'] as &$item) {
                    if ($item['masp'] == $updateId) {
                        $item['soluong'] = $newQty;
                        $_SESSION['success'] = 'Cập nhật số lượng thành công';
                        break;
                    }
                }
            } else {
                $_SESSION['error'] = 'Số lượng vượt quá tồn kho';
            }
        }
    }
    else if ($action === 'clear') {
        // Xóa toàn bộ giỏ hàng
        $_SESSION['cart'] = [];
        $_SESSION['success'] = 'Giỏ hàng đã được xóa';
    }
    
    // Redirect để tránh duplicate form submission
    header('Location: ' . $_SERVER['REQUEST_URI']);
    exit;
}

// Tính tổng tiền
$cartTotal = 0;
$cartCount = 0;
foreach ($_SESSION['cart'] as $item) {
    $cartTotal += $item['dongiamoi'] * $item['soluong'];
    $cartCount += $item['soluong'];
}

$shippingFee = 30000;
$grandTotal = $cartTotal + $shippingFee;

include __DIR__ . '/../layouts/header.php';
?>

<main class="container py-5">
    <h2 class="mb-4">
        <i class="fas fa-shopping-cart"></i> Giỏ Hàng Của Bạn
        <span class="badge bg-primary"><?php echo $cartCount; ?></span>
    </h2>

    <!-- Alerts -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (empty($_SESSION['cart'])): ?>
        <!-- Empty Cart -->
        <div class="alert alert-info text-center py-5">
            <i class="fas fa-inbox" style="font-size: 3rem; color: #ccc;"></i>
            <h4 class="mt-3">Giỏ Hàng Trống</h4>
            <p class="text-muted">Bạn chưa có sản phẩm nào trong giỏ hàng</p>
            <a href="<?php echo APP_URL; ?>/products.php" class="btn btn-primary btn-lg mt-3">
                <i class="fas fa-shopping-bag"></i> Tiếp Tục Mua Sắm
            </a>
        </div>
    <?php else: ?>
        <!-- Cart Items -->
        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="card">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Sản Phẩm</th>
                                    <th>Giá</th>
                                    <th>Số Lượng</th>
                                    <th>Thành Tiền</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($_SESSION['cart'] as $item): ?>
                                    <?php
                                    $sql = "SELECT img1 FROM sanpham1 WHERE masp = :id";
                                    $productImg = $db->fetchOne($sql, ['id' => $item['masp']]);
                                    $itemTotal = $item['dongiamoi'] * $item['soluong'];
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <?php if ($productImg && !empty($productImg['img1'])): ?>
                                                    <img src="<?php echo UPLOAD_URL . escape($productImg['img1']); ?>" 
                                                         alt="" width="60" class="rounded me-3">
                                                <?php else: ?>
                                                    <div class="bg-light rounded me-3" style="width: 60px; height: 60px;"></div>
                                                <?php endif; ?>
                                                <div>
                                                    <strong><?php echo escape($item['tensp']); ?></strong><br>
                                                    <small class="text-muted">Mã: <?php echo $item['masp']; ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <strong><?php echo formatPrice($item['dongiamoi']); ?></strong>
                                        </td>
                                        <td>
                                            <form method="POST" class="d-flex align-items-center" style="width: 150px;">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="product_id" value="<?php echo $item['masp']; ?>">
                                                <button type="submit" name="btn" value="minus" class="btn btn-sm btn-outline-secondary" onclick="this.form.quantity.value = Math.max(1, parseInt(this.form.quantity.value) - 1);">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                                <input type="number" name="quantity" value="<?php echo $item['soluong']; ?>" 
                                                       min="1" class="form-control form-control-sm mx-2" style="width: 60px; text-align: center;">
                                                <button type="submit" name="btn" value="plus" class="btn btn-sm btn-outline-secondary" onclick="this.form.quantity.value = parseInt(this.form.quantity.value) + 1;">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </form>
                                        </td>
                                        <td>
                                            <strong><?php echo formatPrice($itemTotal); ?></strong>
                                        </td>
                                        <td>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="action" value="remove">
                                                <input type="hidden" name="product_id" value="<?php echo $item['masp']; ?>">
                                                <button type="submit" class="btn btn-sm btn-danger" title="Xóa">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-3">
                    <a href="<?php echo APP_URL; ?>/products.php" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left"></i> Tiếp Tục Mua Sắm
                    </a>
                    <form method="POST" class="d-inline">
                        <input type="hidden" name="action" value="clear">
                        <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Xác nhận xóa toàn bộ giỏ hàng?');">
                            <i class="fas fa-trash"></i> Xóa Giỏ Hàng
                        </button>
                    </form>
                </div>
            </div>

            <!-- Summary -->
            <div class="col-lg-4">
                <div class="card sticky-top" style="top: 20px;">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-receipt"></i> Tóm Tắt Đơn Hàng</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3 pb-3 border-bottom">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Tổng tiền sản phẩm:</span>
                                <strong><?php echo formatPrice($cartTotal); ?></strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Phí vận chuyển:</span>
                                <strong><?php echo formatPrice($shippingFee); ?></strong>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mb-4" style="font-size: 1.2rem;">
                            <span>Tổng cộng:</span>
                            <strong class="text-danger"><?php echo formatPrice($grandTotal); ?></strong>
                        </div>

                        <?php if (Session::isLoggedIn() && isset($_SESSION['user']) && is_array($_SESSION['user']) && ($_SESSION['user']['loaithanhvien'] ?? 0) == 1): ?>
                            <div class="alert alert-warning">
                                <i class="fas fa-info-circle"></i> Tài khoản admin không thể mua hàng.
                                Vui lòng đăng xuất và dùng tài khoản khách.
                            </div>
                            <a href="<?php echo APP_URL; ?>/views/admin/dashboard.php" class="btn btn-outline-secondary w-100 mb-2">
                                <i class="fas fa-cog"></i> Về Trang Quản Trị
                            </a>
                        <?php elseif (Session::isLoggedIn()): ?>
                            <a href="<?php echo APP_URL; ?>/checkout.php" class="btn btn-danger btn-lg w-100 mb-2">
                                <i class="fas fa-credit-card"></i> Tiến Hành Thanh Toán
                            </a>
                        <?php else: ?>
                            <a href="<?php echo APP_URL; ?>/login.php" class="btn btn-danger btn-lg w-100 mb-2">
                                <i class="fas fa-sign-in-alt"></i> Đăng Nhập Để Thanh Toán
                            </a>
                        <?php endif; ?>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
