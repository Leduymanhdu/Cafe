<?php
/**
 * Admin Layout - Header & Navigation
 */

require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';

// Check admin role
if (!isset($_SESSION['user']) || $_SESSION['user']['loaithanhvien'] != 1) {
    header('Location: ' . APP_URL . '/login.php');
    exit();
}

$currentUser = $_SESSION['user'];
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - Admin' : 'Admin Dashboard'; ?></title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/views/admin/assets/admin-style.css">
    
    <style>
        .admin-sidebar::-webkit-scrollbar {
            width: 6px;
        }
        .admin-sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }
        .admin-sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 3px;
        }
        .admin-sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<aside class="admin-sidebar">
    <div class="logo">
        <i class="fas fa-mug-hot text-primary"></i>
        <div style="font-size: 16px;">ADMIN</div>
    </div>

    <nav class="nav-menu">
        <a href="<?php echo APP_URL; ?>/views/admin/dashboard.php" 
           class="nav-link <?php echo $currentPage === 'dashboard.php' ? 'active' : ''; ?>">
            <i class="fas fa-chart-line"></i>
            <span>Dashboard</span>
        </a>

        <a href="<?php echo APP_URL; ?>/views/admin/products.php" 
           class="nav-link <?php echo $currentPage === 'products.php' || $currentPage === 'add-product.php' || $currentPage === 'edit-product.php' ? 'active' : ''; ?>">
            <i class="fas fa-box"></i>
            <span>Quản Lý Sản Phẩm</span>
        </a>

        <a href="<?php echo APP_URL; ?>/views/admin/users.php" 
           class="nav-link <?php echo $currentPage === 'users.php' ? 'active' : ''; ?>">
            <i class="fas fa-users"></i>
            <span>Quản Lý Người Dùng</span>
        </a>

        <a href="<?php echo APP_URL; ?>/views/admin/orders.php" 
           class="nav-link <?php echo $currentPage === 'orders.php' ? 'active' : ''; ?>">
            <i class="fas fa-shopping-cart"></i>
            <span>Duyệt Đơn Hàng</span>
        </a>

        <a href="<?php echo APP_URL; ?>/views/admin/vouchers.php" 
           class="nav-link <?php echo $currentPage === 'vouchers.php' ? 'active' : ''; ?>">
            <i class="fas fa-ticket-alt"></i>
            <span>Mã Giảm Giá</span>
        </a>

        <a href="<?php echo APP_URL; ?>/views/admin/messages.php" 
           class="nav-link <?php echo $currentPage === 'messages.php' ? 'active' : ''; ?>">
            <i class="fas fa-comments"></i>
            <span>Tin Nhắn Khách Hàng</span>
        </a>

        <div class="divider"></div>

        <a href="<?php echo APP_URL; ?>" class="nav-link" style="color: #3498db;">
            <i class="fas fa-home"></i>
            <span>Trang người dùng</span>
        </a>

        <a href="<?php echo APP_URL; ?>/logout.php" class="nav-link" style="color: #e74c3c;">
            <i class="fas fa-sign-out-alt"></i>
            <span>Đăng Xuất</span>
        </a>
    </nav>
</aside>

<!-- Main Container -->
<div class="admin-container">
    <!-- Header -->
    <header class="admin-header">
        <h1 class="header-title">
            <?php echo isset($pageTitle) ? $pageTitle : 'Dashboard'; ?>
        </h1>
        
        <div class="header-actions">
            <a href="<?php echo APP_URL; ?>/" class="btn btn-outline-primary btn-sm" style="margin-right: 12px;" target="_blank" rel="noopener">
                <i class="fas fa-home"></i> Trang người dùng
            </a>
            <div class="user-info">
                <i class="fas fa-user-circle" style="font-size: 24px; color: #3498db;"></i>
                <div>
                    <div style="font-weight: 500; color: #2c3e50;">
                        <?php echo htmlspecialchars($currentUser['hoten'] ?? $currentUser['tendangnhap']); ?>
                    </div>
                    <small style="color: #7f8c8d;">
                        <?php echo $currentUser['loaithanhvien'] == 1 ? 'Quản Trị Viên' : 'Khách Hàng'; ?>
                    </small>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="admin-content">
