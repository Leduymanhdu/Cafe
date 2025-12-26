<?php
/**
 * Admin Add Product - Thêm sản phẩm mới
 */

require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../controllers/AdminController.php';

$pageTitle = 'Thêm Sản Phẩm';
include __DIR__ . '/layout-header.php';

$adminController = new AdminController();
$categories = $adminController->getCategories();

// Handle submit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $productData = [
        'tensp' => $_POST['tensp'] ?? '',
        'mota' => $_POST['mota'] ?? '',
        'dongiamoi' => floatval($_POST['dongiamoi'] ?? 0),
        'dongiagoc' => floatval($_POST['dongiagoc'] ?? 0),
        'nhom_id' => intval($_POST['nhom_id'] ?? 0),
        'soluong' => intval($_POST['soluong'] ?? 0),
        'enable' => 1
    ];

    // Handle image upload
    if (!empty($_FILES['img1']['name'])) {
        $uploadDir = __DIR__ . '/../../upload/';
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0755, true);
        }
        
        $file = $_FILES['img1'];
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        if (in_array($file['type'], $allowedTypes) && $file['size'] <= 5 * 1024 * 1024) {
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = 'product_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
            $filepath = $uploadDir . $filename;
            
            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                $productData['img1'] = $filename;
            } else {
                $error = 'Lỗi tải ảnh lên';
            }
        } else {
            $error = 'Ảnh không hợp lệ (PNG, JPG, GIF, WebP max 5MB)';
        }
    }

    if (empty($error)) {
        $result = $adminController->createProduct($productData);
        
        if ($result['success']) {
            // Success - redirect
            header('Location: ' . APP_URL . '/views/admin/products.php?success=1');
            exit;
        } else {
            $error = $result['message'];
        }
    }
}
?>

<!-- Add Product Form -->
<div class="form-container" style="max-width: 800px;">
    <h2 style="margin-bottom: 30px; color: #2c3e50;">
        <i class="fas fa-plus"></i> Thêm Sản Phẩm Mới
    </h2>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="form-row">
            <div class="form-group">
                <label>Tên Sản Phẩm *</label>
                <input type="text" name="tensp" required placeholder="Nhập tên sản phẩm">
            </div>
            <div class="form-group">
                <label>Danh Mục *</label>
                <select name="nhom_id" required>
                    <option value="">-- Chọn danh mục --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>">
                            <?php echo htmlspecialchars($cat['tennhom']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Mô Tả Chi Tiết</label>
            <textarea name="mota" placeholder="Nhập mô tả sản phẩm..."></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Giá Gốc (VND)</label>
                <input type="number" name="dongiagoc" min="0" step="1000" placeholder="0">
            </div>
            <div class="form-group">
                <label>Giá Bán (VND) *</label>
                <input type="number" name="dongiamoi" min="0" step="1000" required placeholder="Nhập giá bán">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Số Lượng Kho *</label>
                <input type="number" name="soluong" min="0" required placeholder="Nhập số lượng">
            </div>
            <div class="form-group">
                <label>Ảnh Chính</label>
                <input type="file" name="img1" accept="image/*" placeholder="Chọn ảnh">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" name="add_product" class="btn btn-success">
                <i class="fas fa-save"></i> Thêm Sản Phẩm
            </button>
            <a href="<?php echo APP_URL; ?>/views/admin/products.php" class="btn btn-secondary">
                <i class="fas fa-times"></i> Hủy
            </a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/layout-footer.php'; ?>
