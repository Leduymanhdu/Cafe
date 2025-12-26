<?php
session_start();
require_once('../libs/config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['type']) && $_POST['type'] === 'addcart') {
    $product_id = intval($_POST['product_code'] ?? 0);
    $quantity = intval($_POST['quantity'] ?? 1);
    
    if ($product_id > 0 && $quantity > 0) {
        // Initialize cart if not exists
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        // Check if product already in cart
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = ['quantity' => $quantity];
        }
        
        echo "<script>
            alert('Đã thêm sản phẩm vào giỏ hàng!');
            window.location.href='../index.php?page=cart';
        </script>";
    } else {
        echo "<script>
            alert('Lỗi: Thông tin sản phẩm không hợp lệ!');
            history.back();
        </script>";
    }
} else {
    header('Location: ../index.php');
}
?>
