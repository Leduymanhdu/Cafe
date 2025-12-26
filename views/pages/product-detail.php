<?php
require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../controllers/ProductController.php';
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../../models/Review.php';

$productController = new ProductController();
$reviewModel = new Review();
$db = new Database();

$productId = getQueryParam('id');
if (!$productId) {
    redirect(APP_URL . '/products.php');
}

$product = $productController->show($productId);
if (!$product) {
    redirect(APP_URL . '/products.php');
}

// Get reviews and stats
$reviews = $reviewModel->getProductReviews($productId);
$stats = $reviewModel->getProductRatingStats($productId);
$avgRating = $stats['avg_rating'] ? round($stats['avg_rating'], 1) : 0;
$totalReviews = $stats['total_reviews'] ?? 0;

// Check if user can review
$canReview = false;
$userData = null;
if (Session::isLoggedIn()) {
    $userSql = "SELECT id FROM taikhoan WHERE tendangnhap = :user";
    $userData = $db->fetchOne($userSql, ['user' => Session::getUser()]);
    if ($userData) {
        // Tạm thời cho phép tất cả user đăng nhập có thể review (để testing)
        // Sau này có thể bật lại kiểm tra đã mua hàng
        $canReview = true; 
        // $canReview = $reviewModel->canUserReview($productId, $userData['id']);
    }
}

include __DIR__ . '/../layouts/header.php';
?>

