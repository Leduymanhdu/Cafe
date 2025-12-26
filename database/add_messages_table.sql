-- Bảng tin nhắn giữa người dùng và admin
CREATE TABLE IF NOT EXISTS `tin_nhan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nguoi_gui_id` INT NOT NULL COMMENT 'ID người gửi (từ bảng taikhoan)',
  `nguoi_nhan_id` INT NOT NULL COMMENT 'ID người nhận (từ bảng taikhoan)',
  `tieu_de` VARCHAR(200) DEFAULT NULL COMMENT 'Tiêu đề tin nhắn',
  `noi_dung` TEXT NOT NULL COMMENT 'Nội dung tin nhắn',
  `da_doc` TINYINT(1) DEFAULT 0 COMMENT '0=Chưa đọc, 1=Đã đọc',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_nguoi_gui` (`nguoi_gui_id`),
  INDEX `idx_nguoi_nhan` (`nguoi_nhan_id`),
  INDEX `idx_da_doc` (`da_doc`),
  FOREIGN KEY (`nguoi_gui_id`) REFERENCES `taikhoan`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`nguoi_nhan_id`) REFERENCES `taikhoan`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Thêm thông tin admin mặc định vào bảng taikhoan (nếu chưa có)
-- Bạn có thể thay đổi thông tin này theo nhu cầu
INSERT INTO `taikhoan` (`tendangnhap`, `matkhau`, `hoten`, `email`, `dienthoai`, `diachi`, `loaithanhvien`, `enable`) 
VALUES ('admin', MD5('admin123'), 'Quản Trị Viên', 'admin@webbanhang.com', '0123456789', 'Hà Nội, Việt Nam', 1, 1)
ON DUPLICATE KEY UPDATE `tendangnhap` = `tendangnhap`;
