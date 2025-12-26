<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php?page=login");
    exit();
}

$errors = [];
$tenfile = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ok'])) {
    $idsp = filter_var($_POST['idsp'], FILTER_SANITIZE_STRING);
    $tensp = filter_var($_POST['tensp'], FILTER_SANITIZE_STRING);
    $idlsp = filter_var($_POST['idlsp'], FILTER_SANITIZE_STRING);
    $ttsp = filter_var($_POST['ttsp'], FILTER_SANITIZE_STRING);
    $gia = filter_var($_POST['gianhap'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

    // Validate thông tin
    if (empty($tensp)) $errors['tensp'] = "<span style='color:red;'>Chưa nhập tên sản phẩm</span>";
    if (empty($gia)) $errors['gia'] = "<span style='color:red;'>Chưa nhập giá</span>";
    if (empty($idlsp)) $errors['idlsp'] = "<span style='color:red;'>Chưa chọn loại sản phẩm</span>";

    // Xử lý file hình ảnh
    if (isset($_FILES['infile']) && $_FILES['infile']['error'] == UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $max_size = 5 * 1024 * 1024; // 5MB
        $file_type = $_FILES['infile']['type'];
        $file_size = $_FILES['infile']['size'];

        if (!in_array($file_type, $allowed_types)) {
            $errors['file'] = "<span style='color:red;'>Chỉ chấp nhận file .jpg, .png, .gif</span>";
        } elseif ($file_size > $max_size) {
            $errors['file'] = "<span style='color:red;'>File quá lớn, tối đa 5MB</span>";
        } else {
            $tenfile = $_FILES['infile']['name'];
            $path = '../images/';
            move_uploaded_file($_FILES['infile']['tmp_name'], $path . $tenfile);
        }
    } else {
        $errors['file'] = "<span style='color:red;'>Chưa chọn hình</span>";
    }

    // Thêm sản phẩm vào cơ sở dữ liệu
    if (empty($errors)) {
        try {
            $sql = "INSERT INTO san_pham (IDSP, IDLSP, TENSP, HINHSP, THONGTINSP, GIANHAP) VALUES (:idsp, :idlsp, :tensp, :hinhsp, :ttsp, :gianhap)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':idsp' => $idsp,
                ':idlsp' => $idlsp,
                ':tensp' => $tensp,
                ':hinhsp' => $tenfile,
                ':ttsp' => $ttsp,
                ':gianhap' => $gia
            ]);
            echo "<script>alert('Thêm thành công');</script>";
            echo "<script>location.href='index_admin.php?page=list_sanpham';</script>";
        } catch (PDOException $e) {
            echo "<div class='alert alert-danger'>Lỗi: " . $e->getMessage() . "</div>";
        }
    }
}

// Lấy danh mục sản phẩm
try {
    $sql = "SELECT IDLSP, TENLOAI FROM LOAI_SP";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Lỗi: " . $e->getMessage() . "</div>";
    $categories = [];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Trang quản lý bán hàng dành cho quản trị viên">
    <meta name="keywords" content="quản lý, admin, sản phẩm, THGV">
    <meta name="author" content="THGV">
    <title> Thêm sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        header {
            background-color: #1a1a1a;
            color: white;
            padding: 15px 0;
            position: relative;
            text-align: center;
        }
        nav {
            background-color: #2c2c2c;
            padding: 10px 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        nav ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        nav ul li {
            margin: 0 15px;
        }
        nav ul li a {
            color: white;
            text-decoration: none;
            font-size: 16px;
        }
        nav ul li a:hover {
            color: #cccccc;
        }
        .sidebar {
            width: 250px;
            background-color: #f8f9fa;
            padding: 20px;
            min-height: calc(90vh - 120px);
            position: fixed;
            top: 80px;
            left: 0;
            border-right: 1px solid #ddd;
        }
        .sidebar .nav-link {
            color: #333;
            padding: 10px 15px;
            display: block;
            font-size: 16px;
        }
        .sidebar .nav-link:hover {
            background-color: #e9ecef;
            border-radius: 5px;
        }
        .content {
            margin-left: 250px;
            padding: 20px;
            flex: 1;
        }
        .main {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
        }
        footer {
            background-color: #1a1a1a;
            color: white;
            text-align: center;
            padding: 10px 0;
            margin-top: auto;
        }
        .form-control, .form-select {
            max-width: 500px;
        }
        .error {
            color: red;
            font-size: 14px;
            margin-top: 5px;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
    <div class="container-fluid">
        <div class="row">
            <div class="sidebar">
                <h4>Menu Quản trị</h4>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="index_admin.php?page=list_sanpham">Danh sách sản phẩm</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index_admin.php?page=add_sanpham">Thêm sản phẩm</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index_admin.php?page=add_sanpham">Cập nhật sản phẩm</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Quản lý người dùng</a>
                    </li>
                </ul>
            </div>
            <div class="content">
                <div class="container">
                    <div class="main">
                        <h2>Thêm sản phẩm mới</h2>
                        <form method="post" enctype="multipart/form-data">
                            <table class="table table-hover table-striped">
                                <tr>
                                    <td>Mã sản phẩm:</td>
                                    <td><input name="idsp" type="text" class="form-control" value="<?php echo isset($idsp) ? htmlspecialchars($idsp) : ''; ?>" required></td>
                                </tr>
                                <tr>
                                    <td>Loại sản phẩm:</td>
                                    <td>
                                        <select class="form-select" name="idlsp">
                                            <option value="">-- Chọn loại --</option>
                                            <?php foreach ($categories as $row): ?>
                                                <option value="<?php echo $row['IDLSP']; ?>" <?php echo (isset($idlsp) && $idlsp == $row['IDLSP']) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($row['TENLOAI']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <div class="error"><?php echo $errors['idlsp'] ?? ''; ?></div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Tên sản phẩm:</td>
                                    <td>
                                        <input name="tensp" type="text" class="form-control" value="<?php echo isset($tensp) ? htmlspecialchars($tensp) : ''; ?>" required>
                                        <div class="error"><?php echo $errors['tensp'] ?? ''; ?></div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Hình ảnh sản phẩm:</td>
                                    <td>
                                        <input class="form-control" name="infile" type="file" accept=".jpg,.png,.gif" required>
                                        <div class="error"><?php echo $errors['file'] ?? ''; ?></div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Thông tin:</td>
                                    <td><textarea name="ttsp" class="form-control" rows="4"><?php echo isset($ttsp) ? htmlspecialchars($ttsp) : ''; ?></textarea></td>
                                </tr>
                                <tr>
                                    <td>Giá nhập:</td>
                                    <td>
                                        <input name="gianhap" type="number" step="0.01" class="form-control" value="<?php echo isset($gia) ? htmlspecialchars($gia) : ''; ?>" required>
                                        <div class="error"><?php echo $errors['gia'] ?? ''; ?></div>
                                    </td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td><button type="submit" name="ok" class="btn btn-primary">Thêm sản phẩm</button></td>
                                </tr>
                            </table>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</html>
<?php
ob_end_flush();
$conn = null;
?>