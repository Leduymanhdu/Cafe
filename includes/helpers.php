<?php
/**
 * Helper Functions
 * Các hàm tiện ích chung cho ứng dụng
 */

/**
 * Format tiền tệ
 */
function formatPrice($price) {
    return number_format($price, 0, ',', '.') . ' ' . CURRENCY;
}

/**
 * Format ngày
 */
function formatDate($date, $format = 'd/m/Y H:i:s') {
    return date($format, strtotime($date));
}

/**
 * Kiểm tra URL active
 */
function isActive($page) {
    $current = basename($_SERVER['PHP_SELF'], '.php');
    return $current === $page ? 'active' : '';
}

/**
 * Tạo slug từ chuỗi
 */
function createSlug($string) {
    $string = strtolower(trim($string));
    $string = preg_replace('/[^\w\s-]/', '', $string);
    $string = preg_replace('/[\s_]+/', '-', $string);
    $string = preg_replace('/^-+|-+$/', '', $string);
    return $string;
}

/**
 * Redirect
 */
function redirect($url) {
    header('Location: ' . $url);
    exit;
}

/**
 * Get query parameter
 */
function getQueryParam($key, $default = null) {
    return isset($_GET[$key]) ? $_GET[$key] : $default;
}

/**
 * Get post parameter
 */
function getPostParam($key, $default = null) {
    return isset($_POST[$key]) ? $_POST[$key] : $default;
}

/**
 * Hiển thị message
 */
function showMessage() {
    if (isset($_SESSION['success'])) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">';
        echo $_SESSION['success'];
        echo '<button type="button" class="close" data-dismiss="alert"><span>&times;</span></button></div>';
        unset($_SESSION['success']);
    }
    if (isset($_SESSION['error'])) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
        echo $_SESSION['error'];
        echo '<button type="button" class="close" data-dismiss="alert"><span>&times;</span></button></div>';
        unset($_SESSION['error']);
    }
}

/**
 * Kiểm tra đăng nhập
 */
function requireLogin() {
    if (!Session::isLoggedIn()) {
        redirect(APP_URL . '/login.php');
    }
}

/**
 * Escape HTML
 */
function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Tính tổng giỏ hàng
 */
function getCartTotal($cart, $products) {
    $total = 0;
    foreach ($cart as $item) {
        foreach ($products as $product) {
            if ($product['masp'] == $item['masp']) {
                $total += $product['dongiamoi'] * $item['soluong'];
            }
        }
    }
    return $total;
}
?>
