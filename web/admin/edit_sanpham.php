<?php
ob_start();
require_once '../libs/config.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php?page=login");
    exit();
}

$id = $_GET['idsp'] ?? '';
$data = [];
$errors = [];

try {
    if ($id) {
        $sql = "SELECT IDSP, IDLSP, TENSP, GIANHAP, HINHSP, THONGTINSP FROM SAN_PHAM WHERE IDSP = :idsp";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':idsp' => $id]);
        $sp = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($sp) {
            $data = $sp;
        } else {
            echo "<div class='alert alert-danger'>Sản phẩm không tồn tại.</div>";
            exit();
        }
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ok'])) {
        $tenfile = $data['HINHSP'] ?? '';
        if (isset($_FILES['infile']) && $_FILES['infile']['error'] == UPLOAD_ERR_OK) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            $max_size = 5 * 1024 * 1024;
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
        }

        $idsp = filter_var($_POST['idsp'], FILTER_SANITIZE_STRING);
        $tensp = filter_var($_POST['tensp'], FILTER_SANITIZE_STRING);
        $idlsp = filter_var($_POST['idlsp'], FILTER_SANITIZE_STRING);
        $gia = filter_var($_POST['gianhap'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $ttsp = filter_var($_POST['ttsp'], FILTER_SANITIZE_STRING);

        if (empty($tensp)) $errors['tensp'] = "<span style='color:red;'>Chưa nhập tên sản phẩm</span>";
        if (empty($gia) && $gia !== '0') $errors['gia'] = "<span style='color:red;'>Chưa nhập giá</span>";

        if (empty($errors)) {
            $sql = "UPDATE SAN_PHAM SET IDLSP = :idlsp, TENSP = :tensp, HINHSP = :hinhsp, THONGTINSP = :ttsp, GIANHAP = :gianhap WHERE IDSP = :idsp";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':idlsp' => $idlsp,
                ':tensp' => $tensp,
                ':hinhsp' => $tenfile,
                ':ttsp' => $ttsp,
                ':gianhap' => $gia,
                ':idsp' => $idsp
            ]);

            echo "<script>alert('Cập nhật thành công');</script>";
            echo "<script>location.href='?page=list_sanpham';</script>";
        }
    }
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Lỗi: " . $e->getMessage() . "</div>";
}

try {
    $sql = "SELECT IDLSP, TENLOAI FROM SAN_PHAM";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Lỗi: " . $e->getMessage() . "</div>";
    $categories = [];
}

ob_end_flush();
?>

<div class="main">
    <form method="post" enctype="multipart/form-data">
        <table class="table table-hover table-striped">
            <tr>
                <td>Mã sản phẩm:</td>
                <td><input name="idsp" readonly type="text" class="form-control" value="<?php echo htmlspecialchars($data['IDSP'] ?? ''); ?>" /></td>
            </tr>
            <tr>
                <td>Loại sản phẩm:</td>
                <td>
                    <select class="form-select" name="idlsp">
                        <option value="">-- Chọn loại --</option>
                        <?php foreach ($categories as $row): ?>
                            <option value="<?php echo htmlspecialchars($row['IDLSP']); ?>" <?php echo ($row['IDLSP'] == ($data['IDLSP'] ?? '')) ? "selected" : ""; ?>>
                                <?php echo htmlspecialchars($row['TENLOAI']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Tên sản phẩm:</td>
                <td>
                    <input name="tensp" type="text" class="form-control" value="<?php echo htmlspecialchars($data['TENSP'] ?? ''); ?>" />
                    <div class="error"><?php echo $errors['tensp'] ?? ''; ?></div>
                </td>
            </tr>
            <tr>
                <td>Hình ảnh sản phẩm:</td>
                <td>
                    <label class="text-primary"><?php echo htmlspecialchars($data['HINHSP'] ?? ''); ?></label>
                    <input class="form-control" name="infile" type="file" accept=".jpg,.png,.gif">
                    <div class="error"><?php echo $errors['file'] ?? ''; ?></div>
                </td>
            </tr>
            <tr>
                <td>Thông tin:</td>
                <td><textarea name="ttsp" class="form-control" rows="4"><?php echo htmlspecialchars($data['THONGTINSP'] ?? ''); ?></textarea></td>
            </tr>
            <tr>
                <td>Giá nhập:</td>
                <td>
                    <input name="gianhap" type="number" step="0.01" class="form-control" value="<?php echo htmlspecialchars($data['GIANHAP'] ?? ''); ?>" />
                    <div class="error"><?php echo $errors['gia'] ?? ''; ?></div>
                </td>
            </tr>
            <tr>
                <td></td>
                <td><button type="submit" name="ok" class="btn btn-success">Cập nhật sản phẩm</button></td>
            </tr>
        </table>
    </form>
</div>