<?php
ob_start();
session_start();

// Disable cache for development
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

require_once('libs/config.php');

// Cập nhật link đăng nhập/đăng xuất
$link = '<a href="index.php?page=login" class="nav-item ">Đăng nhập</a>';
if (isset($_SESSION['username'])) {
    $link = '<a href="logout.php" class="nav-item ">Đăng xuất (' . htmlspecialchars($_SESSION['username']) . ')</a>';
    if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
        $link .= ' | <a href="admin/index_admin.php" class="nav-item ">Quản trị</a>';
    }
}

// Lấy danh sách loại sản phẩm
$categories = [];
try {
    $sql = "SELECT IDLSP, TENLOAI FROM LOAI_SP";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->execute();
        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Lỗi: " . $e->getMessage() . "</div>";
}

// Lấy sản phẩm nổi bật (ít nhất 6 sản phẩm)
$featured_products = [];
try {
    $sql = "SELECT IDSP, TENSP, GIANHAP, HINHSP FROM SAN_PHAM LIMIT 6";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->execute();
        $featured_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Lỗi: " . $e->getMessage() . "</div>";
}

// Đếm số lượng sản phẩm trong giỏ hàng
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}

// Xác định trang hiển thị
$allowed_pages = ['products', 'login', 'search', 'product_detail', 'logout', 'cart', 'checkout'];
$page = $_GET["page"] ?? "home";
if (!in_array($page, $allowed_pages)) {
    $page = "home";
}
$title = " Quản lý bán hàng Online";
$page_file = "";
if ($page == "home") {
    $page_file = "home.php";
    $title = " Trang chủ";
} elseif ($page == "products") {
    $page_file = "user/products.php";
    $title = " Danh sách sản phẩm";
} elseif ($page == "login") {
    $page_file = "login.php";
    $title = " Đăng nhập";
} elseif ($page == "search") {
    $page_file = "user/search.php";
    $title = " Tìm kiếm sản phẩm";
} elseif ($page == "product_detail") {
    $page_file = "user/product_detail.php";
    $title = " Chi tiết sản phẩm";
} elseif ($page == "cart") {
    $page_file = "user/cart.php";
    $title = " Giỏ hàng";
} elseif ($page == "checkout") {
    $page_file = "user/checkout.php";
    $title = " Thanh toán";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="THGV - Cửa hàng giày trực tuyến uy tín, cung cấp các sản phẩm chất lượng từ Nike, Adidas, Jordan, LaForce.">
    <meta name="keywords" content="giày, sneakers, Nike, Adidas, Jordan, LaForce, mua sắm trực tuyến">
    <meta name="author" content="THGV">
    <title><?php echo htmlspecialchars($title); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        header {
            background-color: #1a1a1a;
            color: white;
            padding: 10px 0;
            position: relative;
        }
        nav {
            background-color: #2c2c2c;
            padding: 10px 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        nav ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        nav ul li {
            margin: 0 15px;
        }
        nav ul li a {
            color: white;
            text-decoration: none;
            font-size: 16px;
        }
        nav ul li a:hover {
            color: #cccccc;
        }
        .content {
            padding: 20px;
            flex: 1;
        }
        .main {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        footer {
            background-color: #1a1a1a;
            color: white;
            text-align: center;
            padding: 10px 0;
            margin-top: auto;
        }
        .carousel-item img {
            object-fit: cover;
            height: 300px;
        }
        .product-card {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 20px;
            text-align: center;
            border-radius: 8px;
            transition: transform 0.2s;
        }
        .product-card:hover {
            transform: scale(1.03);
        }
        .product-card img {
            max-width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 5px;
        }
        .cart-icon {
            position: absolute;
            top: 15px;
            right: 20px;
            color: white;
            font-size: 18px;
        }
        .cart-icon span {
            background-color: #dc3545;
            border-radius: 50%;
            padding: 4px 8px;
            font-size: 12px;
        }
        .search-form {
            display: flex;
            align-items: center;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <header>
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div id="demo" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
                            <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
                            <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
                            <button type="button" data-bs-target="#demo" data-bs-slide-to="3"></button>
                        </div>
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="images/banner1.png" class="d-block w-100" alt="Banner 1">
                                <div class="carousel-caption">
                                    <h3>Giày đẹp – Giá tốt – Giao nhanh!</h3>
                                    <p>Bạn đã sẵn sàng nâng tầm phong cách chưa?</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img src="images/z6593374742082_ef1b4e5dafe3eb7b9a7d72c5d8d52774.jpg" class="d-block w-100" alt="Banner 2">
                                <div class="carousel-caption">
                                    <h3>Giày xịn – Dáng chuẩn – Deal đỉnh!</h3>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img src="images/z6593406856828_d44eef27317f747063681a5888b3a94b.jpg" class="d-block w-100" alt="Banner 3">
                                <div class="carousel-caption">
                                    <h3>Tự tin bắt đầu hành trình mới.</h3>
                                    <p>Cùng đôi giày dành riêng cho bạn.</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img src="images/z6593375846545_0821debc09490416393a80327e43ecc5.jpg" class="d-block w-100" alt="Banner 4">
                                <div class="carousel-caption">
                                    <h3>Chất lượng chính hãng</h3>
                                    <p>Chúng tôi hân hạnh phục vụ bạn!</p>
                                </div>
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="cart-icon">
                <a href="index.php?page=cart" style="color: white; text-decoration: none;">
                    🛒 Giỏ hàng <span><?php echo $cart_count; ?></span>
                </a>
            </div>
        </div>
    </header>
    <nav>
        <div class="container">
            <ul>
                <li><a href="index.php">Trang chủ</a></li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown">Sản phẩm</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="index.php?page=products">Danh sách sản phẩm</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown">Loại sản phẩm</a>
                    <ul class="dropdown-menu">
                        <?php foreach ($categories as $row): ?>
                            <li><a class="dropdown-item" href="index.php?page=products&idlsp=<?php echo $row['IDLSP']; ?>"><?php echo htmlspecialchars($row['TENLOAI']); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <li><a href="contact.php">Liên hệ</a></li>
                <li><?php echo $link; ?></li>
                <li class="search-form ms-3">
                    <form method="post" action="index.php?page=search" class="d-flex">
                        <input class="form-control me-2" type="search" name="search" placeholder="Tìm kiếm sản phẩm..." value="<?php echo isset($_POST['search']) ? htmlspecialchars($_POST['search']) : ''; ?>">
                        <button class="btn btn-primary">Tìm</button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>
    <main>
        <div class="container">
            <div class="content">
                <div class="main">
                    <?php if ($page == "home"): ?>
                        <h2>Sản phẩm nổi bật</h2>
                        <div class="row">
                            <?php foreach ($featured_products as $product): ?>
                                <div class="col-md-3">
                                    <div class="product-card">
                                        <img src="images/<?php echo htmlspecialchars($product['HINHSP']); ?>" alt="<?php echo htmlspecialchars($product['TENSP']); ?>">
                                        <h5><?php echo htmlspecialchars($product['TENSP']); ?></h5>
                                        <p><?php echo number_format($product['GIANHAP'], 0, ',', '.'); ?> VNĐ</p>
                                        <a href="index.php?page=product_detail&id=<?php echo $product['IDSP']; ?>" class="btn btn-primary">Xem chi tiết</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <?php
                        if (file_exists($page_file)) {
                            include($page_file);
                        } else {
                            echo "<div class='alert alert-danger'>Trang không tồn tại: $page_file</div>";
                        }
                        ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
    <footer>
        <div class="container">
            <p>© <?php echo date('Y'); ?> All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
<?php
ob_end_flush();
?>