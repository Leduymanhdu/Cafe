<?php
/**
 * Admin Controller - Quản lý toàn bộ hệ thống admin
 * Xử lý: Dashboard, Products, Users, Orders
 */
class AdminController {
    private $userModel;
    private $productModel;
    private $orderModel;

    public function __construct() {
        require_once __DIR__ . '/../models/User.php';
        require_once __DIR__ . '/../models/Product.php';
        require_once __DIR__ . '/../models/Order.php';
        
        $this->userModel = new User();
        $this->productModel = new Product();
        $this->orderModel = new Order();
    }

    // ==================== DASHBOARD ====================
    
    /**
     * Dashboard - Thống kê tổng quan
     */
    public function dashboard() {
        return [
            'totalUsers' => $this->userModel->countAll(),
            'totalAdmins' => $this->userModel->countByRole(1),
            'totalCustomers' => $this->userModel->countByRole(0),
            'totalProducts' => $this->productModel->countProducts(),
            'totalOrders' => $this->orderModel->countAll(),
            'pendingOrders' => $this->orderModel->countByStatus('Chờ duyệt'),
            'totalRevenue7' => $this->orderModel->getTotalRevenueByDays(7),
            'totalRevenue30' => $this->orderModel->getTotalRevenueByDays(30),
            'revenue7' => $this->orderModel->getRevenueByDays(7),
            'revenue30' => $this->orderModel->getRevenueByDays(30),
        ];
    }

    // ==================== PRODUCT MANAGEMENT ====================

