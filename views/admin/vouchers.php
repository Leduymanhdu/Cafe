<?php
require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../../models/Voucher.php';

// Check admin role
if (!isset($_SESSION['user']) || $_SESSION['user']['loaithanhvien'] != 1) {
    header('Location: ' . APP_URL . '/login.php');
    exit();
}

$db = new Database();
$voucher = new Voucher();
$success = '';
$error = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'create') {
        $data = [
            'ma_code' => strtoupper(trim($_POST['ma_code'])),
            'mo_ta' => trim($_POST['mo_ta']),
            'loai_giam' => $_POST['loai_giam'],
            'gia_tri_giam' => floatval($_POST['gia_tri_giam']),
            'giam_toi_da' => !empty($_POST['giam_toi_da']) ? floatval($_POST['giam_toi_da']) : null,
            'don_hang_toi_thieu' => floatval($_POST['don_hang_toi_thieu']),
            'so_luong' => !empty($_POST['so_luong']) ? intval($_POST['so_luong']) : null,
            'ngay_bat_dau' => $_POST['ngay_bat_dau'],
            'ngay_ket_thuc' => $_POST['ngay_ket_thuc'],
            'trang_thai' => $_POST['trang_thai']
        ];
        
        if ($voucher->createVoucher($data)) {
            $success = 'Tạo mã giảm giá thành công!';
        } else {
            $error = 'Không thể tạo mã giảm giá. Mã có thể đã tồn tại.';
        }
    } elseif ($action === 'update') {
        $id = intval($_POST['id']);
        $data = [
            'mo_ta' => trim($_POST['mo_ta']),
            'trang_thai' => $_POST['trang_thai']
        ];
        
        if ($voucher->updateVoucher($id, $data)) {
            $success = 'Cập nhật thành công!';
        } else {
            $error = 'Không thể cập nhật!';
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id']);
        if ($voucher->deleteVoucher($id)) {
            $success = 'Xóa thành công!';
        } else {
            $error = 'Không thể xóa!';
        }
    }
}

$vouchers = $voucher->getAllVouchers();

$pageTitle = 'Quản Lý Mã Giảm Giá';
include __DIR__ . '/layout-header.php';
?>

<style>
    /* Làm to các ô input trong form tạo voucher */
    .voucher-form .form-control {
        font-size: 1.15rem;
        padding: 1rem 1.25rem;
        height: auto;
        min-height: 55px;
        font-weight: 500;
    }
    
    .voucher-form label {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.6rem;
    }
    
    .voucher-form .form-group {
        margin-bottom: 1.75rem;
    }
    
    .voucher-form select.form-control {
        padding: 1rem 1.25rem;
        font-size: 1.1rem;
    }
    
    .voucher-form input[type="datetime-local"] {
        padding: 0.95rem 1.25rem;
    }
    
    .voucher-form .btn {
        font-size: 1.1rem;
        padding: 0.85rem 1.5rem;
        min-height: 55px;
    }
