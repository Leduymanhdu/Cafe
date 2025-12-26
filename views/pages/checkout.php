<?php
require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../../controllers/CartController.php';
require_once __DIR__ . '/../../models/Order.php';
require_once __DIR__ . '/../../models/Voucher.php';

// Redirect to login if not logged in
if (!Session::isLoggedIn()) {
    $_SESSION['error'] = 'Vui lòng đăng nhập để thanh toán';
    header('Location: ' . APP_URL . '/login.php');
    exit;
}

// Chặn admin truy cập trang thanh toán
if (isset($_SESSION['user']) && is_array($_SESSION['user']) && ($_SESSION['user']['loaithanhvien'] ?? 0) == 1) {
    $_SESSION['error'] = 'Tài khoản admin không thể thanh toán. Vui lòng sử dụng tài khoản khách.';
    header('Location: ' . APP_URL . '/views/admin/dashboard.php');
    exit;
}

$db = new Database();
$cartController = new CartController();
$orderModel = new Order();

// Check if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    $_SESSION['error'] = 'Giỏ hàng trống';
    header('Location: ' . APP_URL . '/cart.php');
    exit;
}

// Get current user info
$user = Session::getUser();

// Calculate total
$cartTotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $sql = "SELECT dongiamoi FROM sanpham1 WHERE masp = :masp";
    $result = $db->fetchOne($sql, ['masp' => intval($item['masp'])]);
    if ($result) {
        $cartTotal += floatval($result['dongiamoi']) * intval($item['soluong']);
    }
}

// Shipping and grand total (used in order creation)
$shippingFee = 30000;
$grandTotal = $cartTotal + $shippingFee;

