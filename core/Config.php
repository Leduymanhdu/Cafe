<?php
/**
 * Configuration File
 * Cấu hình chung cho ứng dụng
 */

// Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'webbanhang');

// Application
define('APP_NAME', 'The Coffee House - Quán Cà Phê');
define('APP_URL', 'http://localhost:8888/web');
define('APP_PATH', __DIR__ . '/..');

// Paths
define('UPLOAD_PATH', APP_PATH . '/upload/');
define('UPLOAD_URL', APP_URL . '/upload/');
define('VIEWS_PATH', APP_PATH . '/views/');
define('ASSETS_URL', APP_URL . '/assets/');

// Session
define('SESSION_TIMEOUT', 3600); // 1 giờ

// Pagination
define('ITEMS_PER_PAGE', 12);

// Featured rules
define('FEATURED_MIN_PURCHASES', 100); // Số lượt mua tối thiểu để nổi bật
define('FEATURED_LIMIT', 6); // Số lượng hiển thị trên trang chủ

// Currency
define('CURRENCY', '₫');
define('CURRENCY_CODE', 'VND');

// Admin email
define('ADMIN_EMAIL', 'admin@webshop.com');

// Timezone
date_default_timezone_set('Asia/Ho_Chi_Minh');
?>