</style>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-ticket-alt"></i> Quản Lý Mã Giảm Giá
    </h1>
    
    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo $success; ?>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo $error; ?>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    <?php endif; ?>
    
    <!-- Create Voucher Form -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Tạo Mã Giảm Giá Mới</h6>
        </div>
        <div class="card-body">
            <form method="POST" class="voucher-form">
                <input type="hidden" name="action" value="create">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Mã Code <span class="text-danger">*</span></label>
                            <input type="text" name="ma_code" class="form-control" required placeholder="VD: CAFE50K">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Mô tả</label>
                            <input type="text" name="mo_ta" class="form-control" placeholder="VD: Giảm 10% cho khách hàng mới">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Loại giảm giá</label>
                            <select name="loai_giam" class="form-control" id="loaiGiam">
                                <option value="phan_tram">Phần trăm (%)</option>
                                <option value="tien_mat">Tiền mặt (VNĐ)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Giá trị giảm <span class="text-danger">*</span></label>
                            <input type="number" name="gia_tri_giam" class="form-control" required min="0" step="0.01">
                        </div>
                    </div>
                    <div class="col-md-4" id="giamToiDaDiv">
                        <div class="form-group">
                            <label>Giảm tối đa (VNĐ)</label>
                            <input type="number" name="giam_toi_da" class="form-control" min="0">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Đơn hàng tối thiểu (VNĐ)</label>
                            <input type="number" name="don_hang_toi_thieu" class="form-control" value="0" min="0">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Số lượng</label>
                            <input type="number" name="so_luong" class="form-control" min="1" placeholder="Để trống = không giới hạn">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Trạng thái</label>
                            <select name="trang_thai" class="form-control">
                                <option value="active">Kích hoạt</option>
                                <option value="inactive">Tạm ngưng</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-5">
                        <div class="form-group">
                            <label>Ngày bắt đầu <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="ngay_bat_dau" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-group">
                            <label>Ngày kết thúc <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="ngay_ket_thuc" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-plus"></i> Tạo
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Voucher List -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Danh Sách Mã Giảm Giá</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Mã Code</th>
                            <th>Mô tả</th>
                            <th>Loại/Giá trị</th>
                            <th>Tối thiểu</th>
                            <th>Số lượng</th>
                            <th>Thời gian</th>
                            <th>Trạng thái</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($vouchers as $v): ?>
                            <tr>
                                <td><strong><?php echo escape($v['ma_code']); ?></strong></td>
                                <td><?php echo escape($v['mo_ta']); ?></td>
                                <td>
                                    <?php if ($v['loai_giam'] === 'phan_tram'): ?>
                                        <?php echo $v['gia_tri_giam']; ?>%
                                        <?php if ($v['giam_toi_da']): ?>
                                            <br><small class="text-muted">Tối đa: <?php echo number_format($v['giam_toi_da']); ?> VNĐ</small>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <?php echo number_format($v['gia_tri_giam']); ?> VNĐ
                                    <?php endif; ?>
                                </td>
                                <td><?php echo number_format($v['don_hang_toi_thieu']); ?> VNĐ</td>
                                <td>
                                    <?php if ($v['so_luong']): ?>
                                        <?php echo $v['da_su_dung']; ?> / <?php echo $v['so_luong']; ?>
                                        <br><small class="text-success">Còn: <?php echo $v['con_lai']; ?></small>
                                    <?php else: ?>
                                        <span class="badge badge-info">Không giới hạn</span>
                                        <br><small>Đã dùng: <?php echo $v['da_su_dung']; ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small>
                                        <?php echo date('d/m/Y H:i', strtotime($v['ngay_bat_dau'])); ?><br>
                                        → <?php echo date('d/m/Y H:i', strtotime($v['ngay_ket_thuc'])); ?>
                                    </small>
                                </td>
                                <td>
                                    <?php if ($v['trang_thai'] === 'active'): ?>
                                        <?php 
                                        $now = time();
                                        $start = strtotime($v['ngay_bat_dau']);
                                        $end = strtotime($v['ngay_ket_thuc']);
                                        ?>
                                        <?php if ($now < $start): ?>
                                            <span class="badge badge-warning">Chưa bắt đầu</span>
                                        <?php elseif ($now > $end): ?>
                                            <span class="badge badge-secondary">Hết hạn</span>
                                        <?php else: ?>
                                            <span class="badge badge-success">Đang hoạt động</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Tạm ngưng</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Xác nhận xóa?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $v['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle "Giảm tối đa" field based on discount type
document.getElementById('loaiGiam').addEventListener('change', function() {
    const giamToiDaDiv = document.getElementById('giamToiDaDiv');
    if (this.value === 'tien_mat') {
        giamToiDaDiv.style.display = 'none';
    } else {
        giamToiDaDiv.style.display = 'block';
    }
});
</script>

<?php include __DIR__ . '/layout-footer.php'; ?>