<main class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo APP_URL; ?>">Trang Chủ</a></li>
            <li class="breadcrumb-item"><a href="products.php">Sản Phẩm</a></li>
            <li class="breadcrumb-item active"><?php echo escape($product['tensp']); ?></li>
        </ol>
    </nav>

    <div class="row">
        <!-- Product Images -->
        <div class="col-md-5 mb-4">
            <?php if (!empty($product['img1'])): ?>
                <img src="<?php echo UPLOAD_URL . escape($product['img1']); ?>" 
                     alt="<?php echo escape($product['tensp']); ?>"
                     class="img-fluid mb-3" style="max-height: 400px; object-fit: cover; border-radius: 8px;">
            <?php endif; ?>
        </div>

        <!-- Product Info -->
        <div class="col-md-7">
            <!-- Category -->
            <small class="text-muted">
                <i class="fas fa-tag"></i> <?php echo escape($product['tennhom'] ?? 'Chưa phân loại'); ?>
            </small>

            <!-- Title -->
            <h1 class="mt-2 mb-3"><?php echo escape($product['tensp']); ?></h1>

            <!-- Rating -->
            <div class="mb-3">
                <?php
                $fullStars = floor($avgRating);
                $halfStar = ($avgRating - $fullStars) >= 0.5;
                for ($i = 0; $i < $fullStars; $i++): ?>
                    <i class="fas fa-star text-warning"></i>
                <?php endfor; ?>
                <?php if ($halfStar): ?>
                    <i class="fas fa-star-half-alt text-warning"></i>
                <?php endif; ?>
                <?php for ($i = 0; $i < (5 - ceil($avgRating)); $i++): ?>
                    <i class="far fa-star text-warning"></i>
                <?php endfor; ?>
                <span class="ms-2"><?php echo $avgRating; ?>/5 (<?php echo $totalReviews; ?> đánh giá)</span>
            </div>

            <!-- Price -->
            <div class="mb-4">
                <h3 class="text-danger"><?php echo formatPrice($product['dongiamoi']); ?></h3>
                <?php if (!empty($product['dongiagoc']) && $product['dongiagoc'] > $product['dongiamoi']): ?>
                    <p class="text-muted">
                        <s><?php echo formatPrice($product['dongiagoc']); ?></s>
                        <span class="badge bg-warning">
                            -<?php echo round((1 - $product['dongiamoi']/$product['dongiagoc']) * 100); ?>%
                        </span>
                    </p>
                <?php endif; ?>
            </div>

            <!-- Description -->
            <div class="mb-4">
                <h5>Mô Tả</h5>
                <p><?php echo nl2br(escape($product['mota'] ?? '')); ?></p>
            </div>

            <!-- Details -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <p><strong>Xuất Xứ:</strong> <?php echo escape($product['xuatxu'] ?? 'N/A'); ?></p>
                    <p><strong>Kích Thước:</strong> <?php echo escape($product['kichthuoc'] ?? 'N/A'); ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Loại Giày:</strong> <?php echo escape($product['giongloai'] ?? 'N/A'); ?></p>
                    <p><strong>Tình Trạng:</strong> Mới 100%</p>
                </div>
            </div>

            <!-- Add to Cart -->
            <form method="POST" action="<?php echo APP_URL; ?>/handlers/add-to-cart.php" class="mb-4">
                <input type="hidden" name="product_id" value="<?php echo $productId; ?>">
                <input type="hidden" name="referer" value="<?php echo $_SERVER['REQUEST_URI']; ?>">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="quantity" class="form-label">Số Lượng:</label>
                        <input type="number" id="quantity" name="quantity" min="1" value="1" class="form-control">
                    </div>
                </div>
                <button type="submit" class="btn btn-danger btn-lg">
                    <i class="fas fa-shopping-cart"></i> Thêm Vào Giỏ Hàng
                </button>
                <button type="button" class="btn btn-outline-primary btn-lg ms-2">
                    <i class="fas fa-heart"></i> Yêu Thích
                </button>
            </form>

            <!-- Share -->
            <div>
                <p>Chia sẻ:</p>
                <a href="#" class="btn btn-sm btn-outline-primary"><i class="fab fa-facebook"></i></a>
                <a href="#" class="btn btn-sm btn-outline-info"><i class="fab fa-twitter"></i></a>
                <a href="#" class="btn btn-sm btn-outline-danger"><i class="fab fa-pinterest"></i></a>
            </div>
        </div>
    </div>

    <!-- Additional Info & Reviews -->
    <div class="row mt-5">
        <div class="col-12">
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="description-tab" data-bs-toggle="tab" data-bs-target="#description" type="button" role="tab">
                        <i class="fas fa-align-left"></i> Mô Tả Chi Tiết
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab">
                        <i class="fas fa-star"></i> Đánh Giá (<?php echo $totalReviews; ?>)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="care-tab" data-bs-toggle="tab" data-bs-target="#care" type="button" role="tab">
                        <i class="fas fa-heart"></i> Điều Kiện Chăm Sóc
                    </button>
                </li>
            </ul>

            <div class="tab-content mt-4 p-4 border border-top-0">
                <div id="description" class="tab-pane fade">
                    <h5 class="mb-3">Thông Tin Chi Tiết</h5>
                    <p><?php echo nl2br(escape($product['mota'] ?? 'Không có thông tin')); ?></p>
                </div>

                <div id="reviews" class="tab-pane fade show active">
                    <!-- Review Stats -->
                    <?php if ($totalReviews > 0): ?>
                        <div class="row mb-4">
                            <div class="col-md-3 text-center border-end">
                                <h2 class="display-4 mb-0"><?php echo $avgRating; ?></h2>
                                <div class="text-warning mb-2">
                                    <?php for ($i = 0; $i < floor($avgRating); $i++): ?>
                                        <i class="fas fa-star"></i>
                                    <?php endfor; ?>
                                </div>
                                <small class="text-muted"><?php echo $totalReviews; ?> đánh giá</small>
                            </div>
                            <div class="col-md-5">
                                <?php for ($star = 5; $star >= 1; $star--): 
                                    $count = $stats[['one_star', 'two_star', 'three_star', 'four_star', 'five_star'][5-$star]];
                                    $percent = $totalReviews > 0 ? round(($count / $totalReviews) * 100) : 0;
                                ?>
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="me-2"><?php echo $star; ?> <i class="fas fa-star text-warning"></i></span>
                                        <div class="progress flex-grow-1 me-2" style="height: 10px;">
                                            <div class="progress-bar bg-warning" style="width: <?php echo $percent; ?>%"></div>
                                        </div>
                                        <span class="text-muted" style="min-width: 40px;"><?php echo $count; ?></span>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Write Review -->
                    <?php if ($canReview): ?>
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="card-title"><i class="fas fa-edit"></i> Viết Đánh Giá</h5>
                                <form id="reviewForm">
                                    <input type="hidden" name="sanpham_id" value="<?php echo $productId; ?>">
                                    <div class="mb-3">
                                        <label class="form-label">Đánh giá của bạn <span class="text-danger">*</span></label>
                                        <div class="rating-input">
                                            <input type="radio" name="so_sao" value="5" id="star5">
                                            <label for="star5"><i class="fas fa-star"></i></label>
                                            <input type="radio" name="so_sao" value="4" id="star4">
                                            <label for="star4"><i class="fas fa-star"></i></label>
                                            <input type="radio" name="so_sao" value="3" id="star3">
                                            <label for="star3"><i class="fas fa-star"></i></label>
                                            <input type="radio" name="so_sao" value="2" id="star2">
                                            <label for="star2"><i class="fas fa-star"></i></label>
                                            <input type="radio" name="so_sao" value="1" id="star1">
                                            <label for="star1"><i class="fas fa-star"></i></label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Tiêu đề</label>
                                        <input type="text" name="tieu_de" class="form-control" placeholder="Tóm tắt đánh giá của bạn">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Nội dung <span class="text-danger">*</span></label>
                                        <textarea name="noi_dung" class="form-control" rows="4" required placeholder="Chia sẻ trải nghiệm của bạn..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-paper-plane"></i> Gửi Đánh Giá
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php elseif (Session::isLoggedIn()): ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Bạn cần mua sản phẩm này để có thể đánh giá.
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-sign-in-alt"></i> Vui lòng <a href="<?php echo APP_URL; ?>/login.php">đăng nhập</a> để đánh giá sản phẩm.
                        </div>
                    <?php endif; ?>
                    
                    <!-- Review List -->
                    <h5 class="mb-3">Đánh Giá Từ Khách Hàng</h5>
                    <?php if (empty($reviews)): ?>
                        <p class="text-muted">Chưa có đánh giá nào. Hãy là người đầu tiên!</p>
                    <?php else: ?>
                        <?php foreach ($reviews as $review): 
                            // Kiểm tra xem review này có phải của user hiện tại không
                            $isMyReview = false;
                            if ($userData && isset($userData['id']) && isset($review['user_id']) && $review['user_id'] == $userData['id']) {
                                $isMyReview = true;
                            }
                            $reviewId = $review['id'] ?? 0;
                            
                            // DEBUG - Xóa sau khi test xong
                            echo "<!-- DEBUG: userData ID: " . ($userData['id'] ?? 'NULL') . " | Review user_id: " . ($review['user_id'] ?? 'NULL') . " | isMyReview: " . ($isMyReview ? 'TRUE' : 'FALSE') . " -->";
                        ?>
                            <div class="card mb-3 review-item" data-review-id="<?php echo $reviewId; ?>">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between mb-2">
                                        <div class="flex-grow-1">
                                            <strong><?php echo escape($review['tenkh'] ?? $review['tendangnhap']); ?></strong>
                                            <?php if ($isMyReview): ?>
                                                <span class="badge bg-primary ms-2">Đánh giá của bạn</span>
                                            <?php endif; ?>
                                            <div class="text-warning review-stars-display">
                                                <?php for ($i = 0; $i < $review['so_sao']; $i++): ?>
                                                    <i class="fas fa-star"></i>
                                                <?php endfor; ?>
                                                <?php for ($i = $review['so_sao']; $i < 5; $i++): ?>
                                                    <i class="far fa-star"></i>
                                                <?php endfor; ?>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-start gap-2">
                                            <small class="text-muted"><?php echo formatDate($review['created_at']); ?></small>
                                            <?php if ($isMyReview): ?>
                                                <div class="btn-group-vertical btn-group-sm">
                                                    <button class="btn btn-outline-primary btn-sm edit-my-review-btn" title="Sửa">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class="btn btn-outline-danger btn-sm delete-my-review-btn" title="Xóa">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    
                                    <!-- Display Mode -->
                                    <div class="review-display-mode">
                                        <?php if ($review['tieu_de']): ?>
                                            <h6><?php echo escape($review['tieu_de']); ?></h6>
                                        <?php endif; ?>
                                        <p class="mb-0"><?php echo nl2br(escape($review['noi_dung'])); ?></p>
                                    </div>
                                    
                                    <!-- Edit Mode (Hidden) -->
                                    <?php if ($isMyReview): ?>
                                        <div class="review-edit-mode" style="display: none;">
                                            <div class="mb-3">
                                                <label class="form-label">Đánh giá của bạn</label>
                                                <div class="rating-input-inline">
                                                    <?php for ($star = 5; $star >= 1; $star--): ?>
                                                        <input type="radio" name="edit_star_<?php echo $reviewId; ?>" 
                                                               value="<?php echo $star; ?>" 
                                                               id="edit_s<?php echo $star; ?>_<?php echo $reviewId; ?>"
                                                               <?php echo ($review['so_sao'] == $star) ? 'checked' : ''; ?>>
                                                        <label for="edit_s<?php echo $star; ?>_<?php echo $reviewId; ?>">
                                                            <i class="fas fa-star"></i>
                                                        </label>
                                                    <?php endfor; ?>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Tiêu đề</label>
                                                <input type="text" class="form-control edit-review-title" 
                                                       value="<?php echo escape($review['tieu_de'] ?? ''); ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Nội dung</label>
                                                <textarea class="form-control edit-review-content" rows="4"><?php echo escape($review['noi_dung']); ?></textarea>
                                            </div>
                                            <button type="button" class="btn btn-primary btn-sm save-review-edit-btn">
                                                <i class="fas fa-save"></i> Lưu
                                            </button>
                                            <button type="button" class="btn btn-secondary btn-sm cancel-review-edit-btn">
                                                Hủy
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div id="care" class="tab-pane fade">
                    <h5 class="mb-3">Hướng Dẫn Chăm Sóc</h5>
                    <p><?php echo nl2br(escape($product['dieukienchamsoc'] ?? 'Không có thông tin')); ?></p>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
