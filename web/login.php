<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once('libs/config.php');

$msg = "";

if (isset($_POST['dangnhap'])) {
    $username = trim($_POST['txtuser']);
    $password = trim($_POST['txtpwd']);

    if (empty($username) || empty($password)) {
        $msg = "Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.";
    } else {
        try {
            $sql = "SELECT USERNAME, PWD, ROLE FROM NHANVIEN WHERE USERNAME = :username UNION SELECT USERNAME, PWD, ROLE FROM USER WHERE USERNAME = :username";
            $stmt = $conn->prepare($sql);
            $stmt->execute([':username' => $username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user) {
                $msg = "Tên đăng nhập không tồn tại.";
            } elseif (!password_verify($password, $user['PWD'])) {
                $msg = "Mật khẩu không đúng.";
            } else {
                $_SESSION['username'] = $user['USERNAME'];
                $_SESSION['role'] = $user['ROLE'];

                if ($user['ROLE'] == 'admin') {
                    header("Location: admin/index_admin.php");
                } else {
                    header("Location: user/index_user.php");
                }
                exit();
            }
        } catch (PDOException $e) {
            $msg = "Lỗi kết nối cơ sở dữ liệu: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - THGV</title>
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
    <div class="content">
        <div class="main">
            <h3 class="text-center mb-4">Đăng nhập</h3>
            <?php if (!empty($msg)) echo "<div class='alert alert-danger'>$msg</div>"; ?>
            <form method="post">
                <div class="mb-3">
                    <label for="txtuser" class="form-label">Tên đăng nhập</label>
                    <input type="text" class="form-control" id="txtuser" name="txtuser" required>
                </div>
                <div class="mb-3">
                    <label for="txtpwd" class="form-label">Mật khẩu</label>
                    <input type="password" class="form-control" id="txtpwd" name="txtpwd" required>
                </div>
                <button type="submit" name="dangnhap" class="btn btn-primary w-100">Đăng nhập</button>
                <div class="text-center mt-3">
                    <a href="register.php">Chưa có tài khoản? Đăng ký</a>
                </div>
            </form>
        </div>
    </div>
    <footer>
        <p> All rights reserved.</p>
    </footer>
</body>
</html>

<?php
$conn = null;
?>