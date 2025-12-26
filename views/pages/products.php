<?php
require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../controllers/ProductController.php';

$productController = new ProductController();
$page = getQueryParam('page', 1);
$categoryId = getQueryParam('category', null);

// Lấy sản phẩm theo category nếu có
if ($categoryId) {
    $data = $productController->getByCategory($categoryId, $page);
    $categoryName = $data['category_name'] ?? 'Sản Phẩm';
    $pageTitle = $categoryName;
} else {
    $data = $productController->index($page);
    $pageTitle = 'Tất Cả Sản Phẩm';
}

include __DIR__ . '/../layouts/header.php';
?>

<!-- Main Content -->
<main class="container-fluid py-5">
    <div class="container">
        <h2 class="mb-4">
            <i class="fas fa-coffee"></i> <?php echo escape($pageTitle); ?>
        </h2>

        <!-- Products Grid -->
        <div class="row g-4">
            <?php if (!empty($data['products'])): ?>
                <?php foreach ($data['products'] as $product): ?>
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="card h-100 product-card" style="border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: 0.3s;">
                            <!-- Product Image -->
                            <div class="position-relative overflow-hidden" style="height: 250px; background: #f0f0f0;">
                                <?php if (!empty($product['img1'])): ?>
                                    <img src="<?php echo UPLOAD_URL . escape($product['img1']); ?>" 
                                         alt="<?php echo escape($product['tensp']); ?>"
                                         class="card-img-top" style="height: 100%; object-fit: cover;">
                                <?php else: ?>
                                    <div class="d-flex align-items-center justify-content-center h-100 bg-light">
                                        <i class="fas fa-image text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($product['diemnoibat'])): ?>
                                    <span class="badge bg-danger position-absolute" style="top: 10px; right: 10px;">
                                        <i class="fas fa-star"></i> Nổi bật
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="card-body">
                                <!-- Category -->
                                <small class="text-muted">
                                    <i class="fas fa-tag"></i> <?php echo escape($product['tennhom'] ?? 'Chưa phân loại'); ?>
                                </small>

                                <!-- Product Name -->
                                <h5 class="card-title mt-2 text-truncate" title="<?php echo escape($product['tensp']); ?>">
                                    <?php echo escape(substr($product['tensp'], 0, 40)); ?>...
                                </h5>

                                <!-- Price -->
                                <div class="mb-3">
                                    <?php if (!empty($product['dongiagoc']) && $product['dongiagoc'] > $product['dongiamoi']): ?>
                                        <span class="text-muted text-decoration-line-through">
                                            <?php echo formatPrice($product['dongiagoc']); ?>
                                        </span>
                                    <?php endif; ?>
                                    <h5 class="text-danger">
                                        <?php echo formatPrice($product['dongiamoi']); ?>
                                    </h5>
                                </div>

                                <!-- Buttons -->
                                <div class="d-grid gap-2">
                                    <a href="<?php echo APP_URL; ?>/product-detail.php?id=<?php echo $product['masp']; ?>" 
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye"></i> Xem Chi Tiết
                                    </a>
                                    <button class="btn btn-danger btn-sm add-to-cart-btn" 
                                            data-product-id="<?php echo $product['masp']; ?>">
                                        <i class="fas fa-shopping-cart"></i> Thêm Vào Giỏ
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="fas fa-inbox" style="font-size: 4rem; color: #ccc;"></i>
                    <p class="text-muted mt-3">Không tìm thấy sản phẩm nào</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php if ($data['totalPages'] > 1): ?>
            <nav aria-label="Page navigation" class="mt-5">
                <ul class="pagination justify-content-center">
                    <?php 
                    $baseUrl = '?';
                    if ($categoryId) {
                        $baseUrl .= 'category=' . $categoryId . '&';
                    }
                    for ($i = 1; $i <= $data['totalPages']; $i++): 
                    ?>
                        <li class="page-item <?php echo $i == $data['page'] ? 'active' : ''; ?>">
                            <a class="page-link" href="<?php echo $baseUrl; ?>page=<?php echo $i; ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</main>

<style>
    .product-card {
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.15) !important;
    }

    .product-card:hover .card-img-top {
        opacity: 0.9;
    }
</style>

<script>
document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const productId = this.dataset.productId;
        
        // Tạo form ẩn để submit
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?php echo APP_URL; ?>/handlers/add-to-cart.php';
        
        // Thêm input fields
        const productInput = document.createElement('input');
        productInput.type = 'hidden';
        productInput.name = 'product_id';
        productInput.value = productId;
        form.appendChild(productInput);
        
        const quantityInput = document.createElement('input');
        quantityInput.type = 'hidden';
        quantityInput.name = 'quantity';
        quantityInput.value = '1';
        form.appendChild(quantityInput);
        
        const refererInput = document.createElement('input');
        refererInput.type = 'hidden';
        refererInput.name = 'referer';
        refererInput.value = window.location.href;
        form.appendChild(refererInput);
        
        // Submit form
        document.body.appendChild(form);
        form.submit();
    });
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
