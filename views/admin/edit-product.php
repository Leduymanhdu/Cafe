<?php
require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../controllers/AdminController.php';

$pageTitle = 'Sửa Sản Phẩm';
include __DIR__ . '/layout-header.php';

$adminController = new AdminController();
$productId = intval($_GET['id'] ?? 0);
$product = $adminController->getProductDetail($productId);
$categories = $adminController->getCategories();

if (!$product) {
    header('Location: ' . APP_URL . '/views/admin/products.php');
    exit;
}

// Handle submit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_product'])) {
    $productData = [
        'tensp' => $_POST['tensp'] ?? '',
        'mota' => $_POST['mota'] ?? '',
        'dongiamoi' => floatval($_POST['dongiamoi'] ?? 0),
        'dongiagoc' => floatval($_POST['dongiagoc'] ?? 0),
        'nhom_id' => intval($_POST['nhom_id'] ?? 0),
        'soluong' => intval($_POST['soluong'] ?? 0),
        'enable' => isset($_POST['enable']) ? intval($_POST['enable']) : $product['enable'],
    ];

    // Handle image upload (optional)
    if (!empty($_FILES['img1']['name'] ?? '')) {
        $filename = basename($_FILES['img1']['name']);
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','webp'];
        if (!in_array($ext, $allowed)) {
            $_SESSION['error'] = 'Định dạng ảnh không hợp lệ';
        } else {
            $safeName = uniqid('sp_', true) . '.' . $ext;
            $target = UPLOAD_PATH . $safeName;
            if (move_uploaded_file($_FILES['img1']['tmp_name'], $target)) {
                $productData['img1'] = $safeName;
            } else {
                $_SESSION['error'] = 'Không thể upload ảnh';
            }
        }
    }

    $result = $adminController->updateProduct($productId, $productData);
    if ($result['success']) {
        $_SESSION['success'] = 'Cập nhật sản phẩm thành công';
        header('Location: ' . APP_URL . '/views/admin/products.php');
        exit;
    } else {
        $_SESSION['error'] = $result['message'] ?? 'Lỗi khi cập nhật sản phẩm';
    }
}
?>

<div class="form-container" style="max-width: 800px;">
    <h2 style="margin-bottom: 20px; color: #2c3e50; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-edit"></i> Sửa Sản Phẩm
    </h2>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="form-row">
            <div class="form-group">
                <label>Tên Sản Phẩm *</label>
                <input type="text" name="tensp" required value="<?php echo htmlspecialchars($product['tensp']); ?>">
            </div>
            <div class="form-group">
                <label>Danh Mục *</label>
                <select name="nhom_id" required>
                    <option value="">-- Chọn danh mục --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo ($cat['id'] == $product['nhom_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['tennhom']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Mô Tả Chi Tiết</label>
            <textarea name="mota" rows="4"><?php echo htmlspecialchars($product['mota'] ?? ''); ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Giá Gốc (VND)</label>
                <input type="number" name="dongiagoc" min="0" step="1000" value="<?php echo $product['dongiagoc'] ?? 0; ?>">
            </div>
            <div class="form-group">
                <label>Giá Bán (VND) *</label>
                <input type="number" name="dongiamoi" min="0" step="1000" required value="<?php echo $product['dongiamoi']; ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Số Lượng Kho *</label>
                <input type="number" name="soluong" min="0" required value="<?php echo $product['soluong'] ?? 0; ?>">
            </div>
            <div class="form-group">
                <label>Trạng Thái</label>
                <select name="enable">
                    <option value="1" <?php echo ($product['enable'] == 1) ? 'selected' : ''; ?>>Hoạt động</option>
                    <option value="0" <?php echo ($product['enable'] == 0) ? 'selected' : ''; ?>>Ẩn</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Ảnh Chính</label>
            <input type="file" name="img1" accept="image/*">
            <?php if (!empty($product['img1'])): ?>
                <div style="margin-top: 8px;">
                    <img src="<?php echo APP_URL . '/upload/' . htmlspecialchars($product['img1']); ?>" alt="" style="width: 120px; border-radius: 8px; object-fit: cover;">
                </div>
            <?php endif; ?>
        </div>

        <div class="form-actions">
            <button type="submit" name="edit_product" class="btn btn-primary">
                <i class="fas fa-save"></i> Lưu thay đổi
            </button>
            <a href="<?php echo APP_URL; ?>/views/admin/products.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Quay lại danh sách
            </a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/layout-footer.php'; ?>
