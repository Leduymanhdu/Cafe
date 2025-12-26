<?php
require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../models/Message.php';

$messageModel = new Message();

// Lấy thông tin admin
$adminInfo = $messageModel->getAdminInfo();

// Kiểm tra người dùng đã đăng nhập chưa
$isLoggedIn = isset($_SESSION['user']);
$currentUser = $_SESSION['user'] ?? null;

// Xử lý gửi tin nhắn
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    if (!$isLoggedIn) {
        $_SESSION['error'] = 'Vui lòng đăng nhập để gửi tin nhắn!';
    } else {
        $tieuDe = trim($_POST['tieu_de'] ?? '');
        $noiDung = trim($_POST['noi_dung'] ?? '');
        
        if (empty($noiDung)) {
            $_SESSION['error'] = 'Vui lòng nhập nội dung tin nhắn!';
        } else {
            $result = $messageModel->sendMessage(
                $currentUser['id'],
                $adminInfo['id'],
                $tieuDe,
                $noiDung
            );
            
            if ($result) {
                $_SESSION['success'] = 'Đã gửi tin nhắn thành công! Admin sẽ phản hồi sớm nhất.';
                header('Location: ' . $_SERVER['PHP_SELF']);
                exit();
            } else {
                $_SESSION['error'] = 'Có lỗi xảy ra. Vui lòng thử lại!';
            }
        }
    }
}

// Lấy lịch sử tin nhắn nếu đã đăng nhập
$messages = [];
if ($isLoggedIn && $adminInfo) {
    $messages = $messageModel->getConversation($currentUser['id'], $adminInfo['id']);
    // Đánh dấu tin nhắn từ admin là đã đọc
    $messageModel->markAllAsRead($currentUser['id'], $adminInfo['id']);
}

include __DIR__ . '/../layouts/header.php';
?>

<style>
.contact-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 40px 20px;
}

.admin-info-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 15px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.admin-avatar {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 48px;
    color: #667eea;
    margin: 0 auto 20px;
}

.message-container {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.chat-box {
    max-height: 500px;
    overflow-y: auto;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 10px;
    margin-bottom: 20px;
}

.message-item {
    margin-bottom: 20px;
    display: flex;
    gap: 10px;
}

.message-item.sent {
    flex-direction: row-reverse;
}

.message-bubble {
    max-width: 70%;
    padding: 12px 18px;
    border-radius: 18px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.message-item.received .message-bubble {
    background: white;
    border-bottom-left-radius: 4px;
}

.message-item.sent .message-bubble {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-bottom-right-radius: 4px;
}

.message-header {
    font-weight: 600;
    margin-bottom: 5px;
    font-size: 14px;
}

.message-item.received .message-header {
    color: #667eea;
}

.message-time {
    font-size: 11px;
    opacity: 0.7;
    margin-top: 5px;
}

.message-form {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
}

.info-item i {
    width: 30px;
    text-align: center;
    font-size: 20px;
}
</style>

<div class="contact-container">
    <!-- Thông tin Admin -->
    <div class="admin-info-card">
        <div class="admin-avatar">
            <i class="fas fa-user-shield"></i>
        </div>
        <h2 class="text-center mb-4">Thông Tin Liên Hệ - Quản Trị Viên</h2>
        
        <?php if ($adminInfo): ?>
            <div class="row">
                <div class="col-md-6 offset-md-3">
                    <div class="info-item">
                        <i class="fas fa-user"></i>
                        <span><strong><?php echo escape($adminInfo['hoten']); ?></strong></span>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-envelope"></i>
                        <span><?php echo escape($adminInfo['email']); ?></span>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-phone"></i>
                        <span><?php echo escape($adminInfo['dienthoai']); ?></span>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php echo escape($adminInfo['diachi']); ?></span>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Hộp tin nhắn -->
    <div class="message-container">
        <h3 class="mb-4">
            <i class="fas fa-comments"></i> Nhắn Tin Với Admin
        </h3>

        <?php if (!$isLoggedIn): ?>
            <div class="alert alert-warning">
                <i class="fas fa-info-circle"></i> 
                Vui lòng <a href="<?php echo APP_URL; ?>/login.php" class="alert-link">đăng nhập</a> 
                để gửi tin nhắn cho admin.
            </div>
        <?php else: ?>
            
            <!-- Lịch sử tin nhắn -->
            <?php if (!empty($messages)): ?>
                <div class="chat-box">
                    <?php foreach ($messages as $msg): ?>
                        <div class="message-item <?php echo $msg['nguoi_gui_id'] == $currentUser['id'] ? 'sent' : 'received'; ?>">
                            <div class="message-bubble">
                                <div class="message-header">
                                    <?php echo $msg['nguoi_gui_id'] == $currentUser['id'] ? 'Bạn' : escape($msg['nguoi_gui_ten']); ?>
                                </div>
                                <?php if (!empty($msg['tieu_de'])): ?>
                                    <div style="font-weight: 600; margin-bottom: 5px;">
                                        <?php echo escape($msg['tieu_de']); ?>
                                    </div>
                                <?php endif; ?>
                                <div><?php echo nl2br(escape($msg['noi_dung'])); ?></div>
                                <div class="message-time">
                                    <?php echo date('d/m/Y H:i', strtotime($msg['created_at'])); ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Chưa có tin nhắn nào. Hãy gửi tin nhắn đầu tiên!
                </div>
            <?php endif; ?>

            <!-- Form gửi tin nhắn -->
            <form method="POST" class="message-form">
                <div class="mb-3">
                    <label for="tieu_de" class="form-label">Tiêu đề (không bắt buộc)</label>
                    <input type="text" class="form-control" id="tieu_de" name="tieu_de" placeholder="Nhập tiêu đề...">
                </div>

                <div class="mb-3">
                    <label for="noi_dung" class="form-label">Nội dung tin nhắn *</label>
                    <textarea class="form-control" id="noi_dung" name="noi_dung" rows="4" 
                              placeholder="Nhập nội dung tin nhắn..." required></textarea>
                </div>

                <button type="submit" name="send_message" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Gửi Tin Nhắn
                </button>
            </form>
        <?php endif; ?>
    </div>

    <!-- Thông tin hỗ trợ -->
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card text-center p-4">
                <i class="fas fa-clock text-primary" style="font-size: 48px; margin-bottom: 15px;"></i>
                <h5>Giờ Làm Việc</h5>
                <p class="text-muted mb-0">Thứ 2 - Thứ 6: 8:00 - 17:00</p>
                <p class="text-muted">Thứ 7 - CN: 9:00 - 15:00</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center p-4">
                <i class="fas fa-headset text-success" style="font-size: 48px; margin-bottom: 15px;"></i>
                <h5>Hỗ Trợ Khách Hàng</h5>
                <p class="text-muted mb-0">Hotline: <?php echo escape($adminInfo['dienthoai'] ?? '0123456789'); ?></p>
                <p class="text-muted">Email: <?php echo escape($adminInfo['email'] ?? 'admin@webbanhang.com'); ?></p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center p-4">
                <i class="fas fa-shipping-fast text-warning" style="font-size: 48px; margin-bottom: 15px;"></i>
                <h5>Giao Hàng</h5>
                <p class="text-muted mb-0">Miễn phí ship đơn > 500k</p>
                <p class="text-muted">Giao hàng toàn quốc</p>
            </div>
        </div>
    </div>
</div>

<script>
// Auto scroll to bottom of chat
document.addEventListener('DOMContentLoaded', function() {
    const chatBox = document.querySelector('.chat-box');
    if (chatBox) {
        chatBox.scrollTop = chatBox.scrollHeight;
    }
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
