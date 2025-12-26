<?php
require_once './core/Config.php';
require_once './core/Session.php';
require_once './includes/helpers.php';
require_once './controllers/ProductController.php';

$productController = new ProductController();
$featured = $productController->getHomepageProducts();
$categories = $productController->getCategories();

include './views/layouts/header.php';
?>

<style>
/* ============================================
   COFFEE SHOP MODERN THEME - HOMEPAGE
   ============================================ */

:root {
    --coffee-primary: #6F4E37;
    --coffee-secondary: #A67C52;
    --coffee-accent: #D4A574;
    --coffee-light: #F5E6D3;
    --coffee-dark: #3E2723;
    --coffee-gold: #C9A86A;
}

.hero-section {
    background: linear-gradient(135deg, #3E2723 0%, #6F4E37 50%, #A67C52 100%);
    padding: 120px 0;
    position: relative;
    overflow: hidden;
}

.hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120"><path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="rgba(255,255,255,0.05)"/></svg>') no-repeat bottom;
    background-size: cover;
    opacity: 0.5;
}

.hero-content {
    position: relative;
    z-index: 2;
}

.hero-title {
    font-size: 3.5rem;
    font-weight: 800;
    margin-bottom: 1.5rem;
    color: white;
    text-shadow: 2px 4px 8px rgba(0,0,0,0.3);
    letter-spacing: -1px;
    animation: fadeInUp 0.8s ease;
}

.hero-subtitle {
    font-size: 1.4rem;
    margin-bottom: 2.5rem;
    color: var(--coffee-light);
    line-height: 1.6;
    animation: fadeInUp 1s ease;
}

.hero-icon {
    font-size: 280px;
    opacity: 0.15;
    color: white;
    animation: float 3s ease-in-out infinite;
}

.btn-hero {
    background: white;
    color: var(--coffee-primary);
    padding: 16px 40px;
    font-size: 1.2rem;
    font-weight: 700;
    border-radius: 50px;
    border: none;
    box-shadow: 0 8px 24px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
    animation: fadeInUp 1.2s ease;
}

.btn-hero:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 32px rgba(0,0,0,0.3);
    background: var(--coffee-light);
    color: var(--coffee-dark);
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}

.section-title {
    font-size: 2.5rem;
    font-weight: 800;
    color: var(--coffee-dark);
    margin-bottom: 3rem;
    position: relative;
    display: inline-block;
    padding-bottom: 15px;
}

.section-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, var(--coffee-primary), var(--coffee-gold));
    border-radius: 2px;
}

.section-title i {
    color: var(--coffee-gold);
    margin-right: 10px;
}

.product-card {
    border: none;
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 4px 16px rgba(111, 78, 55, 0.1);
    background: white;
}

.product-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 16px 40px rgba(111, 78, 55, 0.2);
}

