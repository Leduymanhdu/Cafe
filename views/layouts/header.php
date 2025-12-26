<?php
require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../controllers/ProductController.php';
require_once __DIR__ . '/../../core/Database.php';

$productController = new ProductController();
$categories = $productController->getCategories();

// Get user display name (full name instead of username)
$displayName = Session::getUser();
if (Session::isLoggedIn()) {
    $db = new Database();
    $userSql = "SELECT t.tendangnhap, kh.tenkh 
                FROM taikhoan t 
                LEFT JOIN khach_hang kh ON kh.taikhoan_id = t.id 
                WHERE t.tendangnhap = :user";
    $userData = $db->fetchOne($userSql, ['user' => Session::getUser()]);
    if ($userData && !empty($userData['tenkh'])) {
        $displayName = $userData['tenkh'];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo APP_NAME; ?></title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>css/style.css">
    
    <style>
        :root {
            --primary-color: #ff6b6b;
            --secondary-color: #4ecdc4;
            --dark-color: #2c3e50;
            --light-color: #ecf0f1;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: #333;
            background-color: #f9f9f9;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #ff8787 100%);
            padding: 1rem 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            color: white;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header a {
            color: white;
            text-decoration: none;
        }

        .header .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
        }

        .header .nav-link {
            color: white !important;
            margin: 0 1rem;
            transition: 0.3s;
        }

        .header .nav-link:hover {
            color: #fff !important;
            text-shadow: 0 0 10px rgba(0,0,0,0.3);
        }

        .header .nav-link.active {
            border-bottom: 3px solid white;
        }

        /* User Menu */
        .user-menu {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .user-menu a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            transition: 0.3s;
            font-size: 0.95rem;
        }

        .user-menu a:hover {
            background: rgba(0,0,0,0.2);
        }
        
        /* User Display Name - Highlighted */
        .user-display-name {
            background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
            color: #000 !important;
            padding: 0.5rem 1rem !important;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: 0 2px 6px rgba(255, 193, 7, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }
        
        .user-display-name i {
            font-size: 1rem;
        }

        .cart-icon {
            position: relative;
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #ffc107;
            color: #000;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 600;
        }
    </style>
</head>
<body>

<!-- Header -->
<header class="header">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <!-- Logo -->
            <div class="logo">
                <a href="<?php echo APP_URL; ?>">
                    <i class="fas fa-mug-hot"></i> <?php echo APP_NAME; ?>
                </a>
            </div>

            <!-- Navigation -->
            <nav class="d-none d-md-flex">
                <a href="<?php echo APP_URL; ?>" class="nav-link <?php echo isActive('index'); ?>">
                    <i class="fas fa-home"></i> Trang Chủ
                </a>
                <a href="<?php echo APP_URL; ?>/views/pages/products.php" class="nav-link <?php echo isActive('products'); ?>">
                    <i class="fas fa-coffee"></i> Thực Đơn
                </a>
                <a href="<?php echo APP_URL; ?>/views/pages/contact.php" class="nav-link <?php echo isActive('contact'); ?>">
                    <i class="fas fa-comments"></i> Liên Hệ & Nhắn Tin
                </a>
            </nav>

            <!-- User Menu -->
            <div class="user-menu">
                <?php if (Session::isLoggedIn()): ?>
                    <?php if (isset($_SESSION['user']) && is_array($_SESSION['user']) && $_SESSION['user']['loaithanhvien'] == 1): ?>
                        <a href="<?php echo APP_URL; ?>/views/admin/dashboard.php" title="Admin Panel">
                            <i class="fas fa-cog"></i> Admin
                        </a>
                    <?php else: ?>
                        <a href="<?php echo APP_URL; ?>/views/pages/profile.php" title="Tài khoản">
                            <i class="fas fa-user-circle"></i> Tài khoản
                        </a>
                        <a href="<?php echo APP_URL; ?>/views/pages/my-reviews.php" title="Đánh giá của tôi">
                            <i class="fas fa-star"></i> Đánh Giá
                        </a>
                        <a href="<?php echo APP_URL; ?>/views/pages/my-vouchers.php" title="Mã giảm giá">
                            <i class="fas fa-ticket-alt"></i> Mã Giảm Giá
                        </a>
                        <a href="<?php echo APP_URL; ?>/views/pages/orders.php" class="cart-icon">
                            <i class="fas fa-box"></i> Đơn Hàng
                        </a>
                        <a href="<?php echo APP_URL; ?>/cart.php" class="cart-icon">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="cart-count"><?php echo count($_SESSION['cart'] ?? []); ?></span>
                        </a>
                    <?php endif; ?>
                    <a href="<?php echo APP_URL; ?>/logout.php">
                        <i class="fas fa-sign-out-alt"></i> Đăng Xuất
                    </a>
                    
                    <span class="user-display-name">
                        <i class="fas fa-user-circle"></i> <?php echo escape($displayName); ?>
                    </span>
                <?php else: ?>
                    <a href="<?php echo APP_URL; ?>/login.php">
                        <i class="fas fa-sign-in-alt"></i> Đăng Nhập
                    </a>
                    <a href="<?php echo APP_URL; ?>/register.php">
                        <i class="fas fa-user-plus"></i> Đăng Ký
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>

<!-- Messages -->
<div class="container-fluid mt-3">
    <?php showMessage(); ?>
</div>
