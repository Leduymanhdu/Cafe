-- Bảng thông tin khách hàng bổ sung (nếu chưa có đầy đủ)
ALTER TABLE khach_hang 
ADD COLUMN IF NOT EXISTS sodienthoai VARCHAR(15),
ADD COLUMN IF NOT EXISTS diachi TEXT,
ADD COLUMN IF NOT EXISTS avatar VARCHAR(255);

-- Bảng mã giảm giá
CREATE TABLE IF NOT EXISTS ma_giam_gia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_code VARCHAR(50) UNIQUE NOT NULL,
    mo_ta TEXT,
    loai_giam ENUM('phan_tram', 'tien_mat') DEFAULT 'phan_tram',
    gia_tri_giam DECIMAL(10,2) NOT NULL,
    giam_toi_da DECIMAL(10,2) DEFAULT NULL,
    don_hang_toi_thieu DECIMAL(10,2) DEFAULT 0,
    so_luong INT DEFAULT NULL,
    da_su_dung INT DEFAULT 0,
    ngay_bat_dau DATETIME NOT NULL,
    ngay_ket_thuc DATETIME NOT NULL,
    trang_thai ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Bảng lịch sử sử dụng voucher
CREATE TABLE IF NOT EXISTS lich_su_voucher (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_giam_gia_id INT NOT NULL,
    don_hang_id INT NOT NULL,
    user_id INT NOT NULL,
    gia_tri_giam DECIMAL(10,2) NOT NULL,
    ngay_su_dung TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ma_giam_gia_id) REFERENCES ma_giam_gia(id),
    FOREIGN KEY (don_hang_id) REFERENCES don_hang(iddh),
    FOREIGN KEY (user_id) REFERENCES taikhoan(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Bảng đánh giá sản phẩm
CREATE TABLE IF NOT EXISTS danh_gia_san_pham (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sanpham_id INT NOT NULL,
    user_id INT NOT NULL,
    don_hang_id INT,
    so_sao INT NOT NULL CHECK (so_sao >= 1 AND so_sao <= 5),
    tieu_de VARCHAR(200),
    noi_dung TEXT,
    hinh_anh VARCHAR(255),
    trang_thai ENUM('pending', 'approved', 'rejected') DEFAULT 'approved',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (sanpham_id) REFERENCES sanpham1(masp) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES taikhoan(id) ON DELETE CASCADE,
    FOREIGN KEY (don_hang_id) REFERENCES don_hang(iddh) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert một số voucher mẫu
INSERT INTO ma_giam_gia (ma_code, mo_ta, loai_giam, gia_tri_giam, giam_toi_da, don_hang_toi_thieu, so_luong, ngay_bat_dau, ngay_ket_thuc, trang_thai) VALUES
('CAFEMOI', 'Giảm 10% cho khách hàng mới', 'phan_tram', 10.00, 50000, 100000, 100, NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY), 'active'),
('CAFE50K', 'Giảm 50k cho đơn từ 200k', 'tien_mat', 50000, NULL, 200000, 50, NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY), 'active'),
('GIANGSINH', 'Giảm 20% mừng Giáng Sinh', 'phan_tram', 20.00, 100000, 150000, 200, NOW(), DATE_ADD(NOW(), INTERVAL 7 DAY), 'active');
