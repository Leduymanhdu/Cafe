<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once('libs/config.php');

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tennv = trim($_POST['tennv']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm']);

    if (empty($tennv) || empty($username) || empty($password) || empty($confirm)) {
        $error = "Vui lòng nhập đầy đủ thông tin!";
    } elseif ($password !== $confirm) {
        $error = "Mật khẩu nhập lại không khớp!";
    } elseif (strlen($username) < 4 || strlen($password) < 6) {
        $error = "Tên đăng nhập phải ít nhất 4 ký tự, mật khẩu phải ít nhất 6 ký tự!";
    } else {
        try {
            $stmt = $conn->prepare("SELECT * FROM NHANVIEN WHERE USERNAME = :username UNION SELECT * FROM USER WHERE USERNAME = :username");
            $stmt->execute([':username' => $username]);
            if ($stmt->rowCount() > 0) {
                $error = "Tên đăng nhập đã tồn tại!";
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO NHANVIEN (TENNV, USERNAME, PWD) VALUES (:tennv, :username, :pwd)");
                $stmt->execute([
                    ':tennv' => $tennv,
                    ':username' => $username,
                    ':pwd' => $hashedPassword
                ]);
                header("Location: login.php");
                exit();
            }
        } catch (PDOException $e) {
            $error = "Đăng ký thất bại: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký - THGV</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; }
        header { background-color: #333; color: white; text-align: center; padding: 10px; }
        nav { background-color: #444; padding: 10px; }
        nav ul { list-style-type: none; padding: 0; display: flex; justify-content: center; }
        nav ul li { margin: 0 15px; }
        nav ul li a { color: white; text-decoration: none; }
        nav ul li a:hover { color: #ddd; }
        .content { margin: 20px; display: flex; justify-content: center; }
        .main { padding: 20px; background-color: white; max-width: 500px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
        footer { background-color: #333; color: white; text-align: center; padding: 10px; position: fixed; bottom: 0; width: 100%; }
    </style>
</head>
<body>
    <header><h1>THGV - Đăng ký</h1></header>
    <nav>
        <ul>
            <li><a href="index.php">Trang chủ</a></li>
            <li><a href="list_sanpham.php">Sản phẩm</a></li>
            <li><a href="login.php">Đăng nhập</a></li>
            <li><a href="register.php">Đăng ký</a></li>
            <li><a href="contact.php">Liên hệ</a></li>
        </ul>
    </nav>
    <div class="content">
        <div class="main">
            <h3 class="text-center mb-4">Đăng ký tài khoản</h3>
            <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
            <form method="post">
                <div class="mb-3">
                    <label for="tennv" class="form-label">Họ và tên</label>
                    <input type="text" class="form-control" name="tennv" required>
                </div>
                <div class="mb-3">
                    <label for="username" class="form-label">Tên đăng nhập</label>
                    <input type="text" class="form-control" name="username" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Mật khẩu</label>
                    <input type="password" class="form-control" name="password" required>
                </div>
                <div class="mb-3">
                    <label for="confirm" class="form-label">Nhập lại mật khẩu</label>
                    <input type="password" class="form-control" name="confirm" required>
                </div>
                <button type="submit" class="btn btn-success w-100">Đăng ký</button>
                <div class="text-center mt-3">
                    <a href="login.php">Đã có tài khoản? Đăng nhập</a>
                </div>
            </form>
        </div>
    </div>
    <footer>
        <p>© 2025 THGV. All rights reserved.</p>
    </footer>
</body>
</html>

<?php
$conn = null;
?>