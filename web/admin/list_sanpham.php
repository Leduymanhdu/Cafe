<?php
// Không gọi session_start() vì đã có trong index_admin.php
ob_start();

// Kết nối cơ sở dữ liệu
require_once '../libs/config.php'; // Giả sử config.php đã chứa kết nối PDO

// Hàm thực thi truy vấn SELECT
function SelectAll($conn, $sql) {
    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Query failed: " . $e->getMessage());
    }
}

// Lấy danh sách sản phẩm
$sql = "SELECT idsp, tensp, hinhsp, thongtinsp, gianhap FROM SAN_PHAM";
$lists = SelectAll($conn, $sql);

// Lấy danh mục (sửa truy vấn để lấy từ bảng LOAI_SAN_PHAM)
$sql_categories = "SELECT IDLSP, TENSP FROM SAN_PHAM"; // Giả sử bảng LOAI_SAN_PHAM
$categories = SelectAll($conn, $sql_categories);

ob_end_flush();
?>

<!-- Nội dung chính của trang -->
<div class="bg-white p-2 rounded shadow-sm mb-4">
    <table class="table table-hover table-striped">
        <thead class="table-dark">
            <tr>
                <th class="text-center">Mã</th>
                <th>Tên sản phẩm</th>
                <th>Giá</th>
                <th>Hình ảnh</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lists as $item): ?>
                <tr>
                    <td class="text-center"><?php echo htmlspecialchars($item['idsp']); ?></td>
                    <td><?php echo htmlspecialchars($item['tensp']); ?></td>
                    <td><?php echo number_format($item['gianhap'], 0, ',', '.'); ?> VNĐ</td>
                    <td><img src="../images/<?php echo htmlspecialchars($item['hinhsp']); ?>" alt="<?php echo htmlspecialchars($item['tensp']); ?>" style="width: 50px; height: auto;"></td>
                    <!-- Sửa trong list_sanpham.php -->
                    <td>
                        <a href="?page=edit_sanpham&idsp=<?php echo htmlspecialchars($item['idsp']); ?>" class="btn btn-sm btn-primary">Sửa</a>
                            <form method="post" action="sanpham/delete_sanpham.php" style="display: inline;">
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($item['idsp']); ?>">
                            <button type="submit" name="delete" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc muốn xóa không?');">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Danh mục sản phẩm (di chuyển vào sidebar nếu cần) -->
<?php if (!empty($categories)): ?>
    <div class="mt-4">
        <h4>Danh mục sản phẩm</h4>
        <ul class="nav flex-column">
            <?php foreach ($categories as $category): ?>
                <li class="nav-item">
                    <a class="nav-link" href="?page=list_sanpham&idlsp=<?php echo htmlspecialchars($category['IDLSP']); ?>">
                        <?php echo htmlspecialchars($category['TENSP']); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>