    /**
     * Lấy danh sách sản phẩm
     */
    public function getProducts($page = 1, $limit = 20) {
        // Chỉ lấy sản phẩm đang hoạt động; sản phẩm đã xóa sẽ không còn xuất hiện
        $products = $this->productModel->getAllProducts($page, $limit, false);
        $total = $this->productModel->countProducts(false);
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
    public function getProductDetail($id) {
        return $this->productModel->getProductById($id);
    }

    /**
     * Thêm sản phẩm
     */
    public function createProduct($data) {
        // Validation cơ bản
        if (empty($data['tensp']) || empty($data['dongiamoi'])) {
            return ['success' => false, 'message' => 'Tên sản phẩm và giá là bắt buộc'];
        }

        // Prepare data
        $productData = [
            'tensp' => $data['tensp'],
            'mota' => $data['mota'] ?? '',
            'dongiagoc' => $data['dongiagoc'] ?? 0,
            'dongiamoi' => floatval($data['dongiamoi']),
            'soluong' => intval($data['soluong'] ?? 0),
            'nhom_id' => !empty($data['nhom_id']) ? intval($data['nhom_id']) : null,
            'img1' => $data['img1'] ?? '',
            'img2' => $data['img2'] ?? '',
            'img3' => $data['img3'] ?? '',
            'img4' => $data['img4'] ?? '',
            'diemnoibat' => $data['diemnoibat'] ?? null,
            'enable' => 1
        ];

        if ($this->productModel->addProduct($productData)) {
            return ['success' => true, 'message' => 'Thêm sản phẩm thành công'];
        }
        return ['success' => false, 'message' => 'Lỗi khi thêm sản phẩm'];
    }

    /**
     * Cập nhật sản phẩm
     */
    public function updateProduct($id, $data) {
        if (!$this->productModel->productExists($id)) {
            return ['success' => false, 'message' => 'Sản phẩm không tồn tại'];
        }

        $productData = [];
        if (!empty($data['tensp'])) $productData['tensp'] = $data['tensp'];
        if (isset($data['mota'])) $productData['mota'] = $data['mota'];
        if (isset($data['dongiagoc'])) $productData['dongiagoc'] = floatval($data['dongiagoc']);
        if (!empty($data['dongiamoi'])) $productData['dongiamoi'] = floatval($data['dongiamoi']);
        if (isset($data['soluong'])) $productData['soluong'] = intval($data['soluong']);
        if (isset($data['nhom_id'])) $productData['nhom_id'] = !empty($data['nhom_id']) ? intval($data['nhom_id']) : null;
        if (isset($data['img1'])) $productData['img1'] = $data['img1'];
        if (isset($data['img2'])) $productData['img2'] = $data['img2'];
        if (isset($data['img3'])) $productData['img3'] = $data['img3'];
        if (isset($data['img4'])) $productData['img4'] = $data['img4'];
        if (isset($data['diemnoibat'])) $productData['diemnoibat'] = $data['diemnoibat'];
        if (isset($data['enable'])) $productData['enable'] = intval($data['enable']);

        if (empty($productData)) {
            return ['success' => false, 'message' => 'Không có dữ liệu để cập nhật'];
        }

        if ($this->productModel->updateProduct($id, $productData)) {
            return ['success' => true, 'message' => 'Cập nhật sản phẩm thành công'];
        }
        return ['success' => false, 'message' => 'Lỗi khi cập nhật sản phẩm'];
    }

    /**
     * Xóa sản phẩm
     */
    public function deleteProduct($id) {
        if (!$this->productModel->productExists($id)) {
            return ['success' => false, 'message' => 'Sản phẩm không tồn tại'];
        }

        if ($this->productModel->deleteProduct($id)) {
            return ['success' => true, 'message' => 'Xóa sản phẩm thành công'];
        }
        return ['success' => false, 'message' => 'Lỗi khi xóa sản phẩm'];
    }

    /**
     * Lấy danh sách danh mục
     */
    public function getCategories() {
        return $this->productModel->getCategories();
    }

    // ==================== USER MANAGEMENT ====================

    /**
     * Lấy danh sách người dùng
     */
    public function getUsers($page = 1, $limit = 20) {
        $users = $this->userModel->getAllUsers(true);
        
        // Pagination
        $total = count($users);
        $offset = ($page - 1) * $limit;
        $users = array_slice($users, $offset, $limit);
        $totalPages = ceil($total / $limit);

        return [
            'users' => $users,
            'total' => $total,
            'page' => $page,
            'totalPages' => $totalPages,
            'limit' => $limit
        ];
    }

    /**
     * Lấy chi tiết người dùng
     */
    public function getUserDetail($id) {
        return $this->userModel->getUserById($id);
    }

    /**
     * Tạo người dùng
     */
    public function createUser($data) {
        if (empty($data['tendangnhap']) || empty($data['matkhau']) || empty($data['email'])) {
            return ['success' => false, 'message' => 'Username, mật khẩu và email là bắt buộc'];
        }

        if ($this->userModel->userExists($data['tendangnhap'])) {
            return ['success' => false, 'message' => 'Username đã tồn tại'];
        }

        $userData = [
            'tendangnhap' => $data['tendangnhap'],
            'matkhau' => $data['matkhau'],
            'hoten' => $data['hoten'] ?? '',
            'email' => $data['email'],
            'dienthoai' => $data['dienthoai'] ?? '',
            'diachi' => $data['diachi'] ?? '',
            'loaithanhvien' => intval($data['loaithanhvien'] ?? 0),
            'enable' => 1
        ];

        if ($this->userModel->register($userData)) {
            return ['success' => true, 'message' => 'Tạo người dùng thành công'];
        }
        return ['success' => false, 'message' => 'Lỗi khi tạo người dùng'];
    }

    /**
     * Cập nhật người dùng
     */
    public function updateUserData($id, $data) {
        if (!$this->userModel->getUserById($id)) {
            return ['success' => false, 'message' => 'Người dùng không tồn tại'];
        }

        $userData = [];
        if (!empty($data['hoten'])) $userData['hoten'] = $data['hoten'];
        if (!empty($data['email'])) $userData['email'] = $data['email'];
        if (!empty($data['dienthoai'])) $userData['dienthoai'] = $data['dienthoai'];
        if (!empty($data['diachi'])) $userData['diachi'] = $data['diachi'];
        if (isset($data['loaithanhvien'])) $userData['loaithanhvien'] = intval($data['loaithanhvien']);
        if (isset($data['matkhau']) && !empty($data['matkhau'])) {
            $userData['matkhau'] = $data['matkhau'];
        }

        if (empty($userData)) {
            return ['success' => false, 'message' => 'Không có dữ liệu để cập nhật'];
        }

        if ($this->userModel->updateUserById($id, $userData)) {
            return ['success' => true, 'message' => 'Cập nhật người dùng thành công'];
        }
        return ['success' => false, 'message' => 'Lỗi khi cập nhật người dùng'];
    }

    /**
     * Xóa người dùng
     */
    public function deleteUserData($id) {
        if (!$this->userModel->getUserById($id)) {
            return ['success' => false, 'message' => 'Người dùng không tồn tại'];
        }

        // Xóa dữ liệu liên quan: đơn hàng và khách hàng liên kết với tài khoản này
        $id = intval($id);
        $customers = $this->userModel->fetchAll("SELECT idkh FROM khach_hang WHERE taikhoan_id = $id");
        if (!empty($customers)) {
            $ids = array_map(function($c){ return intval($c['idkh']); }, $customers);
            $idList = implode(',', $ids);
            // Xóa đơn hàng theo khách hàng
            $this->userModel->query("DELETE FROM don_hang WHERE idkh IN ($idList)");
            // Xóa khách hàng
            $this->userModel->query("DELETE FROM khach_hang WHERE idkh IN ($idList)");
        }

        if ($this->userModel->deleteUserById($id)) {
            return ['success' => true, 'message' => 'Xóa người dùng thành công'];
        }
        return ['success' => false, 'message' => 'Lỗi khi xóa người dùng'];
    }

    // ==================== ORDER MANAGEMENT ====================

    /**
     * Lấy danh sách đơn hàng
     */
    public function getOrders($status = null, $page = 1, $limit = 20) {
        $orders = $this->orderModel->getAllOrders($status);
        
        // Pagination
        $total = count($orders);
        $offset = ($page - 1) * $limit;
        $orders = array_slice($orders, $offset, $limit);
        $totalPages = ceil($total / $limit);

        return [
            'orders' => $orders,
            'total' => $total,
            'page' => $page,
            'totalPages' => $totalPages,
            'limit' => $limit,
            'currentStatus' => $status
        ];
    }

    /**
     * Lấy chi tiết đơn hàng
     */
    public function getOrderDetail($id) {
        return $this->orderModel->getOrderById($id);
    }

    /**
     * Cập nhật trạng thái đơn hàng
     */
    public function updateOrderStatus($orderId, $status) {
        if (!$this->orderModel->getOrderById($orderId)) {
            return ['success' => false, 'message' => 'Đơn hàng không tồn tại'];
        }

        // Các trạng thái hợp lệ
        $validStatuses = ['Chờ duyệt', 'Đã duyệt', 'Đang giao', 'Đã giao', 'Đã hủy'];
        
        if (!in_array($status, $validStatuses)) {
            return ['success' => false, 'message' => 'Trạng thái không hợp lệ'];
        }

        if ($this->orderModel->updateOrderStatus($orderId, $status)) {
            return ['success' => true, 'message' => 'Cập nhật trạng thái thành công'];
        }
        return ['success' => false, 'message' => 'Lỗi khi cập nhật trạng thái'];
    }

    /**
     * Lấy tất cả trạng thái đơn hàng
     */
    public function getOrderStatuses() {
        $statuses = ['Chờ duyệt', 'Đã duyệt', 'Đang giao', 'Đã giao', 'Đã hủy'];
        return $statuses;
    }

    /**
     * Xóa đơn hàng
     */
    public function deleteOrder($orderId) {
        if (!$this->orderModel->getOrderById($orderId)) {
            return ['success' => false, 'message' => 'Đơn hàng không tồn tại'];
        }

        if ($this->orderModel->deleteOrder($orderId)) {
            return ['success' => true, 'message' => 'Xóa đơn hàng thành công'];
        }
        return ['success' => false, 'message' => 'Lỗi khi xóa đơn hàng'];
    }
}
?>
