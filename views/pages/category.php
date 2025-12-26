<?php
require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../controllers/ProductController.php';

requireLogin();

$productController = new ProductController();
$categoryId = getQueryParam('id');
$category = null;
$products = [];

if ($categoryId) {
    $categories = $productController->getCategories();
    foreach ($categories as $cat) {
        if ($cat['id'] == $categoryId) {
            $category = $cat;
            break;
        }
    }
    $products = $productController->getByCategory($categoryId);
}

include __DIR__ . '/../layouts/header.php';
?>

<main class="container py-5">
    <?php if ($category): ?>
        <h2 class="mb-4">
            <i class="fas fa-shoe-prints"></i> <?php echo escape($category['tennhom']); ?>
        </h2>
        <p class="text-muted mb-4">
            <?php echo escape($category['ghichu'] ?? ''); ?>
        </p>

        <?php if (!empty($products)): ?>
            <div class="row g-4">
                <?php foreach ($products as $product): ?>
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="card h-100 product-card" style="border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                            <div class="position-relative overflow-hidden" style="height: 250px; background: #f0f0f0;">
                                <?php if (!empty($product['img1'])): ?>
                                    <img src="<?php echo UPLOAD_URL . escape($product['img1']); ?>" 
                                         alt="<?php echo escape($product['tensp']); ?>"
                                         class="card-img-top" style="height: 100%; object-fit: cover;">
                                <?php endif; ?>
                            </div>

                            <div class="card-body">
                                <h5 class="card-title text-truncate">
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
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Danh mục này chưa có sản phẩm
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i> Danh mục không tồn tại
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
