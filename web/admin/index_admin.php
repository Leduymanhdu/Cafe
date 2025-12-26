<?php
ob_start();
session_start();
require_once '../libs/config.php';

// Kiểm tra đăng nhập và vai trò admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php?page=login");
    exit();
}

// Link đăng xuất
$logout_link = '<a href="../index.php?page=logout" class="nav-item nav-link">Đăng xuất (' . htmlspecialchars($_SESSION['username']) . ')</a>';

// Cấu hình trang
$pages = [
    'list_sanpham' => ['file' => '../admin/list_sanpham.php', 'title' => 'Danh sách sản phẩm'],
    'add_sanpham' => ['file' => '../admin/add_sanpham.php', 'title' => 'Thêm sản phẩm'],
    'edit_sanpham' => ['file' => '../admin/edit_sanpham.php', 'title' => 'Cập nhật sản phẩm'],
];

// Xác định trang hiện tại
$page = $_GET['page'] ?? 'list_sanpham';
$idsp = $_REQUEST['id'] ?? '';
$page_info = $pages[$page] ?? $pages['list_sanpham'];
$page_file = ($page === 'edit_sanpham' && empty($idsp)) ? $pages['list_sanpham']['file'] : $page_info['file'];
$title = $page_info['title'];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?> - Quản lý bán hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; min-height: 100vh; display: flex; flex-direction: column; margin: 0; }
        header { background-color: #1a1a1a; color: white; padding: 15px 0; text-align: center; }
        nav { background-color: #2c2c2c; padding: 10px 0; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        nav ul { list-style: none; padding: 0; margin: 0; display: flex; justify-content: center; }
        nav ul li { margin: 0 15px; }
        nav ul li a { color: white; text-decoration: none; font-size: 16px; }
        nav ul li a:hover { color: #cccccc; }
        .sidebar { width: 250px; background-color: #f8f9fa; padding: 20px; min-height: calc(100vh - 120px); position: fixed; top: 80px; left: 0; border-right: 1px solid #ddd; }
        .sidebar .nav-link { color: #333; padding: 10px 15px; display: block; font-size: 16px; }
        .sidebar .nav-link:hover { background-color: #e9ecef; border-radius: 5px; }
        .content { margin-left: 270px; padding: 20px; flex: 1; }
        .main { background-color: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        footer { background-color: #1a1a1a; color: white; text-align: center; padding: 10px 0; margin-top: auto; }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <header>
        <div class="container">
            <h1>THGV - Trang quản trị</h1>
        </div>
    </header>
    <nav>
        <div class="container">
            <ul>
                <li><a href="../index.php">Trang chủ</a></li>
                <li><a href="#">Hỗ trợ</a></li>
                <li><?php echo $logout_link; ?></li>
            </ul>
        </div>
    </nav>
    <div class="container-fluid">
        <div class="row">
            <div class="sidebar">
                <h4>Menu Quản trị</h>
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link" href="?page=list_sanpham">Danh sách sản phẩm</a></li>
                    <li class="nav-item"><a class="nav-link" href="?page=add_sanpham">Thêm sản phẩm</a></li>
                    <li class="nav-item"><a class="nav-link" href="?page=edit_sanpham">Cập nhật sản phẩm</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Quản lý người dùng</a></li>
                </ul>
            </div>
            <div class="content">
                <div class="container">
                    <div class="col-12 badge bg-secondary text-start mb-3">
                        <h5 class="text-white pt-2"><?php echo htmlspecialchars($title); ?></h5>
                    </div>
                    <div class="main">
                        <?php
                        if (file_exists($page_file)) {
                            include $page_file;
                        } else {
                            echo "<div class='alert alert-danger'>Trang không tồn tại: $page_file</div>";
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <footer>
        <div class="container">
            <p>© <?php echo date('Y'); ?> All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
<?php
ob_end_flush();
$conn = null;
?>