/* ============================================
   COFFEE SHOP MODERN THEME - PRODUCT DETAIL
   ============================================ */

/* Color Palette - Coffee Theme */
:root {
    --coffee-primary: #6F4E37;      /* Coffee Brown */
    --coffee-secondary: #A67C52;     /* Light Coffee */
    --coffee-accent: #D4A574;        /* Caramel */
    --coffee-light: #F5E6D3;         /* Cream */
    --coffee-dark: #3E2723;          /* Dark Roast */
    --coffee-gold: #C9A86A;          /* Gold accent */
    --shadow-soft: 0 2px 15px rgba(111, 78, 55, 0.08);
    --shadow-hover: 0 8px 25px rgba(111, 78, 55, 0.15);
}

/* Main Container Styling */
main.container {
    max-width: 1200px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Breadcrumb Enhancement */
.breadcrumb {
    background: var(--coffee-light);
    padding: 12px 20px;
    border-radius: 8px;
    border-left: 4px solid var(--coffee-primary);
}

.breadcrumb-item a {
    color: var(--coffee-primary);
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s;
}

.breadcrumb-item a:hover {
    color: var(--coffee-secondary);
}

.breadcrumb-item.active {
    color: var(--coffee-dark);
    font-weight: 600;
}

/* Product Image Container */
.col-md-5 img {
    border-radius: 16px !important;
    box-shadow: var(--shadow-soft);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 3px solid var(--coffee-light);
}

.col-md-5 img:hover {
    transform: scale(1.02);
    box-shadow: var(--shadow-hover);
}

/* Category Badge */
.col-md-7 small.text-muted {
    background: linear-gradient(135deg, var(--coffee-light) 0%, var(--coffee-accent) 100%);
    padding: 8px 16px;
    border-radius: 20px;
    display: inline-block;
    color: var(--coffee-dark) !important;
    font-weight: 600;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
}

/* Product Title */
h1 {
    color: var(--coffee-dark);
    font-weight: 700;
    font-size: 2.2rem;
    letter-spacing: -0.5px;
    margin-top: 15px !important;
}

/* Rating Stars */
.fas.fa-star, .fas.fa-star-half-alt {
    color: var(--coffee-gold) !important;
    font-size: 1.2rem;
    text-shadow: 0 1px 2px rgba(0,0,0,0.1);
}

.far.fa-star {
    color: #ddd !important;
}

/* Price Styling */
h3.text-danger {
    color: var(--coffee-primary) !important;
    font-size: 2.5rem;
    font-weight: 800;
    margin-bottom: 10px;
}

.text-muted s {
    color: #999 !important;
    font-size: 1.3rem;
}

.badge.bg-warning {
    background: linear-gradient(135deg, #ff6b6b 0%, #ff4757 100%) !important;
    padding: 6px 12px;
    font-size: 0.9rem;
    font-weight: 600;
}

/* Description & Details */
h5 {
    color: var(--coffee-dark);
    font-weight: 700;
    border-bottom: 3px solid var(--coffee-accent);
    padding-bottom: 8px;
    margin-bottom: 15px;
    display: inline-block;
}

.row.mb-4 p {
    line-height: 1.8;
    color: #555;
}

.row.mb-4 p strong {
    color: var(--coffee-primary);
    font-weight: 600;
}

/* Buttons - Coffee Theme */
.btn-danger, .btn-primary {
    background: linear-gradient(135deg, var(--coffee-primary) 0%, var(--coffee-secondary) 100%);
    border: none;
    padding: 12px 32px;
    font-weight: 600;
    letter-spacing: 0.5px;
    border-radius: 8px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(111, 78, 55, 0.25);
}

.btn-danger:hover, .btn-primary:hover {
    background: linear-gradient(135deg, var(--coffee-dark) 0%, var(--coffee-primary) 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(111, 78, 55, 0.35);
}

.btn-outline-primary {
    border: 2px solid var(--coffee-primary);
    color: var(--coffee-primary);
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.btn-outline-primary:hover {
    background: var(--coffee-primary);
    color: white;
    transform: translateY(-2px);
}

.btn-outline-danger {
    border-color: var(--coffee-secondary);
    color: var(--coffee-secondary);
}

.btn-outline-danger:hover {
    background: var(--coffee-secondary);
    border-color: var(--coffee-secondary);
}

.btn-outline-info {
    border-color: var(--coffee-accent);
    color: var(--coffee-accent);
}

.btn-outline-info:hover {
    background: var(--coffee-accent);
    border-color: var(--coffee-accent);
}

/* Quantity Input */
input[type="number"].form-control {
    border: 2px solid var(--coffee-light);
    border-radius: 8px;
    padding: 10px;
    font-weight: 600;
    color: var(--coffee-dark);
    transition: border-color 0.3s;
}

input[type="number"].form-control:focus {
    border-color: var(--coffee-primary);
    box-shadow: 0 0 0 0.2rem rgba(111, 78, 55, 0.15);
}

/* Tabs Enhancement */
.nav-tabs {
    border-bottom: 3px solid var(--coffee-light);
}

.nav-tabs .nav-link {
    border: none;
    color: var(--coffee-secondary);
    font-weight: 600;
    padding: 12px 24px;
    transition: all 0.3s ease;
    border-radius: 8px 8px 0 0;
    margin-right: 5px;
}

.nav-tabs .nav-link:hover {
    background: var(--coffee-light);
    color: var(--coffee-primary);
}

.nav-tabs .nav-link.active {
    background: linear-gradient(135deg, var(--coffee-primary) 0%, var(--coffee-secondary) 100%);
    color: white;
    border: none;
    box-shadow: var(--shadow-soft);
}

.tab-content {
    background: #ffffff;
    border: 2px solid var(--coffee-light) !important;
    border-radius: 0 8px 8px 8px;
    box-shadow: var(--shadow-soft);
}

/* Review Stats Box */
.border-end {
    border-right: 2px solid var(--coffee-light) !important;
}

.display-4 {
    color: var(--coffee-primary);
    font-weight: 800;
}

/* Progress Bars */
.progress {
    background-color: var(--coffee-light);
    border-radius: 10px;
}

.progress-bar.bg-warning {
    background: linear-gradient(90deg, var(--coffee-gold) 0%, var(--coffee-accent) 100%) !important;
}

/* Card Enhancements */
.card {
    border: none;
    border-radius: 12px;
    box-shadow: var(--shadow-soft);
    transition: all 0.3s ease;
    overflow: hidden;
}

.card:hover {
    box-shadow: var(--shadow-hover);
    transform: translateY(-2px);
}

.card-body {
    padding: 24px;
}

.card-title {
    color: var(--coffee-dark);
    font-weight: 700;
    font-size: 1.3rem;
    margin-bottom: 20px;
}

/* Review Items */
.review-item {
    border-left: 4px solid var(--coffee-accent);
    background: linear-gradient(to right, var(--coffee-light) 0%, #ffffff 10%);
}

.review-item .badge.bg-primary {
    background: linear-gradient(135deg, var(--coffee-gold) 0%, var(--coffee-accent) 100%) !important;
    color: var(--coffee-dark);
    font-weight: 600;
}

.review-stars-display .fas.fa-star {
    color: var(--coffee-gold) !important;
}

/* Form Controls */
.form-control, .form-select {
    border: 2px solid var(--coffee-light);
    border-radius: 8px;
    padding: 10px 16px;
    transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
    border-color: var(--coffee-primary);
    box-shadow: 0 0 0 0.2rem rgba(111, 78, 55, 0.15);
}

.form-label {
    color: var(--coffee-dark);
    font-weight: 600;
    margin-bottom: 8px;
}

/* Rating Input Stars */
.rating-input {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
    gap: 8px;
}

.rating-input input[type="radio"] {
    display: none;
}

.rating-input label {
    cursor: pointer;
    font-size: 2.5rem;
    color: #ddd;
    transition: all 0.2s ease;
    text-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.rating-input label:hover,
.rating-input label:hover ~ label {
    color: var(--coffee-gold);
    transform: scale(1.1);
}

.rating-input input[type="radio"]:checked ~ label {
    color: var(--coffee-gold);
}

/* Rating Input Inline for Edit */
.rating-input-inline {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
    gap: 6px;
}

.rating-input-inline input[type="radio"] {
    display: none;
}

.rating-input-inline label {
    cursor: pointer;
    font-size: 1.8rem;
    color: #ddd;
    transition: all 0.2s ease;
}

.rating-input-inline label:hover,
.rating-input-inline label:hover ~ label {
    color: var(--coffee-gold);
    transform: scale(1.1);
}

.rating-input-inline input[type="radio"]:checked ~ label {
    color: var(--coffee-gold);
}

/* Button Groups */
.btn-group-vertical .btn {
    padding: 0.4rem 0.6rem;
    font-size: 0.9rem;
    border-radius: 6px;
    margin-bottom: 4px;
}

.btn-group-vertical .btn-outline-primary {
    border-color: var(--coffee-secondary);
    color: var(--coffee-secondary);
}

.btn-group-vertical .btn-outline-primary:hover {
    background: var(--coffee-secondary);
    color: white;
}

.btn-group-vertical .btn-outline-danger:hover {
    background: #dc3545;
    color: white;
}

/* Alerts */
.alert-info {
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    border: none;
    border-left: 4px solid #2196f3;
    border-radius: 8px;
    color: #0d47a1;
}

.alert-warning {
    background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
    border: none;
    border-left: 4px solid #ff9800;
    border-radius: 8px;
    color: #e65100;
}

/* Review Display/Edit Modes */
.review-display-mode h6 {
    color: var(--coffee-primary);
    font-weight: 700;
    margin-bottom: 10px;
}

.review-display-mode p {
    color: #555;
    line-height: 1.7;
}

/* Small Text Enhancements */
small.text-muted {
    color: #888 !important;
    font-size: 0.9rem;
}

/* Smooth Transitions */
* {
    transition: all 0.3s ease;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    h1 {
        font-size: 1.8rem;
    }
    
    h3.text-danger {
        font-size: 2rem;
    }
    
    .btn-lg {
        padding: 10px 20px;
        font-size: 1rem;
    }
}
</style>

<script>
// Review Form Submission
document.addEventListener('DOMContentLoaded', function() {
    const reviewForm = document.getElementById('reviewForm');
    if (reviewForm) {
        let isSubmitting = false; // Ngăn submit nhiều lần
        
        reviewForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Ngăn submit nếu đang xử lý
            if (isSubmitting) {
                console.log('Form đang được xử lý...');
                return;
            }
            
            const formData = new FormData(this);
            const selectedRating = formData.get('so_sao');
            
            if (!selectedRating) {
                alert('Vui lòng chọn số sao đánh giá');
                return;
            }
            
            // Vô hiệu hóa nút submit
            isSubmitting = true;
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang gửi...';
            
            console.log('Submitting review...', {
                sanpham_id: formData.get('sanpham_id'),
                so_sao: selectedRating,
                tieu_de: formData.get('tieu_de'),
                noi_dung: formData.get('noi_dung')
            });
            
            fetch('<?php echo APP_URL; ?>/api/user/add-review.php', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.success) {
                    alert('✓ ' + data.message);
                    location.reload();
                } else {
                    alert('✗ ' + data.message);
                    // Kích hoạt lại nút submit nếu lỗi
                    isSubmitting = false;
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Lỗi kết nối: ' + error);
                // Kích hoạt lại nút submit nếu lỗi
                isSubmitting = false;
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        });
    }
    
    // Edit My Review
    document.querySelectorAll('.edit-my-review-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const reviewItem = this.closest('.review-item');
            reviewItem.querySelector('.review-display-mode').style.display = 'none';
            reviewItem.querySelector('.review-edit-mode').style.display = 'block';
            reviewItem.querySelector('.review-stars-display').style.display = 'none';
            this.closest('.btn-group-vertical').style.display = 'none';
        });
    });
    
    // Cancel Edit My Review
    document.querySelectorAll('.cancel-review-edit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const reviewItem = this.closest('.review-item');
            reviewItem.querySelector('.review-display-mode').style.display = 'block';
            reviewItem.querySelector('.review-edit-mode').style.display = 'none';
            reviewItem.querySelector('.review-stars-display').style.display = 'block';
            reviewItem.querySelector('.btn-group-vertical').style.display = 'flex';
        });
    });
    
    // Save Edit My Review
    document.querySelectorAll('.save-review-edit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const reviewItem = this.closest('.review-item');
            const reviewId = reviewItem.dataset.reviewId;
            const editMode = reviewItem.querySelector('.review-edit-mode');
            
            const soSao = editMode.querySelector('input[name^="edit_star"]:checked')?.value;
            const tieuDe = editMode.querySelector('.edit-review-title').value;
            const noiDung = editMode.querySelector('.edit-review-content').value;
            
            if (!soSao || !noiDung.trim()) {
                alert('Vui lòng chọn số sao và nhập nội dung');
                return;
            }
            
            const formData = new FormData();
            formData.append('review_id', reviewId);
            formData.append('so_sao', soSao);
            formData.append('tieu_de', tieuDe);
            formData.append('noi_dung', noiDung);
            
            fetch('<?php echo APP_URL; ?>/api/user/update-review.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✓ ' + data.message);
                    location.reload();
                } else {
                    alert('✗ ' + data.message);
                }
            })
            .catch(error => {
                alert('Lỗi: ' + error);
            });
        });
    });
    
    // Delete My Review
    document.querySelectorAll('.delete-my-review-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            if (!confirm('Bạn có chắc muốn xóa đánh giá này?')) {
                return;
            }
            
            const reviewItem = this.closest('.review-item');
            const reviewId = reviewItem.dataset.reviewId;
            
            fetch('<?php echo APP_URL; ?>/api/user/delete-review.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ review_id: reviewId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✓ ' + data.message);
                    location.reload();
                } else {
                    alert('✗ ' + data.message);
                }
            })
            .catch(error => {
                alert('Lỗi: ' + error);
            });
        });
    });
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

