<?php
// Sửa đường dẫn để trỏ đúng đến common.php
require_once $_SERVER['DOCUMENT_ROOT'] . '/web/libs/common.php';

// Lấy $conn từ global scope
global $conn;

// Kiểm tra xem $conn có tồn tại và hợp lệ không
if (!$conn instanceof PDO) {
    die("Lỗi: Kết nối cơ sở dữ liệu không hợp lệ. Vui lòng kiểm tra file config.php.");
}

// Kiểm tra bảng SAN_PHAM có tồn tại không
try {
    $checkTable = $conn->query("SHOW TABLES LIKE 'SAN_PHAM'");
    if ($checkTable->rowCount() === 0) {
        die("Lỗi: Bảng SAN_PHAM không tồn tại trong cơ sở dữ liệu.");
    }

    // Kiểm tra các cột cần thiết
    $checkColumns = $conn->query("DESCRIBE SAN_PHAM");
    $requiredColumns = ['IDSP', 'TENSP', 'GIANHAP', 'HINHSP', 'THONGTINSP'];
    $existingColumns = [];
    foreach ($checkColumns->fetchAll(PDO::FETCH_ASSOC) as $column) {
        $existingColumns[] = $column['Field'];
    }
    foreach ($requiredColumns as $col) {
        if (!in_array($col, $existingColumns)) {
            die("Lỗi: Bảng SAN_PHAM thiếu cột '$col'.");
        }
    }
} catch (PDOException $e) {
    die("Lỗi kiểm tra bảng: " . $e->getMessage());
}

$sql = "SELECT IDSP, TENSP, GIANHAP, HINHSP, THONGTINSP FROM SAN_PHAM";
$bindParams = [];

if (isset($_POST['search']) && !empty($_POST['search'])) {
    $ten = filter_var($_POST['search'], ); // Sửa lỗi cú pháp
    $sql .= " WHERE TENSP LIKE :ten ORDER BY IDSP ASC";
    $bindParams[':ten'] = '%' . $ten . '%';
}

try {
    $stmt = $conn->prepare($sql);
    foreach ($bindParams as $param => $value) {
        $stmt->bindValue($param, $value, PDO::PARAM_STR);
    }
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error in search.php: " . $e->getMessage());
    $result = [];
}

// Kiểm tra nếu không có sản phẩm
if (empty($result)) {
    echo "<p>Không có sản phẩm nào phù hợp với tìm kiếm.</p>";
    return;
}
?>

<!-- Thêm CSS tùy chỉnh -->
<style>
    .product-card {
        border: 1px solid #ddd;
        border-radius: 5px;
        padding: 10px;
        text-align: center;
        background-color: #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        margin-bottom: 20px;
        height: 450px; /* Chiều cao cố định để thẳng hàng */
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .product-card img {
        max-width: 100%;
        height: 200px; /* Kích thước hình ảnh đồng đều */
        object-fit: contain;
        margin-bottom: 10px;
    }
    .product-card h3 {
        font-size: 1.1rem;
        margin: 5px 0;
        color: #007bff;
    }
    .product-card p {
        font-size: 0.9rem;
        color: #6c757d;
        margin: 5px 0;
    }
    .product-card .price {
        font-size: 1rem;
        color: #28a745;
        margin: 5px 0;
    }
    .product-card .btn {
        width: 100%;
        margin: 5px 0;
    }
    .product-container {
        display: flex;
        flex-wrap: wrap;
        gap: 20px; /* Khoảng cách giữa các sản phẩm */
    }
    .product-item {
        flex: 1 1 calc(33.33% - 25px); /* 3 cột, trừ khoảng cách */
        min-width: 250px; /* Đảm bảo không quá hẹp trên màn hình nhỏ */
    }
</style>

<div class="product-container">
    <?php foreach ($result as $row) {
        $idsp = $row['IDSP'];
        $tensp = $row['TENSP'];
        $hinhsp = '/web/images/' . $row['HINHSP'];
        $thongtinsp = !empty($row['THONGTINSP']) ? $row['THONGTINSP'] : "Đang cập nhật thông tin sản phẩm";
        $price = $row['GIANHAP'];
        $gianhap = number_format($price, 0);
        $giacu = number_format($price + ($price * 10 / 100), 0);
    ?>
    <div class="product-item">
        <div class="product-card">
            <img src="<?php echo !empty($hinhsp) ? $hinhsp : '/web/images/default.jpg'; ?>" alt="<?php echo htmlspecialchars($tensp); ?>">
            <h3><?php echo htmlspecialchars($tensp); ?></h3>
            <p><?php echo htmlspecialchars($thongtinsp); ?></p>
            <p class="price">Giá cũ: <s><?php echo $giacu; ?> VND</s></p>
            <p class="price">Giá hiện tại: <?php echo $gianhap; ?> VND</p>
            <form method="post" action="/web/admin/cart_update.php">
                <input type="number" name="quantity" min="1" max="10" value="1" class="form-control text-center mb-2">
                <button type="submit" class="btn btn-danger">Thêm vào giỏ hàng</button>
                <input type="hidden" name="product_code" value="<?php echo $idsp; ?>" />
                <input type="hidden" name="tensp" value="<?php echo htmlspecialchars($tensp); ?>" />
                <input type="hidden" name="hinhsp" value="<?php echo $hinhsp; ?>" />
                <input type="hidden" name="price" value="<?php echo $price; ?>" />
                <input type="hidden" name="type" value="addcart" />
                <?php $return_url = base64_encode("http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>
                <input type="hidden" name="return_url" value="<?php echo $return_url; ?>" />
            </form>
            <a href="/web/index.php?page=product_detail&id=<?php echo $idsp; ?>" class="btn btn-danger">Chi tiết</a>
        </div>
    </div>
    <?php } ?>
</div>