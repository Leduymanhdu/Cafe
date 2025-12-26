<?php
require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../../models/Voucher.php';

// Redirect to login if not logged in
if (!Session::isLoggedIn()) {
    $_SESSION['error'] = 'Vui lòng đăng nhập để xem mã giảm giá';
    header('Location: ' . APP_URL . '/login.php');
    exit;
}

$db = new Database();
$voucherModel = new Voucher();

// Get available vouchers
$vouchers = $voucherModel->getAllVouchers();

// DEBUG - Xem tất cả voucher và điều kiện lọc
echo "<!-- DEBUG: Tổng số voucher: " . count($vouchers) . " -->\n";
foreach ($vouchers as $v) {
    echo "<!-- Voucher: {$v['ma_code']} | Status: {$v['trang_thai']} | Bắt đầu: {$v['ngay_bat_dau']} | Kết thúc: {$v['ngay_ket_thuc']} | Đã dùng: {$v['da_su_dung']}/{$v['so_luong']} -->\n";
}

$availableVouchers = array_filter($vouchers, function($v) {
    $now = time();
    $start = strtotime($v['ngay_bat_dau']);
    $end = strtotime($v['ngay_ket_thuc']);
    
    // Kiểm tra từng điều kiện
    $isActive = ($v['trang_thai'] === 'active');
    $isStarted = ($start <= $now);
    $isNotExpired = ($end >= $now);
    $hasQuantity = ($v['so_luong'] === null || $v['so_luong'] == 0 || $v['da_su_dung'] < $v['so_luong']);
    
    // DEBUG chi tiết
    echo "<!-- {$v['ma_code']}: active={$isActive}, started={$isStarted}, notExpired={$isNotExpired}, hasQty={$hasQuantity} -->\n";
    
    return $isActive && $isStarted && $isNotExpired && $hasQuantity;
});

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mã Giảm Giá - WebShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/main.css">
    <style>
        .voucher-card {
            border: 2px dashed #dc3545;
            border-radius: 10px;
            position: relative;
            overflow: hidden;
            transition: transform 0.3s;
        }
        .voucher-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .voucher-left {
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
            color: white;
            padding: 20px;
        }
        .voucher-code {
            font-size: 1.5rem;
            font-weight: bold;
            letter-spacing: 2px;
            background: rgba(255,255,255,0.2);
            padding: 10px;
            border-radius: 5px;
            text-align: center;
        }
        .copy-btn {
            cursor: pointer;
        }
        .voucher-details {
            padding: 20px;
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../layouts/header.php'; ?>

    <main class="container my-5">
        <div class="row mb-4">
            <div class="col-12">
                <h2><i class="fas fa-ticket-alt"></i> Mã Giảm Giá Khả Dụng</h2>
                <p class="text-muted">Sử dụng mã giảm giá khi thanh toán để tiết kiệm chi phí</p>
            </div>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <?php if (empty($availableVouchers)): ?>
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Hiện không có mã giảm giá nào khả dụng
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($availableVouchers as $voucher): ?>
                    <div class="col-md-6 mb-4">
                        <div class="voucher-card">
                            <div class="row g-0">
                                <div class="col-4 voucher-left">
                                    <div class="text-center">
                                        <i class="fas fa-gift fa-3x mb-3"></i>
                                        <div class="voucher-code">
                                            <?php echo escape($voucher['ma_code']); ?>
                                        </div>
                                        <button class="btn btn-sm btn-light mt-2 copy-btn" 
                                                onclick="copyCode('<?php echo escape($voucher['ma_code']); ?>')">
                                            <i class="fas fa-copy"></i> Sao chép
                                        </button>
                                    </div>
                                </div>
                                <div class="col-8 voucher-details">
                                    <h5 class="mb-2">
                                        <?php 
                                        if ($voucher['loai_giam'] === 'phan_tram') {
                                            echo 'Giảm ' . $voucher['gia_tri_giam'] . '%';
                                            if ($voucher['giam_toi_da'] > 0) {
                                                echo ' (Tối đa ' . number_format($voucher['giam_toi_da']) . 'đ)';
                                            }
                                        } else {
                                            echo 'Giảm ' . number_format($voucher['gia_tri_giam']) . 'đ';
                                        }
                                        ?>
                                    </h5>
                                    <p class="text-muted small mb-2"><?php echo escape($voucher['mo_ta']); ?></p>
                                    <div class="small">
                                        <div class="mb-1">
                                            <i class="fas fa-shopping-cart text-muted"></i>
                                            Đơn tối thiểu: <strong><?php echo number_format($voucher['don_hang_toi_thieu']); ?>đ</strong>
                                        </div>
                                        <div class="mb-1">
                                            <i class="fas fa-calendar text-muted"></i>
                                            HSD: <strong><?php echo date('d/m/Y', strtotime($voucher['ngay_ket_thuc'])); ?></strong>
                                        </div>
                                        <div>
                                            <i class="fas fa-ticket-alt text-muted"></i>
                                            Còn lại: <strong><?php echo ($voucher['so_luong'] - $voucher['da_su_dung']); ?></strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="card bg-light">
                    <div class="card-body">
                        <h5><i class="fas fa-info-circle"></i> Hướng dẫn sử dụng</h5>
                        <ol class="mb-0">
                            <li>Chọn sản phẩm và thêm vào giỏ hàng</li>
                            <li>Tại trang thanh toán, nhập mã giảm giá vào ô "Mã Giảm Giá"</li>
                            <li>Nhấn nút "Áp dụng" để kích hoạt mã</li>
                            <li>Kiểm tra số tiền giảm và hoàn tất đơn hàng</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/../layouts/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function copyCode(code) {
            navigator.clipboard.writeText(code).then(function() {
                alert('Đã sao chép mã: ' + code);
            }, function() {
                alert('Không thể sao chép. Vui lòng copy thủ công: ' + code);
            });
        }
    </script>
</body>
</html>