// Handle checkout form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $paymentMethod = trim($_POST['payment_method'] ?? 'COD');
    $voucherId = intval($_POST['voucher_id'] ?? 0);
    $discountAmount = floatval($_POST['discount_amount'] ?? 0);

    if (empty($name) || empty($email) || empty($address)) {
        $_SESSION['error'] = 'Vui lòng điền đủ thông tin';
    } else {
        // Calculate final total with discount
        $finalTotal = $grandTotal - $discountAmount;
        
        // Get current user ID
        $sql = "SELECT id FROM taikhoan WHERE tendangnhap = :user";
        $result = $db->fetchOne($sql, ['user' => Session::getUser()]);
        $userId = $result ? $result['id'] : null;

        if ($userId) {
            // Create or link customer
            $custSql = "INSERT INTO khach_hang (tenkh, email, dienthoai, diachi, taikhoan_id) 
                       VALUES (:name, :email, :phone, :address, :user_id)";
            $customerId = $db->insert($custSql, [
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'address' => $address,
                'user_id' => $userId
            ]);

            if ($customerId) {
                // Create a single master order with final total
                $orderSql = "INSERT INTO don_hang (idkh, idsp, sl, tiendon, trangthai) 
                             VALUES (:idkh, NULL, NULL, :tiendon, :trangthai)";
                $orderId = $db->insert($orderSql, [
                    'idkh' => $customerId,
                    'tiendon' => $finalTotal,
                    'trangthai' => 'Chờ xác nhận'
                ]);

                if ($orderId) {
                    // Record voucher usage if applied
                    if ($voucherId > 0 && $discountAmount > 0) {
                        $voucherModel = new Voucher();
                        $voucherModel->recordUsage($voucherId, $orderId, $userId, $discountAmount);
                    }
                    
                    // Insert order items into dathang
                    foreach ($_SESSION['cart'] as $item) {
                        // Fetch current product price
                        $priceRow = $db->fetchOne(
                            "SELECT dongiamoi FROM sanpham1 WHERE masp = :masp",
                            ['masp' => intval($item['masp'])]
                        );
                        if (!$priceRow) {
                            continue; // Skip if product missing
                        }

                        $detailSql = "INSERT INTO dathang (don_hang_id, sanpham_id, soluong, dongia) 
                                      VALUES (:don_hang_id, :sanpham_id, :soluong, :dongia)";
                        $db->insert($detailSql, [
                            'don_hang_id' => $orderId,
                            'sanpham_id' => intval($item['masp']),
                            'soluong' => intval($item['soluong']),
                            'dongia' => floatval($priceRow['dongiamoi'])
                        ]);
                    }

                    // Clear cart
                    $cartController->clearCart();

                    $_SESSION['success'] = 'Đặt hàng thành công! Mã đơn hàng của bạn sẽ được gửi qua email.';
                    header('Location: ' . APP_URL . '/orders.php');
                    exit;
                } else {
                    $_SESSION['error'] = 'Lỗi tạo đơn hàng. Vui lòng thử lại.';
                }
            } else {
                $_SESSION['error'] = 'Lỗi tạo khách hàng. Vui lòng thử lại.';
            }
        } else {
            $_SESSION['error'] = 'Lỗi xác minh người dùng. Vui lòng đăng nhập lại.';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh Toán - WebShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/main.css">
</head>
<body>
    <?php include __DIR__ . '/../layouts/header.php'; ?>

    <main class="container my-5">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-credit-card"></i> Thông Tin Thanh Toán</h4>
                    </div>
                    <div class="card-body">
                        <?php if (isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" class="needs-validation">
                            <div class="mb-3">
                                <label for="name" class="form-label">Họ và Tên <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="<?php echo Session::getUser() ? escape(Session::getUser()) : ''; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Số Điện Thoại</label>
                                <input type="tel" class="form-control" id="phone" name="phone">
                            </div>

                            <div class="mb-3">
                                <label for="address" class="form-label">Địa Chỉ Giao Hàng <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="payment_method" class="form-label">Phương Thức Thanh Toán</label>
                                <select class="form-select" id="payment_method" name="payment_method">
                                    <option value="COD">Thanh toán khi nhận hàng</option>
                                    <option value="BANK">Chuyển khoản ngân hàng</option>
                                    <option value="CREDIT">Thẻ tín dụng</option>
                                </select>
                            </div>

                            <input type="hidden" name="voucher_id" id="voucher_id" value="">
                            <input type="hidden" name="discount_amount" id="discount_amount_submit" value="0">

                            <button type="submit" class="btn btn-danger btn-lg w-100">
                                <i class="fas fa-check-circle"></i> Xác Nhận Đặt Hàng
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-md-4">
                <div class="card sticky-top" style="top: 20px;">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-shopping-cart"></i> Tóm Tắt Đơn Hàng</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach ($_SESSION['cart'] as $item): ?>
                            <?php
                            $sql = "SELECT tensp, dongiamoi, img1 FROM sanpham1 WHERE masp = " . intval($item['masp']);
                            $product = $db->fetchOne($sql);
                            if ($product):
                            ?>
                                <div class="d-flex justify-content-between mb-2 pb-2 border-bottom">
                                    <div>
                                        <strong><?php echo escape($product['tensp']); ?></strong><br>
                                        <small class="text-muted">SL: <?php echo $item['soluong']; ?></small>
                                    </div>
                                    <div class="text-end">
                                        <strong><?php echo formatPrice($product['dongiamoi'] * $item['soluong']); ?></strong>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>

                        <hr>
                        
                        <!-- Voucher Section -->
                        <div class="mb-3">
                            <label class="form-label"><i class="fas fa-ticket-alt"></i> Mã Giảm Giá</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="voucher_code" placeholder="Nhập mã giảm giá">
                                <button type="button" class="btn btn-outline-primary" id="applyVoucher">Áp dụng</button>
                            </div>
                            <div id="voucher-message" class="mt-2"></div>
                        </div>
                        
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tổng Tiền:</span>
                            <strong><?php echo formatPrice($cartTotal); ?></strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Phí Vận Chuyển:</span>
                            <strong><?php echo formatPrice($shippingFee); ?></strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3 text-success" id="discount-row" style="display: none !important;">
                            <span><i class="fas fa-tag"></i> Giảm Giá:</span>
                            <strong id="discount-amount">0đ</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between" style="font-size: 1.2rem;">
                            <span>Tổng Cộng:</span>
                            <strong class="text-danger" id="final-total"><?php echo formatPrice($grandTotal); ?></strong>
                        </div>
                        <input type="hidden" id="applied-voucher-id" value="">
                        <input type="hidden" id="discount-value" value="0">
                    </div>
                </div>

                <div class="mt-3">
                    <a href="<?php echo APP_URL; ?>/cart.php" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-arrow-left"></i> Quay Lại Giỏ Hàng
                    </a>
                </div>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/../layouts/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const applyBtn = document.getElementById('applyVoucher');
        const voucherInput = document.getElementById('voucher_code');
        const messageDiv = document.getElementById('voucher-message');
        const discountRow = document.getElementById('discount-row');
        const discountAmount = document.getElementById('discount-amount');
        const finalTotal = document.getElementById('final-total');
        const appliedVoucherId = document.getElementById('applied-voucher-id');
        const discountValue = document.getElementById('discount-value');
        const voucherIdSubmit = document.getElementById('voucher_id');
        const discountAmountSubmit = document.getElementById('discount_amount_submit');
        
        const cartTotal = <?php echo $cartTotal; ?>;
        const shippingFee = <?php echo $shippingFee; ?>;
        const grandTotal = cartTotal + shippingFee;
        
        applyBtn.addEventListener('click', function() {
            const code = voucherInput.value.trim();
            if (!code) {
                messageDiv.innerHTML = '<small class="text-danger">Vui lòng nhập mã giảm giá</small>';
                return;
            }
            
            messageDiv.innerHTML = '<small class="text-muted">Đang xác thực...</small>';
            applyBtn.disabled = true;
            
            fetch('<?php echo APP_URL; ?>/api/user/apply-voucher.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'voucher_code=' + encodeURIComponent(code) + '&order_total=' + grandTotal
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const discount = parseFloat(data.discount);
                    const newTotal = grandTotal - discount;
                    
                    messageDiv.innerHTML = '<small class="text-success"><i class="fas fa-check-circle"></i> ' + data.description + '</small>';
                    discountRow.style.display = 'flex !important';
                    discountRow.classList.remove('d-none');
                    discountRow.style.cssText = 'display: flex !important;';
                    discountAmount.textContent = '-' + formatPrice(discount);
                    finalTotal.textContent = formatPrice(newTotal);
                    appliedVoucherId.value = data.voucher_id;
                    discountValue.value = discount;
                    
                    // Update form hidden fields
                    voucherIdSubmit.value = data.voucher_id;
                    discountAmountSubmit.value = discount;
                    
                    voucherInput.disabled = true;
                    applyBtn.textContent = 'Đã áp dụng';
                    applyBtn.classList.remove('btn-outline-primary');
                    applyBtn.classList.add('btn-success');
                } else {
                    messageDiv.innerHTML = '<small class="text-danger"><i class="fas fa-times-circle"></i> ' + data.message + '</small>';
                    appliedVoucherId.value = '';
                    discountValue.value = '0';
                    voucherIdSubmit.value = '';
                    discountAmountSubmit.value = '0';
                }
                applyBtn.disabled = false;
            })
            .catch(error => {
                messageDiv.innerHTML = '<small class="text-danger">Lỗi kết nối. Vui lòng thử lại.</small>';
                applyBtn.disabled = false;
            });
        });
        
        function formatPrice(price) {
            return new Intl.NumberFormat('vi-VN', {
                style: 'currency',
                currency: 'VND'
            }).format(price);
        }
    });
    </script>
</body>
</html>
