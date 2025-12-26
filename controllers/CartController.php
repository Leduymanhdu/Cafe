<?php
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../core/Session.php';

/**
 * Cart Controller
 * Xử lý giỏ hàng
 */
class CartController {
    private $orderModel;

    public function __construct() {
        $this->orderModel = new Order();
    }

    /**
     * Khởi tạo giỏ hàng
     */
    public function initCart() {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    /**
     * Thêm sản phẩm vào giỏ
     */
    public function addToCart($productId, $quantity = 1) {
        $this->initCart();
        
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['masp'] == $productId) {
                $item['soluong'] += $quantity;
                $found = true;
                break;
            }
        }

        if (!$found) {
            $_SESSION['cart'][] = [
                'masp' => $productId,
                'soluong' => $quantity
            ];
        }

        $_SESSION['success'] = 'Thêm sản phẩm thành công';
        return true;
    }

    /**
     * Lấy giỏ hàng
     */
    public function getCart() {
        $this->initCart();
        return $_SESSION['cart'] ?? [];
    }

    /**
     * Xóa sản phẩm khỏi giỏ
     */
    public function removeFromCart($productId) {
        $this->initCart();
        $_SESSION['cart'] = array_filter($_SESSION['cart'], function($item) use ($productId) {
            return $item['masp'] != $productId;
        });
        return true;
    }

    /**
     * Xóa toàn bộ giỏ hàng
     */
    public function clearCart() {
        unset($_SESSION['cart']);
        return true;
    }

    /**
     * Cập nhật số lượng
     */
    public function updateQuantity($productId, $quantity) {
        $this->initCart();
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['masp'] == $productId) {
                $item['soluong'] = max(1, $quantity);
                break;
            }
        }
        return true;
    }

    /**
     * Thanh toán
     */
    public function checkout($customerData) {
        if (!Session::isLoggedIn()) {
            $_SESSION['error'] = 'Vui lòng đăng nhập để tiếp tục';
            return false;
        }

        $this->initCart();
        if (empty($_SESSION['cart'])) {
            $_SESSION['error'] = 'Giỏ hàng trống';
            return false;
        }

        // Tạo khách hàng
        $customerId = $this->orderModel->createCustomer($customerData);
        if (!$customerId) {
            $_SESSION['error'] = 'Lỗi tạo đơn hàng';
            return false;
        }

        // Tạo đơn hàng
        $this->orderModel->createOrder($customerId, $_SESSION['cart']);
        
        // Xóa giỏ hàng
        $this->clearCart();
        
        $_SESSION['success'] = 'Đặt hàng thành công';
        return true;
    }
}
?>
