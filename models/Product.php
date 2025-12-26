<?php
require_once __DIR__ . '/../core/Database.php';

/**
 * Product Model
 * Xử lý tất cả dữ liệu sản phẩm
 */
class Product extends Database {
    protected $table = 'sanpham1';
    protected $categoryTable = 'sanpham_nhom';

    /**
     * Lấy tất cả sản phẩm với phân trang
     */
    public function getAllProducts($page = 1, $limit = 12, $showDisabled = false) {
        $offset = ($page - 1) * $limit;
        $whereClause = $showDisabled ? "" : "WHERE p.enable = 1";
        $sql = "SELECT p.*, c.tennhom FROM {$this->table} p 
                LEFT JOIN {$this->categoryTable} c ON p.nhom_id = c.id 
                $whereClause
                ORDER BY p.ngaydang DESC 
                LIMIT $limit OFFSET $offset";
        return $this->fetchAll($sql);
    }

    /**
     * Lấy số lượng sản phẩm
     */
    public function countProducts($showDisabled = false) {
        $whereClause = $showDisabled ? "" : "WHERE enable = 1";
        $sql = "SELECT COUNT(*) as total FROM {$this->table} $whereClause";
        $result = $this->fetchOne($sql);
        return $result['total'] ?? 0;
    }

    /**
     * Lấy sản phẩm theo ID
     */
    public function getProductById($id) {
        $id = $this->escape($id);
        $sql = "SELECT p.*, c.tennhom FROM {$this->table} p 
                LEFT JOIN {$this->categoryTable} c ON p.nhom_id = c.id 
                WHERE p.masp = $id AND p.enable = 1";
        return $this->fetchOne($sql);
    }

    /**
     * Lấy sản phẩm theo danh mục với phân trang
     */
    public function getProductByCategory($categoryId, $page = 1, $limit = 12) {
        $categoryId = $this->escape($categoryId);
        $offset = ($page - 1) * $limit;
        $sql = "SELECT p.*, c.tennhom FROM {$this->table} p 
                LEFT JOIN {$this->categoryTable} c ON p.nhom_id = c.id 
                WHERE p.nhom_id = $categoryId AND p.enable = 1 
                ORDER BY p.ngaydang DESC
                LIMIT $limit OFFSET $offset";
        return $this->fetchAll($sql);
    }
    
    /**
     * Đếm số sản phẩm theo danh mục
     */
    public function countProductsByCategory($categoryId) {
        $categoryId = $this->escape($categoryId);
        $sql = "SELECT COUNT(*) as total FROM {$this->table} 
                WHERE nhom_id = $categoryId AND enable = 1";
        $result = $this->fetchOne($sql);
        return $result['total'] ?? 0;
    }

    /**
     * Tìm kiếm sản phẩm
     */
    public function searchProducts($keyword, $limit = 12) {
        $keyword = $this->escape($keyword);
        $sql = "SELECT p.*, c.tennhom FROM {$this->table} p 
                LEFT JOIN {$this->categoryTable} c ON p.nhom_id = c.id 
                WHERE (p.tensp LIKE '%$keyword%' OR p.mota LIKE '%$keyword%') 
                AND p.enable = 1 
                LIMIT $limit";
        return $this->fetchAll($sql);
    }

    /**
     * Lấy sản phẩm nổi bật
     */
    public function getFeaturedProducts($limit = 6) {
        // Mặc định: dùng quy tắc nổi bật theo lượt mua nếu có bảng đơn hàng
        return $this->getTopSellingProducts(FEATURED_MIN_PURCHASES, $limit);
    }

    /**
     * Lấy sản phẩm bán chạy theo ngưỡng lượt mua
     */
    public function getTopSellingProducts($minPurchases = 100, $limit = 6) {
        $minPurchases = intval($minPurchases);
        $limit = intval($limit);
        $sql = "SELECT p.*, c.tennhom, COALESCE(SUM(o.sl), 0) as total_sold
                FROM {$this->table} p
                LEFT JOIN {$this->categoryTable} c ON p.nhom_id = c.id
                LEFT JOIN don_hang o ON o.idsp = p.masp
                WHERE p.enable = 1
                GROUP BY p.masp
                HAVING COALESCE(SUM(o.sl), 0) >= $minPurchases
                ORDER BY total_sold DESC, p.ngaydang DESC
                LIMIT $limit";
        return $this->fetchAll($sql);
    }

