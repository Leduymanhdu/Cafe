<?php
/**
 * Admin Messages - Quản lý tin nhắn
 */

require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../models/Message.php';

$pageTitle = 'Quản Lý Tin Nhắn';
include __DIR__ . '/layout-header.php';

$messageModel = new Message();
$currentAdmin = $_SESSION['user'];

// Xử lý gửi tin nhắn
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_reply'])) {
    $nguoiNhanId = intval($_POST['nguoi_nhan_id'] ?? 0);
    $noiDung = trim($_POST['noi_dung'] ?? '');
    
    if ($nguoiNhanId && $noiDung) {
        $result = $messageModel->sendMessage(
            $currentAdmin['id'],
            $nguoiNhanId,
            '',
            $noiDung
        );
        
        if ($result) {
            $_SESSION['success'] = 'Đã gửi tin nhắn thành công!';
        } else {
            $_SESSION['error'] = 'Có lỗi xảy ra khi gửi tin nhắn!';
        }
    }
    header('Location: ' . $_SERVER['PHP_SELF'] . '?user=' . $nguoiNhanId);
    exit();
}

// Lấy danh sách cuộc hội thoại
$conversations = $messageModel->getConversationList($currentAdmin['id']);
$unreadCount = $messageModel->countUnread($currentAdmin['id']);

// Lấy tin nhắn với người dùng được chọn
$selectedUserId = intval($_GET['user'] ?? 0);
$messages = [];
$selectedUser = null;

if ($selectedUserId) {
    $messages = $messageModel->getConversation($currentAdmin['id'], $selectedUserId);
    // Đánh dấu đã đọc
    $messageModel->markAllAsRead($currentAdmin['id'], $selectedUserId);
    
    // Lấy thông tin người dùng
    if (!empty($conversations)) {
        foreach ($conversations as $conv) {
            if ($conv['contact_id'] == $selectedUserId) {
                $selectedUser = $conv;
                break;
            }
        }
    }
}
?>

<style>
.messages-container {
    display: flex;
    gap: 0;
    height: calc(100vh - 200px);
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.conversations-list {
    width: 350px;
    border-right: 1px solid #e0e0e0;
    overflow-y: auto;
}

.conversation-item {
    padding: 15px;
    border-bottom: 1px solid #f0f0f0;
    cursor: pointer;
    transition: background 0.2s;
}

.conversation-item:hover {
    background: #f8f9fa;
}

.conversation-item.active {
    background: #e3f2fd;
    border-left: 3px solid #2196F3;
}

.conversation-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 5px;
}

.conversation-name {
    font-weight: 600;
    color: #2c3e50;
}

.conversation-time {
    font-size: 12px;
    color: #95a5a6;
}

.conversation-preview {
    font-size: 14px;
    color: #7f8c8d;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.unread-badge {
    background: #e74c3c;
    color: white;
    border-radius: 12px;
    padding: 2px 8px;
    font-size: 12px;
    font-weight: 600;
}

