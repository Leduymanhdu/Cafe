<?php
require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../core/Database.php';

requireLogin();

$db = new Database();
$success = '';
$error = '';

// Get current user info
$userSql = "SELECT t.id, t.tendangnhap, t.email, kh.tenkh, kh.sodienthoai, kh.diachi, kh.avatar 
            FROM taikhoan t 
            LEFT JOIN khach_hang kh ON kh.taikhoan_id = t.id 
            WHERE t.tendangnhap = :username";
$user = $db->fetchOne($userSql, ['username' => Session::getUser()]);

if (!$user) {
    $_SESSION['error'] = 'Không tìm thấy thông tin người dùng';
    header('Location: ' . APP_URL);
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tenkh = trim($_POST['tenkh'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $sodienthoai = trim($_POST['sodienthoai'] ?? '');
    $diachi = trim($_POST['diachi'] ?? '');
    $matkhau_cu = $_POST['matkhau_cu'] ?? '';
    $matkhau_moi = $_POST['matkhau_moi'] ?? '';
    $xac_nhan_mk = $_POST['xac_nhan_mk'] ?? '';
    
    // Validate
    if (empty($tenkh)) {
        $error = 'Vui lòng nhập họ tên';
    } elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email không hợp lệ';
    } else {
        try {
            // Update email in taikhoan
            $updateUser = "UPDATE taikhoan SET email = :email WHERE id = :id";
            $db->query($updateUser, ['email' => $email, 'id' => $user['id']]);
            
            // Update or insert khach_hang info
            $checkKH = "SELECT idkh FROM khach_hang WHERE taikhoan_id = :uid";
            $khExists = $db->fetchOne($checkKH, ['uid' => $user['id']]);
            
            if ($khExists) {
                $updateKH = "UPDATE khach_hang 
                            SET tenkh = :tenkh, sodienthoai = :sdt, diachi = :diachi 
                            WHERE taikhoan_id = :uid";
                $db->query($updateKH, [
                    'tenkh' => $tenkh,
                    'sdt' => $sodienthoai,
                    'diachi' => $diachi,
                    'uid' => $user['id']
                ]);
            } else {
                $insertKH = "INSERT INTO khach_hang (taikhoan_id, tenkh, sodienthoai, diachi) 
                            VALUES (:uid, :tenkh, :sdt, :diachi)";
                $db->query($insertKH, [
                    'uid' => $user['id'],
                    'tenkh' => $tenkh,
                    'sdt' => $sodienthoai,
                    'diachi' => $diachi
                ]);
            }
            
            // Update password if provided
            if (!empty($matkhau_moi)) {
                if (empty($matkhau_cu)) {
                    $error = 'Vui lòng nhập mật khẩu cũ';
                } elseif ($matkhau_moi !== $xac_nhan_mk) {
                    $error = 'Mật khẩu mới không khớp';
                } else {
                    // Verify old password
                    $checkPass = "SELECT matkhau FROM taikhoan WHERE id = :id";
                    $passData = $db->fetchOne($checkPass, ['id' => $user['id']]);
                    
                    if (md5($matkhau_cu) === $passData['matkhau']) {
                        $updatePass = "UPDATE taikhoan SET matkhau = :pass WHERE id = :id";
                        $db->query($updatePass, ['pass' => md5($matkhau_moi), 'id' => $user['id']]);
                        $success = 'Cập nhật thông tin và mật khẩu thành công!';
                    } else {
                        $error = 'Mật khẩu cũ không đúng';
                    }
                }
            } else {
                $success = 'Cập nhật thông tin thành công!';
            }
            
            // Refresh user data
            $user = $db->fetchOne($userSql, ['username' => Session::getUser()]);
            
        } catch (Exception $e) {
            $error = 'Lỗi: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/../layouts/header.php';
?>

<main class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <h2 class="mb-4">
                <i class="fas fa-user-circle"></i> Thông Tin Tài Khoản
            </h2>
            
            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-body">
                    <form method="POST">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label"><strong>Tên đăng nhập</strong></label>
                                <input type="text" class="form-control" value="<?php echo escape($user['tendangnhap']); ?>" disabled>
                                <small class="text-muted">Không thể thay đổi tên đăng nhập</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><strong>Email</strong> <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" value="<?php echo escape($user['email']); ?>" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label"><strong>Họ và tên</strong> <span class="text-danger">*</span></label>
                            <input type="text" name="tenkh" class="form-control" value="<?php echo escape($user['tenkh'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label"><strong>Số điện thoại</strong></label>
                            <input type="tel" name="sodienthoai" class="form-control" value="<?php echo escape($user['sodienthoai'] ?? ''); ?>" placeholder="0123456789">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label"><strong>Địa chỉ</strong></label>
                            <textarea name="diachi" class="form-control" rows="3" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành phố"><?php echo escape($user['diachi'] ?? ''); ?></textarea>
                        </div>
                        
                        <hr class="my-4">
                        
                        <h5 class="mb-3"><i class="fas fa-lock"></i> Đổi Mật Khẩu (Tùy chọn)</h5>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Mật khẩu cũ</label>
                                <input type="password" name="matkhau_cu" class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Mật khẩu mới</label>
                                <input type="password" name="matkhau_moi" class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Xác nhận mật khẩu</label>
                                <input type="password" name="xac_nhan_mk" class="form-control">
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between mt-4">
                            <a href="<?php echo APP_URL; ?>" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Quay lại
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Lưu Thay Đổi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Order History Link -->
            <div class="mt-4 text-center">
                <a href="<?php echo APP_URL; ?>/views/pages/orders.php" class="btn btn-outline-primary">
                    <i class="fas fa-box"></i> Xem Đơn Hàng Của Tôi
                </a>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
