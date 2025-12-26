<?php
session_start();
include('../libs/config.php');

// Empty cart
if (isset($_GET["emptycart"]) && $_GET["emptycart"] == 1) {
    $return_url = base64_decode($_GET["return_url"]);
    session_destroy();
    header('Location: ' . $return_url);
    exit();
}

// Update cart
if (isset($_POST["update"]) && $_POST["update"] == 'update') {
    $qty = $_POST['quantity'];
    $return_url = base64_decode($_POST["return_url"]);
    foreach ($qty as $key => $sl) {
        if ($sl == 0) {
            unset($_SESSION['cart'][$key]);
        } else {
            $_SESSION['cart'][$key]['quantity'] = $sl;
        }
    }
    header('Location: ' . $return_url);
    exit();
}

// Add to cart
if (isset($_POST["type"]) && $_POST["type"] == 'addcart') {
    $id = filter_var($_POST["product_code"], FILTER_SANITIZE_NUMBER_INT);
    $quantity = filter_var($_POST["quantity"], FILTER_SANITIZE_NUMBER_INT);
    $return_url = base64_decode($_POST["return_url"]);

    try {
        $sql = "SELECT tensp, gianhap FROM san_pham WHERE idsp = :idsp LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':idsp' => $id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($product) {
            $name = $product['tensp'];
            $price = $product['gianhap'];

            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['quantity'] += $quantity ?: 1;
            } else {
                $_SESSION['cart'][$id] = [
                    "quantity" => $quantity ?: 1,
                    "name" => $name,
                    "price" => $price
                ];
            }
        } else {
            echo "Sản phẩm không tồn tại.";
        }
    } catch (PDOException $e) {
        echo "Lỗi: " . $e->getMessage();
    }

    header('Location: ' . $return_url);
    exit();
}

// Remove item from cart
if (isset($_GET["removep"]) && isset($_GET["return_url"]) && isset($_SESSION['cart'])) {
    $product_code = filter_var($_GET["removep"], FILTER_SANITIZE_NUMBER_INT);
    $return_url = base64_decode($_GET["return_url"]);
    if (isset($_SESSION['cart'][$product_code])) {
        unset($_SESSION['cart'][$product_code]);
    }
    header('Location: ' . $return_url);
    exit();
}

$conn = null;
?>