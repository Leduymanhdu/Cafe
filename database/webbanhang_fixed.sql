-- WebShop Database Schema (Fixed)
-- Compatible with MVC code structure

DROP DATABASE IF EXISTS `webbanhang`;
CREATE DATABASE IF NOT EXISTS `webbanhang`;
USE `webbanhang`;

-- Table: taikhoan (User Accounts)
CREATE TABLE IF NOT EXISTS `taikhoan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `tendangnhap` VARCHAR(50) UNIQUE NOT NULL,
  `matkhau` VARCHAR(255) NOT NULL,
  `hoten` VARCHAR(100),
  `email` VARCHAR(100),
  `dienthoai` VARCHAR(20),
  `diachi` TEXT,
  `loaithanhvien` INT DEFAULT 0 COMMENT '0=Customer, 1=Admin',
  `enable` INT DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_tendangnhap` (`tendangnhap`),
  INDEX `idx_enable` (`enable`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: sanpham_nhom (Product Categories)
CREATE TABLE IF NOT EXISTS `sanpham_nhom` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `tennhom` VARCHAR(100) NOT NULL,
  `ghichu` TEXT,
  `enable` INT DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_enable` (`enable`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: sanpham1 (Products)
CREATE TABLE IF NOT EXISTS `sanpham1` (
  `masp` INT AUTO_INCREMENT PRIMARY KEY,
  `tensp` VARCHAR(200) NOT NULL,
  `mota` TEXT,
  `dongiagoc` DECIMAL(12,2) DEFAULT 0,
  `dongiamoi` DECIMAL(12,2) NOT NULL,
  `soluong` INT DEFAULT 0,
  `nhom_id` INT,
  `img1` VARCHAR(255),
  `img2` VARCHAR(255),
  `img3` VARCHAR(255),
  `img4` VARCHAR(255),
  `diemnoibat` INT COMMENT 'Featured product indicator',
  `diem` INT DEFAULT 0 COMMENT 'Rating',
  `ngaydang` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `enable` INT DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`nhom_id`) REFERENCES `sanpham_nhom`(`id`),
  INDEX `idx_enable` (`enable`),
  INDEX `idx_nhom_id` (`nhom_id`),
  INDEX `idx_tensp` (`tensp`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: khach_hang (Customers) - tên cột chuẩn cho code
CREATE TABLE IF NOT EXISTS `khach_hang` (
  `idkh` INT AUTO_INCREMENT PRIMARY KEY,
  `tenkh` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100),
  `dienthoai` VARCHAR(20),
  `diachi` TEXT,
  `taikhoan_id` INT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`taikhoan_id`) REFERENCES `taikhoan`(`id`),
  INDEX `idx_taikhoan_id` (`taikhoan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: don_hang (Orders) - cột chuẩn cho code
CREATE TABLE IF NOT EXISTS `don_hang` (
  `iddh` INT AUTO_INCREMENT PRIMARY KEY,
  `idkh` INT NOT NULL,
  `idsp` INT,
  `ngaydh` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `tiendon` DECIMAL(12,2) DEFAULT 0,
  `sl` INT DEFAULT 1,
  `trangthai` VARCHAR(50) DEFAULT 'Đang xử lý',
  `ghichuthem` TEXT,
  `enable` INT DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`idkh`) REFERENCES `khach_hang`(`idkh`) ON DELETE CASCADE,
  FOREIGN KEY (`idsp`) REFERENCES `sanpham1`(`masp`),
  INDEX `idx_idkh` (`idkh`),
  INDEX `idx_trangthai` (`trangthai`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: dathang (Order Items/Details)
CREATE TABLE IF NOT EXISTS `dathang` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `don_hang_id` INT NOT NULL,
  `sanpham_id` INT NOT NULL,
  `soluong` INT DEFAULT 1,
  `dongia` DECIMAL(12,2),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`don_hang_id`) REFERENCES `don_hang`(`iddh`) ON DELETE CASCADE,
  FOREIGN KEY (`sanpham_id`) REFERENCES `sanpham1`(`masp`),
  INDEX `idx_don_hang_id` (`don_hang_id`),
  INDEX `idx_sanpham_id` (`sanpham_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: lienhe (Contact/Feedback)
CREATE TABLE IF NOT EXISTS `lienhe` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `hoten` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `dienthoai` VARCHAR(20),
  `tieude` VARCHAR(200) NOT NULL,
  `noidung` TEXT NOT NULL,
  `trangthaidam` INT DEFAULT 0 COMMENT '0=New, 1=Read',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_email` (`email`),
  INDEX `idx_trangthaidam` (`trangthaidam`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Legacy tables for old code compatibility
CREATE TABLE IF NOT EXISTS `bill` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `address` TEXT,
  `tel` VARCHAR(20),
  `email` VARCHAR(100),
  `total` DECIMAL(12,2),
  `pttt` VARCHAR(50),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `cart` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `tensp` VARCHAR(200),
  `img` VARCHAR(255),
  `dongia` DECIMAL(12,2),
  `soluong` INT,
  `thanhtien` DECIMAL(12,2),
  `idbill` INT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Sample Categories
INSERT INTO `sanpham_nhom` (`tennhom`, `ghichu`) VALUES
('Nike', 'Giày thể thao Nike chính hãng'),
('Adidas', 'Giày thể thao Adidas chính hãng'),
('Puma', 'Giày thể thao Puma chính hãng'),
('Converse', 'Giày Converse chính hãng'),
('New Balance', 'Giày New Balance chính hãng');

-- Insert Sample Products
INSERT INTO `sanpham1` (`tensp`, `mota`, `dongiagoc`, `dongiamoi`, `soluong`, `nhom_id`, `img1`, `diemnoibat`, `diem`, `enable`) VALUES
('Nike Air Force 1', 'Giày Nike Air Force 1 trắng cổ cao', 2000000, 1500000, 50, 1, 'nike-af1.jpg', 1, 4, 1),
('Adidas Stan Smith', 'Giày Adidas Stan Smith trắng xanh', 1500000, 1200000, 40, 2, 'adidas-stan.jpg', 1, 5, 1),
('Puma RS-X', 'Giày Puma RS-X đen đỏ', 1800000, 1300000, 35, 3, 'puma-rsx.jpg', 0, 4, 1),
('Converse Chuck Taylor', 'Giày Converse đen cổ cao', 1200000, 900000, 60, 4, 'converse-chuck.jpg', 1, 5, 1),
('New Balance 574', 'Giày New Balance xám xanh', 2200000, 1600000, 45, 5, 'nb-574.jpg', 0, 4, 1);

-- Insert Sample Admin User
INSERT INTO `taikhoan` (`tendangnhap`, `matkhau`, `hoten`, `email`, `loaithanhvien`, `enable`) VALUES
('admin', 'admin123', 'Admin User', 'admin@webshop.com', 1, 1);

-- Insert Sample Customer User
INSERT INTO `taikhoan` (`tendangnhap`, `matkhau`, `hoten`, `email`, `loaithanhvien`, `enable`) VALUES
('user1', 'user123', 'Nguyễn Văn A', 'user1@example.com', 0, 1);

-- Insert Sample Customer
INSERT INTO `khach_hang` (`tenkh`, `email`, `dienthoai`, `diachi`, `taikhoan_id`) VALUES
('Nguyễn Văn A', 'user1@example.com', '0123456789', '123 Đường ABC, TP.HCM', 2);