.product-image-wrapper {
    height: 280px;
    background: linear-gradient(135deg, var(--coffee-light) 0%, #fff 100%);
    position: relative;
    overflow: hidden;
}

.product-image-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.product-card:hover .product-image-wrapper img {
    transform: scale(1.1);
}

.product-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: linear-gradient(135deg, #ff6b6b 0%, #ff4757 100%);
    color: white;
    padding: 8px 16px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.85rem;
    box-shadow: 0 4px 12px rgba(255, 71, 87, 0.3);
    animation: pulse 2s ease infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.product-card-body {
    padding: 24px;
}

.product-title {
    height: 56px;
    overflow: hidden;
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--coffee-dark);
    margin-bottom: 12px;
    line-height: 1.4;
}

.product-price {
    color: var(--coffee-primary);
    font-size: 1.6rem;
    font-weight: 800;
    margin-bottom: 16px;
}

.btn-view-detail {
    background: linear-gradient(135deg, var(--coffee-primary) 0%, var(--coffee-secondary) 100%);
    color: white;
    border: none;
    padding: 10px 24px;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(111, 78, 55, 0.2);
}

.btn-view-detail:hover {
    background: linear-gradient(135deg, var(--coffee-dark) 0%, var(--coffee-primary) 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(111, 78, 55, 0.35);
    color: white;
}

.btn-view-all {
    background: transparent;
    border: 3px solid var(--coffee-primary);
    color: var(--coffee-primary);
    padding: 14px 48px;
    font-size: 1.1rem;
    font-weight: 700;
    border-radius: 50px;
    transition: all 0.3s ease;
}

.btn-view-all:hover {
    background: var(--coffee-primary);
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(111, 78, 55, 0.3);
}

.category-card {
    border: none;
    border-radius: 16px;
    transition: all 0.3s ease;
    background: white;
    box-shadow: 0 4px 16px rgba(111, 78, 55, 0.08);
    cursor: pointer;
}

.category-card:hover {
    transform: translateY(-8px) rotate(2deg);
    box-shadow: 0 12px 32px rgba(111, 78, 55, 0.15);
    background: linear-gradient(135deg, var(--coffee-light) 0%, white 100%);
}

.category-card-body {
    padding: 40px 20px;
}

.category-icon {
    font-size: 3.5rem;
    color: var(--coffee-primary);
    margin-bottom: 15px;
    transition: all 0.3s ease;
}

.category-card:hover .category-icon {
    transform: scale(1.2);
    color: var(--coffee-gold);
}

.category-title {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--coffee-dark);
    margin-bottom: 15px;
}

.btn-category {
    background: transparent;
    border: 2px solid var(--coffee-secondary);
    color: var(--coffee-secondary);
    padding: 8px 24px;
    border-radius: 20px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.category-card:hover .btn-category {
    background: var(--coffee-secondary);
    color: white;
    transform: scale(1.05);
}

.info-section {
    background: linear-gradient(135deg, var(--coffee-light) 0%, #fff 100%);
}

.info-box {
    text-align: center;
    padding: 30px 20px;
    transition: all 0.3s ease;
}

.info-box:hover {
    transform: translateY(-8px);
}

.info-icon {
    font-size: 3.5rem;
    color: var(--coffee-primary);
    margin-bottom: 20px;
    transition: all 0.3s ease;
}

.info-box:hover .info-icon {
    transform: rotate(360deg);
    color: var(--coffee-gold);
}

.info-icon.danger {
    color: #dc3545;
}

.info-title {
    font-size: 1.4rem;
    font-weight: 700;
    color: var(--coffee-dark);
    margin-top: 20px;
    margin-bottom: 10px;
}

.info-text {
    color: #666;
    font-size: 1rem;
    line-height: 1.6;
}

/* Responsive */
@media (max-width: 768px) {
    .hero-title {
        font-size: 2.2rem;
    }
    
    .hero-subtitle {
        font-size: 1.1rem;
    }
    
    .hero-icon {
        font-size: 150px;
    }
    
    .section-title {
        font-size: 2rem;
    }
}
</style>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="hero-title">
                    Cà Phê Nguyên Chất
                </h1>
                <p class="hero-subtitle">
                    Khám phá hương vị cà phê đặc biệt từ những hạt cà phê chọn lọc kỹ lưỡng
                </p>
                <a href="<?php echo APP_URL; ?>/views/pages/products.php" class="btn btn-hero">
                    <i class="fas fa-coffee"></i> Đặt Hàng Ngay
                </a>
            </div>
            <div class="col-md-6 text-center">
                <i class="fas fa-mug-hot hero-icon"></i>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5" style="background: #f8f9fa;">
    <div class="container">
        <div class="text-center">
            <h2 class="section-title">
                <i class="fas fa-star"></i> Cà Phê Đặc Biệt
            </h2>
        </div>

        <div class="row g-4">
            <?php foreach ($featured as $product): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card product-card h-100">
                        <div class="product-image-wrapper">
                            <?php if (!empty($product['img1'])): ?>
                                <img src="<?php echo UPLOAD_URL . escape($product['img1']); ?>" 
                                     alt="<?php echo escape($product['tensp']); ?>">
                            <?php endif; ?>
                            <span class="product-badge">
                                <i class="fas fa-star"></i> Nổi Bật
                            </span>
                        </div>
                        <div class="card-body product-card-body">
                            <h5 class="product-title">
                                <?php echo escape(substr($product['tensp'], 0, 50)); ?>
                            </h5>
                            <p class="product-price">
                                <?php echo formatPrice($product['dongiamoi']); ?>
                            </p>
                            <a href="<?php echo APP_URL; ?>/views/pages/product-detail.php?id=<?php echo $product['masp']; ?>" 
                               class="btn btn-view-detail w-100">
                                <i class="fas fa-eye"></i> Xem Chi Tiết
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5">
            <a href="<?php echo APP_URL; ?>/views/pages/products.php" class="btn btn-view-all">
                Xem Tất Cả Sản Phẩm <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Categories -->
<section class="py-5">
    <div class="container">
        <div class="text-center">
            <h2 class="section-title">
                <i class="fas fa-list"></i> Loại Cà Phê
            </h2>
        </div>

        <div class="row g-4">
            <?php foreach ($categories as $category): ?>
                <div class="col-md-6 col-lg-3">
                    <a href="<?php echo APP_URL; ?>/views/pages/products.php?category=<?php echo $category['id']; ?>" 
                       style="text-decoration: none;">
                        <div class="card category-card text-center">
                            <div class="card-body category-card-body">
                                <div class="category-icon">
                                    <i class="fas fa-coffee"></i>
                                </div>
                                <p class="category-title"><?php echo escape($category['tennhom']); ?></p>
                                <span class="btn btn-category">
                                    Khám Phá <i class="fas fa-arrow-right ms-1"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Info Section -->
<section class="py-5 info-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="info-box">
                    <div class="info-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h5 class="info-title">Giao Hàng Nhanh</h5>
                    <p class="info-text">Freeship đơn hàng trên 200k<br>Giao hàng nhanh chóng toàn quốc</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-box">
                    <div class="info-icon">
                        <i class="fas fa-coffee"></i>
                    </div>
                    <h5 class="info-title">Hàng Chính Hãng</h5>
                    <p class="info-text">100% hàng chính hãng<br>Từ các thương hiệu uy tín</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-box">
                    <div class="info-icon danger">
                        <i class="fas fa-undo"></i>
                    </div>
                    <h5 class="info-title">Đổi Trả Dễ Dàng</h5>
                    <p class="info-text">Đổi trả miễn phí trong 30 ngày<br>Không cần lý do</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include './views/layouts/footer.php'; ?>