    /**
     * Lấy sản phẩm cho trang chủ: loại bỏ sản phẩm có lượt bán >= ngưỡng, giới hạn số lượng
     */
    public function getHomepageProducts($limit = 6, $excludeMinPurchases = 100) {
        $limit = intval($limit);
        $excludeMinPurchases = intval($excludeMinPurchases);
        $sql = "SELECT p.*, c.tennhom, COALESCE(SUM(o.sl), 0) as total_sold
                FROM {$this->table} p
                LEFT JOIN {$this->categoryTable} c ON p.nhom_id = c.id
                LEFT JOIN don_hang o ON o.idsp = p.masp
                WHERE p.enable = 1
                GROUP BY p.masp
                HAVING COALESCE(SUM(o.sl), 0) < $excludeMinPurchases
                ORDER BY p.ngaydang DESC
                LIMIT $limit";
        return $this->fetchAll($sql);
    }

    /**
     * Lấy tất cả danh mục
     */
    public function getCategories() {
        $sql = "SELECT * FROM {$this->categoryTable} ORDER BY tennhom ASC";
        return $this->fetchAll($sql);
    }

    /**
     * Thêm sản phẩm
     */
    public function addProduct($data) {
        $fields = implode(', ', array_keys($data));
        $values = "'" . implode("', '", array_map([$this, 'escape'], array_values($data))) . "'";
        $sql = "INSERT INTO {$this->table} ($fields) VALUES ($values)";
        return $this->query($sql);
    }

    /**
     * Cập nhật sản phẩm
     */
    public function updateProduct($id, $data) {
        $id = $this->escape($id);
        $set = [];
        foreach ($data as $key => $value) {
            $set[] = "$key = '" . $this->escape($value) . "'";
        }
        $setString = implode(', ', $set);
        $sql = "UPDATE {$this->table} SET $setString WHERE masp = $id";
        return $this->query($sql);
    }

    /**
     * Xóa sản phẩm (hard delete)
     */
    public function deleteProduct($id) {
        $id = $this->escape($id);
        $sql = "DELETE FROM {$this->table} WHERE masp = $id";
        return $this->query($sql);
    }

    /**
     * Thêm danh mục
     */
    public function addCategory($data) {
        $tennhom = $this->escape($data['tennhom']);
        $ghichu = isset($data['ghichu']) ? $this->escape($data['ghichu']) : '';
        $sql = "INSERT INTO {$this->categoryTable} (tennhom, ghichu, enable) 
                VALUES ('$tennhom', '$ghichu', 1)";
        return $this->query($sql);
    }

    /**
     * Cập nhật danh mục
     */
    public function updateCategory($id, $data) {
        $id = $this->escape($id);
        $tennhom = $this->escape($data['tennhom']);
        $ghichu = isset($data['ghichu']) ? $this->escape($data['ghichu']) : '';
        $sql = "UPDATE {$this->categoryTable} SET tennhom = '$tennhom', ghichu = '$ghichu' WHERE id = $id";
        return $this->query($sql);
    }

    /**
     * Xóa danh mục
     */
    public function deleteCategory($id) {
        $id = $this->escape($id);
        $sql = "UPDATE {$this->categoryTable} SET enable = 0 WHERE id = $id";
        return $this->query($sql);
    }

    /**
     * Lấy danh mục theo ID
     */
    public function getCategoryById($id) {
        $id = $this->escape($id);
        $sql = "SELECT * FROM {$this->categoryTable} WHERE id = $id";
        return $this->fetchOne($sql);
    }

    /**
     * Kiểm tra sản phẩm tồn tại
     */
    public function productExists($id) {
        $id = $this->escape($id);
        $sql = "SELECT masp FROM {$this->table} WHERE masp = $id LIMIT 1";
        return $this->fetchOne($sql) !== null;
    }
}
?>
