<?php
require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../controllers/ProductController.php';

$productController = new ProductController();
$keyword = getQueryParam('q', '');
$results = [];

if (!empty($keyword)) {
    $results = $productController->search($keyword);
}

$categories = $productController->getCategories();
include __DIR__ . '/../layouts/header.php';
?>

<main class="container py-5">
    <h2 class="mb-4">
        <i class="fas fa-search"></i> Kết Quả Tìm Kiếm
    </h2>

    <!-- Search Form -->
    <div class="row mb-4">
        <div class="col-md-8 mx-auto">
            <form method="GET" class="input-group input-group-lg">
                <input type="text" name="q" class="form-control" placeholder="Tìm kiếm sản phẩm..." 
                       value="<?php echo escape($keyword); ?>" required>
                <button class="btn btn-danger" type="submit">
                    <i class="fas fa-search"></i> Tìm
                </button>
            </form>
        </div>
    </div>

    <!-- Results -->
    <?php if (!empty($keyword)): ?>
        <div class="alert alert-info">
            Tìm thấy <strong><?php echo count($results); ?></strong> sản phẩm cho từ khóa "<strong><?php echo escape($keyword); ?></strong>"
        </div>

        <?php if (!empty($results)): ?>
            <div class="row g-4">
                <?php foreach ($results as $product): ?>
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="card h-100 product-card" style="border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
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
                            </div>

                            <div class="card-body">
                                <small class="text-muted">
                                    <i class="fas fa-tag"></i> <?php echo escape($product['tennhom'] ?? 'Chưa phân loại'); ?>
                                </small>
                                <h5 class="card-title mt-2 text-truncate">
                                    <?php echo escape(substr($product['tensp'], 0, 40)); ?>...
                                </h5>
                                <h5 class="text-danger">
                                    <?php echo formatPrice($product['dongiamoi']); ?>
                                </h5>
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
            </div>
        <?php else: ?>
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i> Không tìm thấy sản phẩm nào
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="alert alert-secondary">
            <i class="fas fa-info-circle"></i> Vui lòng nhập từ khóa để tìm kiếm
        </div>
    <?php endif; ?>
</main>

<style>
    .product-card {
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.15) !important;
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
</script></style>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
