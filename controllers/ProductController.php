<?php
require_once __DIR__ . '/../models/Product.php';

/**
 * Product Controller
 * Xử lý sản phẩm
 */
class ProductController {
    private $productModel;

    public function __construct() {
        $this->productModel = new Product();
    }

    /**
     * Lấy danh sách sản phẩm
     */
    public function index($page = 1) {
        $limit = ITEMS_PER_PAGE;
        $products = $this->productModel->getAllProducts($page, $limit);
        $total = $this->productModel->countProducts();
        $totalPages = ceil($total / $limit);

        return [
            'products' => $products,
            'total' => $total,
            'page' => $page,
            'totalPages' => $totalPages,
            'limit' => $limit
        ];
    }

    /**
     * Lấy chi tiết sản phẩm
     */
    public function show($id) {
        return $this->productModel->getProductById($id);
    }

    /**
     * Lấy sản phẩm theo danh mục
     */
    public function getByCategory($categoryId, $page = 1) {
        $limit = ITEMS_PER_PAGE;
        $products = $this->productModel->getProductByCategory($categoryId, $page, $limit);
        $total = $this->productModel->countProductsByCategory($categoryId);
        $totalPages = ceil($total / $limit);
        
        // Lấy tên danh mục
        $categories = $this->productModel->getCategories();
        $categoryName = 'Sản Phẩm';
        foreach ($categories as $cat) {
            if ($cat['id'] == $categoryId) {
                $categoryName = $cat['tennhom'];
                break;
            }
        }

        return [
            'products' => $products,
            'total' => $total,
            'page' => $page,
            'totalPages' => $totalPages,
            'limit' => $limit,
            'category_name' => $categoryName
        ];
    }

    /**
     * Tìm kiếm sản phẩm
     */
    public function search($keyword) {
        return $this->productModel->searchProducts($keyword);
    }

    /**
     * Lấy sản phẩm nổi bật
     */
    public function getFeatured() {
        return $this->productModel->getTopSellingProducts(FEATURED_MIN_PURCHASES, FEATURED_LIMIT);
    }

    /**
     * Sản phẩm cho trang chủ: loại bỏ sản phẩm bán > ngưỡng
     */
    public function getHomepageProducts() {
        return $this->productModel->getHomepageProducts(FEATURED_LIMIT, FEATURED_MIN_PURCHASES);
    }

    /**
     * Lấy danh mục
     */
    public function getCategories() {
        return $this->productModel->getCategories();
    }

    /**
     * Thêm sản phẩm
     */
    public function addProduct($data) {
        return $this->productModel->addProduct($data);
    }

    /**
     * Cập nhật sản phẩm
     */
    public function updateProduct($id, $data) {
        return $this->productModel->updateProduct($id, $data);
    }

    /**
     * Xóa sản phẩm
     */
    public function deleteProduct($id) {
        return $this->productModel->deleteProduct($id);
    }
}
?>
