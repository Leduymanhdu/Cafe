<?php
/**
 * Admin User Management - Quản lý người dùng (sạch, không lỗi)
 */

require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../controllers/AdminController.php';

$pageTitle = 'Quản Lý Người Dùng';
include __DIR__ . '/layout-header.php';

$admin = new AdminController();

// Handle POST actions: add and update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add_user') {
        $payload = [
            'tendangnhap' => trim($_POST['tendangnhap'] ?? ''),
            'matkhau' => trim($_POST['matkhau'] ?? ''),
            'hoten' => trim($_POST['hoten'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'dienthoai' => trim($_POST['dienthoai'] ?? ''),
            'diachi' => trim($_POST['diachi'] ?? ''),
            'loaithanhvien' => intval($_POST['loaithanhvien'] ?? 0),
        ];
        $res = $admin->createUser($payload);
        $_SESSION[$res['success'] ? 'success' : 'error'] = $res['message'];
        header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
        exit;
    }

    if ($action === 'update_user') {
        $id = intval($_POST['id'] ?? 0);
        $payload = [
            'hoten' => trim($_POST['hoten'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'dienthoai' => trim($_POST['dienthoai'] ?? ''),
            'diachi' => trim($_POST['diachi'] ?? ''),
            'loaithanhvien' => intval($_POST['loaithanhvien'] ?? 0),
            'matkhau' => trim($_POST['matkhau'] ?? ''), // optional
        ];
        $res = $admin->updateUserData($id, $payload);
        $_SESSION[$res['success'] ? 'success' : 'error'] = $res['message'];
        header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
        exit;
    }
}

// Pagination
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 20;
$data = $admin->getUsers($page, $limit);
?>

<div class="container-fluid">
    <!-- Page Header -->
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h2 style="margin:0;">Quản Lý Người Dùng</h2>
        <button class="btn btn-primary" onclick="openModal('addUserModal')">
            <i class="fas fa-user-plus"></i> Thêm Người Dùng
        </button>
    </div>

    <!-- Flash Messages -->
    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success" role="alert"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <!-- Filters -->
    <div style="background:#fff;padding:15px;border-radius:10px;margin-bottom:15px;display:flex;gap:10px;">
        <input id="userSearch" type="text" placeholder="Tìm kiếm tên, email, username..." style="flex:1;padding:10px;border:1px solid #ddd;border-radius:6px;">
        <select id="roleFilter" style="padding:10px;border:1px solid #ddd;border-radius:6px;">
            <option value="">-- Tất cả vai trò --</option>
            <option value="0">Khách Hàng</option>
            <option value="1">Quản Trị Viên</option>
        </select>
    </div>

    <!-- Users Table -->
    <div class="admin-table">
        <table id="usersTable">
            <thead>
                <tr>
                    <th style="width:48px;"><input type="checkbox" id="selectAll"></th>
                    <th>Tên Đăng Nhập</th>
                    <th>Họ Tên</th>
                    <th>Email</th>
                    <th>Điện Thoại</th>
                    <th style="width:120px;">Vai Trò</th>
                    <th style="width:120px;">Trạng Thái</th>
                    <th style="width:160px;">Hành Động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data['users'])): ?>
                    <?php foreach ($data['users'] as $user): ?>
                        <tr data-role="<?php echo intval($user['loaithanhvien']); ?>">
                            <td><input type="checkbox" class="user-checkbox" value="<?php echo $user['id']; ?>"></td>
                            <td>
                                <strong><?php echo htmlspecialchars($user['tendangnhap']); ?></strong><br>
                                <small style="color:#7f8c8d;">ID: <?php echo intval($user['id']); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($user['hoten'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($user['email'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($user['dienthoai'] ?? ''); ?></td>
                            <td>
                                <span class="badge" style="background-color: <?php echo ($user['loaithanhvien'] == 1 ? '#e74c3c' : '#3498db'); ?>; color:#fff;">
                                    <?php echo ($user['loaithanhvien'] == 1 ? 'Admin' : 'Khách'); ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge <?php echo ($user['enable'] == 1 ? 'active' : 'inactive'); ?>">
                                    <?php echo ($user['enable'] == 1 ? 'Hoạt động' : 'Ẩn'); ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning" style="padding:6px 10px;"
                                        data-id="<?php echo intval($user['id']); ?>"
                                        data-username="<?php echo htmlspecialchars($user['tendangnhap']); ?>"
                                        data-hoten="<?php echo htmlspecialchars($user['hoten'] ?? ''); ?>"
                                        data-email="<?php echo htmlspecialchars($user['email'] ?? ''); ?>"
                                        data-dienthoai="<?php echo htmlspecialchars($user['dienthoai'] ?? ''); ?>"
                                        data-diachi="<?php echo htmlspecialchars($user['diachi'] ?? ''); ?>"
                                        data-role="<?php echo intval($user['loaithanhvien']); ?>"
                                        onclick="openEditUser(this)">
                                    <i class="fas fa-edit"></i> Sửa
                                </button>
                                <button class="btn btn-sm btn-danger" style="padding:6px 10px;" onclick="deleteUser(<?php echo intval($user['id']); ?>, '<?php echo htmlspecialchars($user['hoten'] ?? $user['tendangnhap']); ?>')">
                                    <i class="fas fa-trash"></i> Xóa
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align:center;padding:32px;color:#7f8c8d;">
                            <i class="fas fa-users" style="font-size:42px;opacity:0.3;"></i><br>
                            <strong>Không có người dùng nào</strong>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if (!empty($data['totalPages']) && $data['totalPages'] > 1): ?>
        <div class="pagination">
            <?php if ($data['page'] > 1): ?>
                <a href="?page=1"><i class="fas fa-angle-double-left"></i> Đầu</a>
                <a href="?page=<?php echo $data['page'] - 1; ?>">Trước</a>
            <?php endif; ?>
            <span>Trang <?php echo $data['page']; ?> / <?php echo $data['totalPages']; ?></span>
            <?php if ($data['page'] < $data['totalPages']): ?>
                <a href="?page=<?php echo $data['page'] + 1; ?>">Tiếp</a>
                <a href="?page=<?php echo $data['totalPages']; ?>">Cuối <i class="fas fa-angle-double-right"></i></a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Add User Modal -->
<div id="addUserModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h5>Thêm Người Dùng</h5>
            <button class="modal-close" onclick="closeModal('addUserModal')">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="add_user">
            <div class="form-group">
                <label>Tên Đăng Nhập *</label>
                <input type="text" name="tendangnhap" required>
            </div>
            <div class="form-group">
                <label>Mật Khẩu *</label>
                <input type="password" name="matkhau" required>
            </div>
            <div class="form-group">
                <label>Họ Tên</label>
                <input type="text" name="hoten">
            </div>
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Điện Thoại</label>
                <input type="tel" name="dienthoai">
            </div>
            <div class="form-group">
                <label>Địa Chỉ</label>
                <input type="text" name="diachi">
            </div>
            <div class="form-group">
                <label>Vai Trò</label>
                <select name="loaithanhvien">
                    <option value="0">Khách Hàng</option>
                    <option value="1">Quản Trị Viên</option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addUserModal')">Hủy</button>
                <button type="submit" class="btn btn-primary">Lưu</button>
            </div>
        </form>
    </div>
}</div>

<!-- Edit User Modal -->
<div id="editUserModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h5>Sửa Người Dùng</h5>
            <button class="modal-close" onclick="closeModal('editUserModal')">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="update_user">
            <input type="hidden" name="id" id="edit_id">
            <div class="form-group">
                <label>Tên Đăng Nhập</label>
                <input type="text" id="edit_username" disabled>
            </div>
            <div class="form-group">
                <label>Họ Tên</label>
                <input type="text" name="hoten" id="edit_hoten">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" id="edit_email">
            </div>
            <div class="form-group">
                <label>Điện Thoại</label>
                <input type="tel" name="dienthoai" id="edit_dienthoai">
            </div>
            <div class="form-group">
                <label>Địa Chỉ</label>
                <input type="text" name="diachi" id="edit_diachi">
            </div>
            <div class="form-group">
                <label>Vai Trò</label>
                <select name="loaithanhvien" id="edit_role">
                    <option value="0">Khách Hàng</option>
                    <option value="1">Quản Trị Viên</option>
                </select>
            </div>
            <div class="form-group">
                <label>Mật Khẩu (để trống nếu giữ nguyên)</label>
                <input type="password" name="matkhau" id="edit_matkhau">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editUserModal')">Hủy</button>
                <button type="submit" class="btn btn-primary">Cập nhật</button>
            </div>
        </form>
    </div>
}</div>

<script>
function openModal(id){
  document.getElementById(id).classList.add('show');
}
function closeModal(id){
  document.getElementById(id).classList.remove('show');
}

function openEditUser(btn){
  document.getElementById('edit_id').value = btn.dataset.id;
  document.getElementById('edit_username').value = btn.dataset.username;
  document.getElementById('edit_hoten').value = btn.dataset.hoten;
  document.getElementById('edit_email').value = btn.dataset.email;
  document.getElementById('edit_dienthoai').value = btn.dataset.dienthoai;
  document.getElementById('edit_diachi').value = btn.dataset.diachi;
  document.getElementById('edit_role').value = btn.dataset.role;
  document.getElementById('edit_matkhau').value = '';
  openModal('editUserModal');
}

function deleteUser(id, name){
  if(!confirm('Xóa vĩnh viễn người dùng \"' + name + '\"? Hành động này không thể hoàn tác.')) return;
  fetch('<?php echo APP_URL; ?>/api/admin/delete-user.php', {
    method: 'POST',
    headers: { 'Content-Type':'application/x-www-form-urlencoded' },
    body: 'id=' + encodeURIComponent(id)
  })
  .then(r=>r.json())
  .then(d=>{ if(d.success) location.reload(); else alert(d.message||'Lỗi xóa người dùng'); })
  .catch(e=>alert('Lỗi: ' + e));
}

// Client-side search & filter
const searchInput = document.getElementById('userSearch');
const roleFilter = document.getElementById('roleFilter');
const rows = Array.from(document.querySelectorAll('#usersTable tbody tr'));

function applyFilters(){
  const q = (searchInput.value || '').toLowerCase();
  const role = roleFilter.value;
  rows.forEach(tr => {
    const text = tr.innerText.toLowerCase();
    const matchQ = !q || text.includes(q);
    const matchRole = !role || tr.dataset.role === role;
    tr.style.display = (matchQ && matchRole) ? '' : 'none';
  });
}

searchInput.addEventListener('input', applyFilters);
roleFilter.addEventListener('change', applyFilters);

// Select all
const selectAll = document.getElementById('selectAll');
if (selectAll) {
  selectAll.addEventListener('change', function(){
    document.querySelectorAll('.user-checkbox').forEach(cb => cb.checked = selectAll.checked);
  });
}
</script>

<?php include __DIR__ . '/layout-footer.php'; ?>
