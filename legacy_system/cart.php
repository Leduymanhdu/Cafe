<?php
// Chuyển hướng sang hệ thống mới
header('Location: views/pages/cart.php');
exit;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .cart-section {
            padding: 40px 0;
            background-color: #f9f9f9;
        }
        .cart-title {
            text-align: center;
            margin-bottom: 30px;
            color: #8B4513;
            font-weight: 700;
        }
        .cart-card {
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-radius: 10px;
        }
        .cart-table {
            margin: 0;
        }
        .cart-table thead {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            color: white;
        }
        .cart-table th {
            padding: 15px;
            text-align: center;
            font-weight: 600;
        }
        .cart-table td {
            padding: 15px;
            text-align: center;
            vertical-align: middle;
        }
        .cart-table img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
        }
        .cart-actions {
            text-align: center;
            margin-top: 30px;
            padding: 20px;
        }
        .btn-custom {
            margin: 0 10px;
            padding: 12px 30px;
            font-size: 16px;
            border-radius: 5px;
            transition: all 0.3s;
        }
        .info-section {
            padding: 40px 0;
            background-color: #f4f4f4;
        }
        .info-box {
            text-align: center;
            padding: 20px;
        }
        .info-icon {
            font-size: 3rem;
            color: #8B4513;
            margin-bottom: 15px;
        }
        .info-title {
            font-weight: 600;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<!-- Cart Section -->
<section class="cart-section">
    <div class="container">
        <h2 class="cart-title">
            <i class="fas fa-shopping-cart"></i> GIỎ HÀNG CỦA BẠN
        </h2>
        
        <div class="card cart-card">
            <div class="card-body p-0">
                <table class="table cart-table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Ảnh</th>
                            <th>Tên Sản phẩm</th>
                            <th>Đơn giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php 
                        // Debug: Kiểm tra giỏ hàng
                        if(!isset($_SESSION['giohang']) || empty($_SESSION['giohang'])) {
                            echo '<tr><td colspan="7" class="text-center py-5">
                                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Giỏ hàng của bạn đang trống</p>
                                    <a href="index.php" class="btn btn-primary">Tiếp tục mua sắm</a>
                                  </td></tr>';
                        } else {
                            echo showgiohang();
                        }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="cart-actions">
            <a href="index.php" class="btn btn-outline-secondary btn-custom">
                <i class="fas fa-arrow-left"></i> Tiếp tục mua hàng
            </a>
            <a href="cart.php?delcart=1" class="btn btn-danger btn-custom" 
               onclick="return confirm('Bạn có chắc muốn xóa toàn bộ giỏ hàng?')">
                <i class="fas fa-trash"></i> Xóa tất cả
            </a>
            <a href="checkout.php" class="btn btn-success btn-custom">
                <i class="fas fa-credit-card"></i> Thanh toán
            </a>
        </div>
    </div>
</section>

<!-- Info Section -->
<section class="info-section">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="info-box">
                    <i class="fas fa-shipping-fast info-icon"></i>
                    <h5 class="info-title">Giao Hàng Nhanh</h5>
                    <p class="text-muted">Freeship đơn hàng trên 200k</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-box">
                    <i class="fas fa-coffee info-icon"></i>
                    <h5 class="info-title">Hàng Chính Hãng</h5>
                    <p class="text-muted">100% hàng chính hãng từ các thương hiệu uy tín</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-box">
                    <i class="fas fa-undo text-danger info-icon"></i>
                    <h5 class="info-title">Đổi Trả Dễ Dàng</h5>
                    <p class="text-muted">Đổi trả miễn phí trong 30 ngày</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php include 'footernguoidung.php'; ?>


