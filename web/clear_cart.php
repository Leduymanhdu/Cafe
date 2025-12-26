<?php
session_start();

// Xóa giỏ hàng
unset($_SESSION['cart']);
$_SESSION['cart'] = [];

echo "<script>
    alert('Đã xóa toàn bộ giỏ hàng!');
    window.location.href='index.php';
</script>";
?>