.chat-area {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.chat-header {
    padding: 20px;
    border-bottom: 1px solid #e0e0e0;
    background: #f8f9fa;
}

.chat-header h4 {
    margin: 0;
    color: #2c3e50;
}

.chat-header small {
    color: #7f8c8d;
}

.chat-messages {
    flex: 1;
    overflow-y: auto;
    padding: 20px;
    background: #f8f9fa;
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

.chat-input {
    padding: 20px;
    border-top: 1px solid #e0e0e0;
    background: white;
}

.empty-state {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
    color: #95a5a6;
    flex-direction: column;
}

.empty-state i {
    font-size: 64px;
    margin-bottom: 20px;
}
</style>

<div class="card" style="margin-bottom: 20px;">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">
                    <i class="fas fa-comments"></i> Quản Lý Tin Nhắn
                </h5>
                <small class="text-muted">Tin nhắn từ khách hàng</small>
            </div>
            <div>
                <?php if ($unreadCount > 0): ?>
                    <span class="badge bg-danger"><?php echo $unreadCount; ?> tin nhắn mới</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="messages-container">
    <!-- Danh sách cuộc hội thoại -->
    <div class="conversations-list">
        <div style="padding: 15px; background: #f8f9fa; border-bottom: 1px solid #e0e0e0;">
            <h6 class="mb-0">Danh Sách Tin Nhắn</h6>
        </div>
        
        <?php if (empty($conversations)): ?>
            <div style="padding: 40px 20px; text-align: center; color: #95a5a6;">
                <i class="fas fa-inbox" style="font-size: 48px; margin-bottom: 10px;"></i>
                <p>Chưa có tin nhắn nào</p>
            </div>
        <?php else: ?>
            <?php foreach ($conversations as $conv): ?>
                <a href="?user=<?php echo $conv['contact_id']; ?>" 
                   class="conversation-item <?php echo $selectedUserId == $conv['contact_id'] ? 'active' : ''; ?>"
                   style="text-decoration: none; color: inherit; display: block;">
                    <div class="conversation-header">
                        <span class="conversation-name">
                            <i class="fas fa-user-circle text-primary"></i>
                            <?php echo escape($conv['contact_name']); ?>
                        </span>
                        <?php if ($conv['unread_count'] > 0): ?>
                            <span class="unread-badge"><?php echo $conv['unread_count']; ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="conversation-time">
                        <?php echo date('d/m/Y H:i', strtotime($conv['last_message_time'])); ?>
                    </div>
                    <div class="conversation-preview">
                        <?php echo escape($conv['contact_email']); ?>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Khu vực chat -->
    <div class="chat-area">
        <?php if ($selectedUserId && $selectedUser): ?>
            <!-- Header -->
            <div class="chat-header">
                <h4>
                    <i class="fas fa-user-circle text-primary"></i>
                    <?php echo escape($selectedUser['contact_name']); ?>
                </h4>
                <small>
                    <?php echo escape($selectedUser['contact_email']); ?>
                    <?php if ($selectedUser['contact_role'] == 1): ?>
                        <span class="badge bg-danger">Admin</span>
                    <?php else: ?>
                        <span class="badge bg-info">Khách Hàng</span>
                    <?php endif; ?>
                </small>
            </div>

            <!-- Messages -->
            <div class="chat-messages" id="chatMessages">
                <?php if (empty($messages)): ?>
                    <div style="text-align: center; color: #95a5a6; padding: 40px;">
                        <i class="fas fa-comments" style="font-size: 48px; margin-bottom: 10px;"></i>
                        <p>Chưa có tin nhắn nào</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($messages as $msg): ?>
                        <div class="message-item <?php echo $msg['nguoi_gui_id'] == $currentAdmin['id'] ? 'sent' : 'received'; ?>">
                            <div class="message-bubble">
                                <div class="message-header">
                                    <?php echo $msg['nguoi_gui_id'] == $currentAdmin['id'] ? 'Admin' : escape($msg['nguoi_gui_ten']); ?>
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
                <?php endif; ?>
            </div>

            <!-- Input -->
            <div class="chat-input">
                <form method="POST">
                    <input type="hidden" name="nguoi_nhan_id" value="<?php echo $selectedUserId; ?>">
                    <div class="input-group">
                        <textarea class="form-control" name="noi_dung" rows="2" 
                                  placeholder="Nhập tin nhắn..." required></textarea>
                        <button type="submit" name="send_reply" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Gửi
                        </button>
                    </div>
                </form>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-comments"></i>
                <h5>Chọn một cuộc hội thoại để bắt đầu</h5>
                <p class="text-muted">Chọn từ danh sách bên trái</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Auto scroll to bottom of chat
document.addEventListener('DOMContentLoaded', function() {
    const chatMessages = document.getElementById('chatMessages');
    if (chatMessages) {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
});
</script>

<?php include __DIR__ . '/layout-footer.php'; ?>
