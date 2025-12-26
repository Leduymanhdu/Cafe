<?php
// Kiểm tra giỏ hàng
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<script>alert('Giỏ hàng trống!'); window.location.href='index.php';</script>";
    exit;
}

// Lấy sản phẩm
$ids = array_keys($_SESSION['cart']);
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$sql = "SELECT IDSP, TENSP, GIANHAP, HINHSP FROM SAN_PHAM WHERE IDSP IN ($placeholders)";

try {
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->execute($ids);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $products = [];
    }
    
    $total = 0;
    foreach ($products as $product) {
        $total += $product['GIANHAP'] * $_SESSION['cart'][$product['IDSP']]['quantity'];
    }
} catch (PDOException $e) {
    echo '<div class="alert alert-danger">Lỗi: ' . htmlspecialchars($e->getMessage()) . '</div>';
    exit;
}

// Xử lý đặt hàng
if (isset($_POST['place_order'])) {
    $tenkh = trim($_POST['tenkh'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $diachi = trim($_POST['diachi'] ?? '');
    $voucher_code = trim($_POST['voucher_code'] ?? '');
    $discount = floatval($_POST['discount'] ?? 0);
    
    // Validate
    $errors = [];
    if (empty($tenkh)) $errors[] = "Vui lòng nhập họ tên";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email không hợp lệ";
    if (empty($phone) || !preg_match('/^[0-9]{10,11}$/', $phone)) $errors[] = "Số điện thoại không hợp lệ (10-11 số)";
    if (empty($diachi)) $errors[] = "Vui lòng nhập địa chỉ";
    
    if ($errors) {
        foreach ($errors as $error) {
            echo '<div class="alert alert-danger">' . $error . '</div>';
        }
    } else {
        try {
            $conn->beginTransaction();
            
            // Thêm khách hàng
            $sql = "INSERT INTO KHACH_HANG (TENKH, DCGIAOHANG, DIACHI, EMAIL) VALUES (:tenkh, :dc, :diachi, :email)";
            $stmt = $conn->prepare($sql);
            if ($stmt) {
                $stmt->execute([':tenkh' => $tenkh, ':dc' => $diachi, ':diachi' => $diachi, ':email' => $email]);
            }
            $idkh = $conn->lastInsertId();
            
            // Thêm đơn hàng
            foreach ($_SESSION['cart'] as $idsp => $item) {
                $sql = "INSERT INTO DON_HANG (IDKH, IDSP, NGAYDH, SL) VALUES (:idkh, :idsp, NOW(), :sl)";
                $stmt = $conn->prepare($sql);
                if ($stmt) {
                    $stmt->execute([':idkh' => $idkh, ':idsp' => $idsp, ':sl' => $item['quantity']]);
                }
            }
            
            if ($conn) {
                $conn->commit();
            }
            
            // Xóa giỏ hàng
            unset($_SESSION['cart']);
            
            $final_total = $total - $discount;
            echo "<script>
                alert('Đặt hàng thành công!\\nMã khách hàng: $idkh\\nTổng tiền: " . number_format($final_total, 0, ',', '.') . " VNĐ');
                window.location.href='index.php';
            </script>";
            exit;
            
        } catch (Exception $e) {
            if ($conn) {
                $conn->rollBack();
            }
            echo '<div class="alert alert-danger">Lỗi đặt hàng: ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
    }
}
?>

<h2 class="mb-4"><i class="fa fa-credit-card"></i> Thanh toán đơn hàng</h2>

<div class="row">
    <!-- Form thông tin -->
    <div class="col-md-7">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5><i class="fa fa-user"></i> Thông tin người nhận</h5>
            </div>
            <div class="card-body">
                <form method="post" action="index.php?page=checkout">
                    <div class="mb-3">
                        <label class="form-label">Họ tên <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="tenkh" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="phone" pattern="[0-9]{10,11}" placeholder="10-11 số" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Địa chỉ giao hàng <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="diachi" rows="3" required></textarea>
                    </div>
                    
                    <input type="hidden" name="discount" id="discount" value="0">
                    <input type="hidden" name="voucher_code" id="voucher_code" value="">
                    
                    <div class="text-end">
                        <a href="index.php?page=cart" class="btn btn-secondary">
                            <i class="fa fa-arrow-left"></i> Quay lại
                        </a>
                        <button type="submit" name="place_order" class="btn btn-success">
                            <i class="fa fa-check"></i> Đặt hàng
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Tóm tắt đơn hàng -->
    <div class="col-md-5">
        <div class="card mb-3">
            <div class="card-header bg-secondary text-white">
                <h5><i class="fa fa-list"></i> Chi tiết đơn hàng</h5>
            </div>
            <div class="card-body">
                <?php foreach ($products as $product): ?>
                <div class="d-flex justify-content-between mb-2">
                    <span><?php echo htmlspecialchars($product['TENSP']); ?> <small>x<?php echo $_SESSION['cart'][$product['IDSP']]['quantity']; ?></small></span>
                    <span><?php echo number_format($product['GIANHAP'] * $_SESSION['cart'][$product['IDSP']]['quantity'], 0, ',', '.'); ?> VNĐ</span>
                </div>
                <?php endforeach; ?>
                
                <hr>
                <div class="d-flex justify-content-between">
                    <strong>Tạm tính:</strong>
                    <strong id="subtotal"><?php echo number_format($total, 0, ',', '.'); ?> VNĐ</strong>
                </div>
                <div class="d-flex justify-content-between text-success" id="discount-row" style="display: none !important;">
                    <span>Giảm giá:</span>
                    <span id="discount-text">0 VNĐ</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <strong>Tổng cộng:</strong>
                    <strong class="text-danger" id="total"><?php echo number_format($total, 0, ',', '.'); ?> VNĐ</strong>
                </div>
            </div>
        </div>
        
        <!-- Voucher -->
        <div class="card">
            <div class="card-header bg-warning">
                <h6><i class="fa fa-tag"></i> Mã giảm giá</h6>
            </div>
            <div class="card-body">
                <div class="input-group mb-2">
                    <input type="text" class="form-control" id="voucher_input" placeholder="Nhập mã">
                    <button class="btn btn-primary" type="button" id="apply_voucher">Áp dụng</button>
                </div>
                <small class="text-muted">Mã khả dụng: GIAM10, GIAM20, GIAM50K</small>
                <div id="voucher_message" class="mt-2"></div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('apply_voucher').addEventListener('click', function() {
    const code = document.getElementById('voucher_input').value.trim().toUpperCase();
    const msgDiv = document.getElementById('voucher_message');
    const subtotal = <?php echo $total; ?>;
    
    if (!code) {
        msgDiv.innerHTML = '<div class="alert alert-warning small">Vui lòng nhập mã</div>';
        return;
    }
    
    const vouchers = {
        'GIAM10': { type: 'percent', value: 10, min: 0 },
        'GIAM20': { type: 'percent', value: 20, min: 500000 },
        'GIAM50K': { type: 'fixed', value: 50000, min: 200000 }
    };
    
    if (vouchers[code]) {
        const v = vouchers[code];
        
        if (subtotal < v.min) {
            msgDiv.innerHTML = '<div class="alert alert-danger small">Đơn tối thiểu ' + v.min.toLocaleString('vi-VN') + ' VNĐ</div>';
            return;
        }
        
        let discount = v.type === 'percent' ? subtotal * (v.value / 100) : v.value;
        let newTotal = subtotal - discount;
        
        document.getElementById('discount').value = discount;
        document.getElementById('voucher_code').value = code;
        document.getElementById('discount-row').style.display = 'flex';
        document.getElementById('discount-text').textContent = '-' + discount.toLocaleString('vi-VN') + ' VNĐ';
        document.getElementById('total').textContent = newTotal.toLocaleString('vi-VN') + ' VNĐ';
        
        msgDiv.innerHTML = '<div class="alert alert-success small"><i class="fa fa-check"></i> Giảm ' + discount.toLocaleString('vi-VN') + ' VNĐ</div>';
        this.disabled = true;
        document.getElementById('voucher_input').disabled = true;
    } else {
        msgDiv.innerHTML = '<div class="alert alert-danger small">Mã không hợp lệ</div>';
    }
});
</script>
