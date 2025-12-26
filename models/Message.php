<?php
require_once __DIR__ . '/../core/Database.php';

/**
 * Message Model
 * Xử lý tin nhắn giữa người dùng và admin
 */
class Message extends Database {
    protected $table = 'tin_nhan';

    /**
     * Gửi tin nhắn
     */
    public function sendMessage($nguoiGuiId, $nguoiNhanId, $tieuDe, $noiDung) {
        $nguoiGuiId = $this->escape($nguoiGuiId);
        $nguoiNhanId = $this->escape($nguoiNhanId);
        $tieuDe = $this->escape($tieuDe);
        $noiDung = $this->escape($noiDung);
        
        $sql = "INSERT INTO {$this->table} (nguoi_gui_id, nguoi_nhan_id, tieu_de, noi_dung, da_doc) 
                VALUES ($nguoiGuiId, $nguoiNhanId, '$tieuDe', '$noiDung', 0)";
        return $this->query($sql);
    }

    /**
     * Lấy danh sách tin nhắn giữa 2 người (conversation)
     */
    public function getConversation($userId1, $userId2, $limit = 50) {
        $userId1 = $this->escape($userId1);
        $userId2 = $this->escape($userId2);
        
        $sql = "SELECT m.*, 
                       sender.hoten as nguoi_gui_ten, sender.loaithanhvien as nguoi_gui_role,
                       receiver.hoten as nguoi_nhan_ten, receiver.loaithanhvien as nguoi_nhan_role
                FROM {$this->table} m
                LEFT JOIN taikhoan sender ON m.nguoi_gui_id = sender.id
                LEFT JOIN taikhoan receiver ON m.nguoi_nhan_id = receiver.id
                WHERE (m.nguoi_gui_id = $userId1 AND m.nguoi_nhan_id = $userId2) 
                   OR (m.nguoi_gui_id = $userId2 AND m.nguoi_nhan_id = $userId1)
                ORDER BY m.created_at ASC
                LIMIT $limit";
        return $this->fetchAll($sql);
    }

    /**
     * Lấy tất cả tin nhắn gửi đến một người (inbox)
     */
    public function getInbox($userId, $limit = 50) {
        $userId = $this->escape($userId);
        
        $sql = "SELECT m.*, 
                       sender.hoten as nguoi_gui_ten, sender.email as nguoi_gui_email,
                       sender.loaithanhvien as nguoi_gui_role
                FROM {$this->table} m
                LEFT JOIN taikhoan sender ON m.nguoi_gui_id = sender.id
                WHERE m.nguoi_nhan_id = $userId
                ORDER BY m.created_at DESC
                LIMIT $limit";
        return $this->fetchAll($sql);
    }

    /**
     * Lấy tất cả tin nhắn đã gửi từ một người
     */
    public function getSent($userId, $limit = 50) {
        $userId = $this->escape($userId);
        
        $sql = "SELECT m.*, 
                       receiver.hoten as nguoi_nhan_ten, receiver.email as nguoi_nhan_email,
                       receiver.loaithanhvien as nguoi_nhan_role
                FROM {$this->table} m
                LEFT JOIN taikhoan receiver ON m.nguoi_nhan_id = receiver.id
                WHERE m.nguoi_gui_id = $userId
                ORDER BY m.created_at DESC
                LIMIT $limit";
        return $this->fetchAll($sql);
    }

    /**
     * Đánh dấu tin nhắn đã đọc
     */
    public function markAsRead($messageId) {
        $messageId = $this->escape($messageId);
        $sql = "UPDATE {$this->table} SET da_doc = 1 WHERE id = $messageId";
        return $this->query($sql);
    }

    /**
     * Đánh dấu tất cả tin nhắn từ một người là đã đọc
     */
    public function markAllAsRead($nguoiNhanId, $nguoiGuiId) {
        $nguoiNhanId = $this->escape($nguoiNhanId);
        $nguoiGuiId = $this->escape($nguoiGuiId);
        
        $sql = "UPDATE {$this->table} 
                SET da_doc = 1 
                WHERE nguoi_nhan_id = $nguoiNhanId AND nguoi_gui_id = $nguoiGuiId AND da_doc = 0";
        return $this->query($sql);
    }

    /**
     * Đếm tin nhắn chưa đọc
     */
    public function countUnread($userId) {
        $userId = $this->escape($userId);
        $sql = "SELECT COUNT(*) as total FROM {$this->table} 
                WHERE nguoi_nhan_id = $userId AND da_doc = 0";
        $result = $this->fetchOne($sql);
        return $result['total'] ?? 0;
    }

    /**
     * Lấy danh sách người đã nhắn tin (unique conversations)
     */
    public function getConversationList($userId) {
        $userId = $this->escape($userId);
        
        $sql = "SELECT 
                    CASE 
                        WHEN m.nguoi_gui_id = $userId THEN m.nguoi_nhan_id 
                        ELSE m.nguoi_gui_id 
                    END as contact_id,
                    t.hoten as contact_name,
                    t.email as contact_email,
                    t.loaithanhvien as contact_role,
                    MAX(m.created_at) as last_message_time,
                    SUM(CASE WHEN m.nguoi_nhan_id = $userId AND m.da_doc = 0 THEN 1 ELSE 0 END) as unread_count
                FROM {$this->table} m
                LEFT JOIN taikhoan t ON (
                    CASE 
                        WHEN m.nguoi_gui_id = $userId THEN m.nguoi_nhan_id 
                        ELSE m.nguoi_gui_id 
                    END = t.id
                )
                WHERE m.nguoi_gui_id = $userId OR m.nguoi_nhan_id = $userId
                GROUP BY contact_id, t.hoten, t.email, t.loaithanhvien
                ORDER BY last_message_time DESC";
        return $this->fetchAll($sql);
    }

    /**
     * Xóa tin nhắn
     */
    public function deleteMessage($messageId) {
        $messageId = $this->escape($messageId);
        $sql = "DELETE FROM {$this->table} WHERE id = $messageId";
        return $this->query($sql);
    }

    /**
     * Lấy thông tin admin
     */
    public function getAdminInfo() {
        $sql = "SELECT id, hoten, email, dienthoai, diachi 
                FROM taikhoan 
                WHERE loaithanhvien = 1 AND enable = 1 
                LIMIT 1";
        return $this->fetchOne($sql);
    }
}
?>
