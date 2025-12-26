<?php
/**
 * Admin Product Management - Danh sách sản phẩm
 */

require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../controllers/AdminController.php';

$pageTitle = 'Quản Lý Sản Phẩm';
include __DIR__ . '/layout-header.php';

$adminController = new AdminController();
$page = $_GET['page'] ?? 1;
$data = $adminController->getProducts($page, 20);
$categories = $adminController->getCategories();
?>


<!-- Header Actions -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <div></div>
    <a href="<?php echo APP_URL; ?>/views/admin/add-product.php" class="btn btn-primary">
        <i class="fas fa-plus"></i> Thêm Sản Phẩm
    </a>
</div>

<!-- Filter & Search -->
<div style="background: white; padding: 20px; border-radius: 10px; margin-bottom: 25px; display: flex; gap: 15px;">
    <input type="text" id="productSearch" placeholder="Tìm kiếm sản phẩm..." 
           style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
    <select id="categoryFilter" style="padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        <option value="">-- Tất cả danh mục --</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['tennhom']); ?></option>
        <?php endforeach; ?>
    </select>
</div>

<!-- Products Table -->
<div class="admin-table">
    <table id="productsTable">
        <thead>
            <tr>
                <th style="width: 50px;"><input type="checkbox" id="selectAll"></th>
                <th style="width: 60px;">Hình</th>
                <th>Tên Sản Phẩm</th>
                <th style="width: 100px;">Danh Mục</th>
                <th style="width: 120px;">Giá</th>
                <th style="width: 80px;">Kho</th>
                <th style="width: 100px;">Trạng Thái</th>
                <th style="width: 140px;">Hành Động</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($data['products'])): ?>
                <?php foreach ($data['products'] as $product): ?>
                    <tr data-category-id="<?php echo intval($product['nhom_id'] ?? 0); ?>">
                        <td><input type="checkbox" class="product-checkbox" value="<?php echo $product['masp']; ?>"></td>
                        <td style="text-align: center;">
                            <?php if ($product['img1']): ?>
                                <img src="<?php echo APP_URL; ?>/upload/<?php echo htmlspecialchars($product['img1']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['tensp']); ?>" 
                                     style="width: 40px; height: 40px; object-fit: cover; border-radius: 5px;">
                            <?php else: ?>
                                <div style="width: 40px; height: 40px; background: #ddd; border-radius: 5px;"></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?php echo htmlspecialchars(substr($product['tensp'], 0, 30)); ?></strong>
                            <br>
                            <small style="color: #7f8c8d;">ID: <?php echo $product['masp']; ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($product['tennhom'] ?? 'Không'); ?></td>
                        <td>
                            <strong style="color: #27ae60;"><?php echo number_format($product['dongiamoi']); ?>đ</strong>
                            <?php if ($product['dongiagoc'] > 0): ?>
                                <br>
                                <small style="color: #7f8c8d; text-decoration: line-through;">
                                    <?php echo number_format($product['dongiagoc']); ?>đ
                                </small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?php echo $product['soluong']; ?></strong>
                            <?php if ($product['soluong'] < 10): ?>
                                <br>
                                <small style="color: #e74c3c;">⚠ Hết</small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge <?php echo $product['enable'] == 1 ? 'active' : 'inactive'; ?>">
                                <?php echo $product['enable'] == 1 ? 'Hoạt động' : 'Ẩn'; ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?php echo APP_URL; ?>/views/admin/edit-product.php?id=<?php echo $product['masp']; ?>" 
                               class="btn btn-sm btn-warning" style="padding: 5px 10px;">
                                <i class="fas fa-edit"></i> Sửa
                            </a>
                            <button onclick="deleteProduct(<?php echo $product['masp']; ?>, '<?php echo htmlspecialchars($product['tensp']); ?>')" 
                                    class="btn btn-sm btn-danger" style="padding: 5px 10px;">
                                <i class="fas fa-trash"></i> Xóa
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px; color: #7f8c8d;">
                        <i class="fas fa-box" style="font-size: 48px; opacity: 0.3;"></i><br>
                        <strong>Không có sản phẩm nào</strong>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Pagination -->
<?php if ($data['totalPages'] > 1): ?>
    <div class="pagination">
        <?php if ($data['page'] > 1): ?>
            <a href="?page=1"><i class="fas fa-chevron-left"></i> Đầu</a>
            <a href="?page=<?php echo $data['page'] - 1; ?>">Trước</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= min($data['totalPages'], 5); $i++): ?>
            <a href="?page=<?php echo $i; ?>" 
               class="<?php echo $i == $data['page'] ? 'active' : ''; ?>">
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>

        <?php if ($data['page'] < $data['totalPages']): ?>
            <a href="?page=<?php echo $data['page'] + 1; ?>">Tiếp</a>
            <a href="?page=<?php echo $data['totalPages']; ?>">Cuối <i class="fas fa-chevron-right"></i></a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<script>
function deleteProduct(productId, productName) {
    if (confirm(`Xóa sản phẩm "${productName}" vĩnh viễn? Hành động này không thể hoàn tác.`)) {
        fetch('<?php echo APP_URL; ?>/api/admin/delete-product.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'id=' + productId
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Lỗi xóa sản phẩm');
            }
        })
        .catch(e => alert('Lỗi: ' + e));
    }
}

// Search and filter functionality
const searchInput = document.getElementById('productSearch');
const categoryFilter = document.getElementById('categoryFilter');
const rows = Array.from(document.querySelectorAll('#productsTable tbody tr'));

function applyFilters() {
    const query = (searchInput.value || '').toLowerCase();
    const selectedCategoryId = categoryFilter.value;
    
    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        const rowCategoryId = row.getAttribute('data-category-id');
        
        const matchQuery = !query || text.includes(query);
        const matchCategory = !selectedCategoryId || rowCategoryId === selectedCategoryId;
        
        row.style.display = (matchQuery && matchCategory) ? '' : 'none';
    });
}

searchInput.addEventListener('input', applyFilters);
categoryFilter.addEventListener('change', applyFilters);

// Select all functionality
const selectAllCheckbox = document.getElementById('selectAll');
if (selectAllCheckbox) {
    selectAllCheckbox.addEventListener('change', function() {
        document.querySelectorAll('.product-checkbox').forEach(cb => {
            cb.checked = this.checked;
        });
    });
}
</script>

<?php include __DIR__ . '/layout-footer.php'; ?>
